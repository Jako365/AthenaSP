<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id || ($role !== 'lecturer' && $role !== 'admin')) {
    header("Location: index.php");
    exit;
}

// Get courses taught by the lecturer (or all for admin)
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
} else { // admin - all courses
    $stmt = $conn->prepare("SELECT course_id FROM courses");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
}

// Fetch students and their courses
$students = [];
if (!empty($course_ids)) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $stmt = $conn->prepare("
        SELECT s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
               c.course_name, c.course_id
        FROM students s
        JOIN courses c ON s.course_id = c.course_id
        WHERE c.course_id IN ($placeholders)
        ORDER BY s.first_name, s.last_name, c.course_name
    ");
    $stmt->bind_param($types, ...$course_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    // Group courses by student
    while ($row = $result->fetch_assoc()) {
        $sid = $row['student_id'];
        if (!isset($students[$sid])) {
            $students[$sid] = [
                'student_name' => $row['student_name'],
                'courses'      => []
            ];
        }
        $students[$sid]['courses'][] = [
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
    <title>My Students – Athena Student Portal</title>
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
            <h1>Your Students</h1>
            <p>Students enrolled in your course</p>
        </div>
    </div>
</div>

<div class="module-container">
    <section class="lecturers-page">  
        <h1>My Students</h1>
        <p class="page-subtitle">Students enrolled in your courses</p>

        <?php if (empty($students)): ?>
            <div class="empty-state">
                <h2>No students enrolled yet</h2>
                <p>You currently have no students in any of your courses.</p>
            </div>
        <?php else: ?>
            <div class="grid">  
                <?php foreach ($students as $student): ?>
                    <div class="card">  
                        <h3><?php echo htmlspecialchars($student['student_name'] ?? 'Unknown Student'); ?></h3>

                        <h4>Enrolled Courses:</h4>
                        <ul class="course-list">
                            <?php foreach ($student['courses'] as $course): ?>
                                <li><?php echo htmlspecialchars($course['course_name']); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="messages.php" class="btn-blue">Contact Student</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>