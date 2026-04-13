<?php
session_start();
require 'config.php';

$user_id = (int)($_SESSION['user_id'] ?? 0);
$role    = $_SESSION['role'] ?? '';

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
} elseif ($role === 'lecturer') {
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

// Fetch all submissions across relevant courses
$submissions = [];
if (!empty($course_ids)) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $query = "
        SELECT s.submission_id, s.task_id, s.file_url, s.submitted_at, s.grade, s.feedback, s.graded_at,
               t.title AS task_title, t.max_marks, t.due_date,
               m.title AS module_title, m.module_id, m.slug,
               c.course_name,
               CONCAT(st.first_name, ' ', st.last_name) AS student_name
        FROM submissions s
        JOIN tasks t ON s.task_id = t.task_id
        JOIN modules m ON t.module_id = m.module_id
        JOIN courses c ON m.course_id = c.course_id
        JOIN students st ON s.student_id = st.student_id
        WHERE m.course_id IN ($placeholders)
        ORDER BY s.submitted_at DESC
    ";

    $stmt = $conn->prepare($query);
    if ($course_ids) {
        $stmt->bind_param($types, ...$course_ids);
    }
    $stmt->execute();
    $submissions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Sort toggle
$sort = $_GET['sort'] ?? 'desc';
if ($sort === 'asc') {
    usort($submissions, fn($a, $b) => strtotime($a['submitted_at']) <=> strtotime($b['submitted_at']));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Grades – Athena Student Portal</title>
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
            <h1>My Grades</h1>
            <p>
                <?php if ($role === 'student'): ?>
                    Your assignment grades and feedback across all modules
                <?php elseif ($role === 'lecturer'): ?>
                    Student submissions and grades in your modules
                <?php else: ?>
                    All grades and submissions in the system
                <?php endif; ?>
            </p>
        </div>
    </div>
</div>

<div class="module-container">
    <section class="tasks-page">
        <?php if (empty($submissions)): ?>
            <div class="empty-state">
                <h2>No grades or submissions yet</h2>
                <p>There are no graded assignments in your modules yet.</p>
            </div>
        <?php else: ?>
            <div class="sort-controls">
                <span>Sort by Submission Date:</span>
                <a href="?sort=asc"  class="sort-link <?= $sort === 'asc'  ? 'active' : '' ?>">Oldest first</a>
                <a href="?sort=desc" class="sort-link <?= $sort === 'desc' ? 'active' : '' ?>">Newest first</a>
            </div>

            <div class="grid">
                <?php foreach ($submissions as $sub): ?>
                    <div class="card">
                        <h3><?= htmlspecialchars($sub['task_title']) ?></h3>
                        <p class="module-info">
                            <strong>Module:</strong> <?= htmlspecialchars($sub['module_title']) ?><br>
                            <strong>Course:</strong> <?= htmlspecialchars($sub['course_name']) ?>
                        </p>

                        <?php if (in_array($role, ['lecturer', 'admin'])): ?>
                            <p><strong>Student:</strong> <?= htmlspecialchars($sub['student_name']) ?></p>
                        <?php endif; ?>

                        <p class="submitted-date">
                            Submitted: <?= date('d M Y H:i', strtotime($sub['submitted_at'])) ?>
                        </p>

                        <?php if ($sub['grade'] !== null): ?>
                            <p><strong>Grade:</strong> <?= htmlspecialchars($sub['grade']) ?>
                                <?php if (!empty($sub['max_marks'])): ?> / <?= $sub['max_marks'] ?><?php endif; ?>
                            </p>
                        <?php else: ?>
                            <p><strong>Grade:</strong> Pending </p>
                        <?php endif; ?>

                        <?php if (!empty($sub['feedback'])): ?>
                            <p><strong>Feedback:</strong> <?= htmlspecialchars($sub['feedback']) ?></p>
                        <?php endif; ?>

                        <?php if ($role === 'lecturer' || $role === 'admin'): ?>
                            <div class="lecturer-actions">
                                <a href="edit_task.php?task_id=<?= (int)$sub['task_id'] ?>" class="btn-blue">Edit Task</a>
                                <a href="grade_task.php?task_id=<?= (int)$sub['task_id'] ?>" class="btn-blue">Grade Submissions</a>
                            </div>
                        <?php endif; ?>

                        <a href="module.php?slug=<?= htmlspecialchars($sub['slug']) ?>" class="btn-blue">View in Module</a>

                        <?php if (!empty($sub['file_url'])): ?>
                            <a href="download.php?file=<?= urlencode($sub['file_url']) ?>" class="btn-blue">Download Submission</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>