<?php
session_start();
require 'config.php';
require 'helpers/notifications.php'; 
$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id || ($role !== 'lecturer' && $role !== 'admin')) {
    header("Location: index.php");
    exit;
}

// Get courses taught by lecturer (or all for admin)
$course_ids = [];
if ($role === 'lecturer') {
    $stmt = $conn->prepare("SELECT course_id FROM courses WHERE lecturer_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
} else { // admin
    $stmt = $conn->prepare("SELECT course_id FROM courses");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
}

// Fetch students in these courses
$students = [];
if (!empty($course_ids)) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $stmt = $conn->prepare("
        SELECT s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS name,
               c.course_name, COALESCE(SUM(sp.points), 0) AS points
        FROM students s
        JOIN courses c ON s.course_id = c.course_id
        LEFT JOIN student_points sp ON s.student_id = sp.student_id
        WHERE c.course_id IN ($placeholders)
        GROUP BY s.student_id
        ORDER BY s.first_name, s.last_name
    ");
    $stmt->bind_param($types, ...$course_ids);
    $stmt->execute();
    $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Fetch all available badges
$stmt = $conn->prepare("SELECT badge_type_id, name, description FROM badge_types ORDER BY name");
$stmt->execute();
$badges = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)($_POST['student_id'] ?? 0);
    $points = (int)($_POST['points'] ?? 0);
    $reason = trim($_POST['reason'] ?? '');
    $badge_id = (int)($_POST['badge_id'] ?? 0);

    if (!$student_id || ($points == 0 && $badge_id == 0)) {
        $error_message = "Please select a student and award points or a badge.";
    } else {
        $conn->begin_transaction();

        try {
            // Award points (if any)
            if ($points != 0) {
                $stmt = $conn->prepare("INSERT INTO student_points (student_id, points, reason, awarded_by) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iisi", $student_id, $points, $reason, $user_id);
                $stmt->execute();
                $stmt->close();
            }

            // Award badge (if selected)
            if ($badge_id > 0) {
                $stmt = $conn->prepare("INSERT INTO student_badges (student_id, badge_type_id, awarded_by) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $student_id, $badge_id, $user_id);
                $stmt->execute();
                $stmt->close();
            }

            // Notify student
            $msg = "You received " . ($points > 0 ? "+" : "") . $points . " points" . ($badge_id > 0 ? " and a badge" : "") . " from your lecturer!";
            create_notification($conn, $student_id, $msg);

            $conn->commit();
            $success_message = "Points/badge awarded successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $error_message = "Failed to award: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Award Points & Badges – Athena Student Portal</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Translate Widget -->
    <div id="google_translate_element"></div>
    <script type="text/javascript">
    function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'cy,fr,es,zh-CN,ar',  // Welsh, French, Spanish, Mandarin, Arabic
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');
    }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container task-page">
    <h1>Award Points & Badges</h1>
    <p class="subtitle">Reward students for their achievements</p>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (empty($students)): ?>
        <p class="no-content">No students enrolled in your courses yet.</p>
    <?php else: ?>
        
        <form action="award_points.php" method="post" class="task-form">
            <div class="form-group">
                <label for="student_id">Select Student <span class="required">*</span></label>
                <select id="student_id" name="student_id" required>
                    <option value="">-- Choose a student --</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?php echo $student['student_id']; ?>">
                            <?php echo htmlspecialchars($student['name']); ?> | <?php echo htmlspecialchars($student['course_name']); ?> | <?php echo $student['points']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="points">Points to Award (positive or negative)</label>
                <input type="number" id="points" name="points" step="1" placeholder="e.g. 50 or -10">
                <small>Positive for rewards, negative for deductions (optional)</small>
            </div>

            <div class="form-group">
                <label for="reason">Reason / Notes</label>
                <textarea id="reason" name="reason" rows="3" placeholder="e.g. Excellent participation in class"></textarea>
            </div>

            <div class="form-group">
                <label for="badge_id">Award a Badge (optional)</label>
                <select id="badge_id" name="badge_id">
                    <option value="">-- No badge --</option>
                    <?php foreach ($badges as $badge): ?>
                        <option value="<?php echo $badge['badge_type_id']; ?>">
                            <?php echo htmlspecialchars($badge['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-blue">Award Points & Badge</button>
        </form>
    <?php endif; ?>

    <a href="dashboard.php" class="btn-blue">Back to Dashboard</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>