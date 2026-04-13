<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id) {
    header("Location: index.php");
    exit;
}

// Determine course_ids based on role
$course_ids = [];
if ($role === 'student') {
    $stmt = $conn->prepare("SELECT course_id FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $course_ids = $res ? [$res['course_id']] : [];
    $stmt->close();
} else { // admin - all courses
    $stmt = $conn->prepare("SELECT course_id FROM courses");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
}

// Fetch lecturers and their courses
$lecturers = [];
if (!empty($course_ids)) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $stmt = $conn->prepare("
        SELECT l.lecturer_id, CONCAT(l.first_name, ' ', l.last_name) AS lecturer_name,
               c.course_name, c.course_id
        FROM lecturers l
        JOIN courses c ON l.lecturer_id = c.lecturer_id
        WHERE c.course_id IN ($placeholders)
        ORDER BY l.first_name, l.last_name, c.course_name
    ");
    $stmt->bind_param($types, ...$course_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    // Group courses by lecturer
    while ($row = $result->fetch_assoc()) {
        $lid = $row['lecturer_id'];
        if (!isset($lecturers[$lid])) {
            $lecturers[$lid] = [
                'lecturer_name' => $row['lecturer_name'],
                'courses'       => []
            ];
        }
        $lecturers[$lid]['courses'][] = [
            'course_id'   => $row['course_id'],
            'course_name' => $row['course_name']
        ];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Lecturers – Athena Student Portal</title>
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

<div class="hero-divider">
    <img src="istockphoto-1386452753-612x612.jpg" alt="Athena Student Portal Hero" loading="lazy">
    <div class="hero-overlay">
        <div class="hero-content">
            <h1>Your Lecturers</h1>
            <p>Your lecturers and the courses they teach</p>
        </div>
    </div>
</div>

<div class="module-container">
    <section class="lecturers-page">
        <?php if (empty($lecturers)): ?>
            <div class="empty-state">
                <h2>No lecturers assigned yet</h2>
                <p>You are not enrolled in any courses with assigned lecturers.</p>
            </div>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($lecturers as $lecturer): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($lecturer['lecturer_name'] ?? 'Unknown Lecturer'); ?></h3>                        
                        <h4>Courses Taught:</h4>
                        <ul class="course-list">
                            <?php foreach ($lecturer['courses'] ?? [] as $course): ?>
                                <li><?php echo htmlspecialchars($course['course_name'] ?? 'Unknown Course'); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="messages.php" class="btn-blue">Contact Lecturer</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>