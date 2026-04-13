<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id) {
    header("Location: index.php");
    exit;
}

// Fetch user details
$stmt = $conn->prepare("SELECT first_name, last_name, email, profile_picture FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Role-specific details (unchanged from your original)
$academic_overview = [];
$gamification = [];

if ($role === 'student') {
    $stmt = $conn->prepare("
        SELECT c.course_name, m.title AS module_title, AVG(s.grade) AS avg_grade
        FROM students st
        JOIN courses c ON st.course_id = c.course_id
        JOIN modules m ON c.course_id = m.course_id
        LEFT JOIN tasks t ON m.module_id = t.module_id
        LEFT JOIN submissions s ON t.task_id = s.task_id AND s.student_id = ?
        WHERE st.student_id = ?
        GROUP BY c.course_id, m.module_id
    ");
    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();
    $academic_overview = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $stmt = $conn->prepare("SELECT SUM(points) AS total_points FROM student_points WHERE student_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $points = $stmt->get_result()->fetch_assoc()['total_points'] ?? 0;
    $stmt->close();

    $stmt = $conn->prepare("
        SELECT b.name, b.description, b.icon_url
        FROM student_badges sb
        JOIN badge_types b ON sb.badge_type_id = b.badge_type_id
        WHERE sb.student_id = ?
        ORDER BY sb.earned_at DESC
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $badges = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $stmt = $conn->prepare("
        SELECT COUNT(*) + 1 AS rank
        FROM student_points sp
        GROUP BY sp.student_id
        HAVING SUM(sp.points) > (SELECT SUM(points) FROM student_points WHERE student_id = ?)
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $rank = $stmt->get_result()->fetch_assoc()['rank'] ?? 1;
    $stmt->close();

    $gamification = ['points' => $points, 'badges' => $badges, 'rank' => $rank];
} elseif ($role === 'lecturer') {
    $stmt = $conn->prepare("
        SELECT c.course_name, m.title AS module_title, COUNT(st.student_id) AS num_students
        FROM courses c
        JOIN modules m ON c.course_id = m.course_id
        JOIN students st ON c.course_id = st.course_id
        WHERE c.lecturer_id = ?
        GROUP BY c.course_id, m.module_id
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $academic_overview = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} elseif ($role === 'admin') {
    $stmt = $conn->prepare("
        SELECT c.course_name, COUNT(m.module_id) AS num_modules, COUNT(st.student_id) AS num_students
        FROM courses c
        JOIN modules m ON c.course_id = m.course_id
        JOIN students st ON c.course_id = st.course_id
        GROUP BY c.course_id
    ");
    $stmt->execute();
    $academic_overview = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Handle profile updates (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_details'])) {
        $email = $_POST['email'];
        $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

        $update_query = "UPDATE users SET email = ?";
        $types = "s";
        $params = [$email];
        if ($password) {
            $update_query .= ", password = ?";
            $types .= "s";
            $params[] = $password;
        }
        $update_query .= " WHERE user_id = ?";
        $types .= "i";
        $params[] = $user_id;

        $stmt = $conn->prepare($update_query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();
        $success_message = "Details updated successfully!";
    }

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $file = $_FILES['profile_picture'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        if (in_array($file_ext, $allowed) && $file['size'] <= 5 * 1024 * 1024) {
            $new_name = uniqid('profile_') . '_' . $user_id . '.' . $file_ext;
            $upload_dir = 'uploads/profiles/';
            $upload_path = $upload_dir . $new_name;

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE user_id = ?");
                $stmt->bind_param("si", $upload_path, $user_id);
                $stmt->execute();
                $stmt->close();
                $user['profile_picture'] = $upload_path;
                $success_message = "Profile picture updated!";
            } else {
                $error_message = "Upload failed.";
            }
        } else {
            $error_message = "Invalid file. JPG/PNG, max 5MB.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile – Athena Student Portal</title>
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

<div class="container">
    <div class="grid">
        <section class="profile-section">
            <h2>User Information</h2>
            <div class="profile-header">
                <div class="profile-pic-large">
                    <img src="<?php echo htmlspecialchars($user['profile_picture'] ?? 'images/default-profile.jpg'); ?>" alt="Profile Picture">
                </div>
                <div class="profile-actions">
                    <form action="profile.php" method="post" enctype="multipart/form-data">
                        <div class="file-upload-wrapper">
                            <label for="profile-pic-input" class="file-label">
                                <span class="file-icon">📷</span>
                                <span class="file-text" id="profile-pic-text">Choose Profile Picture</span>
                            </label>
                            <input type="file" id="profile-pic-input" name="profile_picture" accept=".jpg,.jpeg,.png" class="file-input">
                        </div>
                        <button type="submit" class="btn-blue">Change Profile Picture</button>
                    </form>
                </div>
            </div>

            <div class="user-details">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                <p><strong>Role:</strong> <?php echo ucfirst($role); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        </section>

        <!-- Gamification Overview (student only) -->
        <?php if ($role === 'student'): ?>
            <section class="profile-section">
                <h2>Gamification Overview</h2>
                <div class="gamification-grid">
                    <div class="gamification-card">
                        <h3>Total Points</h3>
                        <p class="points"><?php echo number_format($gamification['points']); ?></p>
                    </div>
                    <div class="gamification-card">
                        <h3>Leaderboard Rank</h3>
                        <p class="rank">#<?php echo $gamification['rank']; ?></p>
                    </div>
                    <div class="gamification-card badges">
                        <h3>Badges Earned</h3>
                        <?php if (empty($gamification['badges'])): ?>
                            <p>No badges earned yet.</p>
                        <?php else: ?>
                            <div class="badges-grid">
                                <?php foreach ($gamification['badges'] as $badge): ?>
                                    <div class="badge-card">
                                        <?php if (!empty($badge['icon_url'])): ?>
                                            <img src="<?php echo htmlspecialchars($badge['icon_url']); ?>" alt="<?php echo htmlspecialchars($badge['name']); ?>" class="badge-icon">
                                        <?php else: ?>
                                            <div class="badge-placeholder">🏆</div>
                                        <?php endif; ?>
                                        <h4><?php echo htmlspecialchars($badge['name']); ?></h4>
                                        <p><?php echo htmlspecialchars($badge['description'] ?? 'No description'); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Settings -->
        <section class="profile-section">
            <h2>Settings</h2>
            <form action="profile.php" method="post">
                <input type="hidden" name="update_details" value="1">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">New Password (leave blank to keep current):</label>
                    <input type="password" id="password" name="password" placeholder="Enter new password">
                </div>
                <button type="submit" class="btn-blue">Update Details</button>
            </form>
        </section>

        <!-- Academic Overview -->
        <section class="profile-section academic-overview">
            <h2>Academic Overview</h2>
            <?php if (empty($academic_overview)): ?>
                <p>No academic data available.</p>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($academic_overview as $item): ?>
                        <div class="academic-card">
                            <h3><?php echo htmlspecialchars($item['course_name']); ?></h3>
                            <p><strong>Module:</strong> <?php echo htmlspecialchars($item['module_title']); ?></p>
                            <?php if ($role === 'student'): ?>
                                <p><strong>Average Grade:</strong> <?php echo $item['avg_grade'] ? number_format($item['avg_grade'], 1) : 'Not graded yet'; ?></p>
                            <?php elseif ($role === 'lecturer'): ?>
                                <p><strong>Students:</strong> <?php echo $item['num_students']; ?></p>
                            <?php elseif ($role === 'admin'): ?>
                                <p><strong>Modules:</strong> <?php echo $item['num_modules']; ?></p>
                                <p><strong>Students:</strong> <?php echo $item['num_students']; ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>

<?php include 'partials/footer.php'; ?>

<script>
// Show chosen profile picture filename
document.getElementById('profile-pic-input')?.addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || 'Choose Profile Picture';
    document.getElementById('profile-pic-text').textContent = fileName;
});
</script>

</body>
</html>