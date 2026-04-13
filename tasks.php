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

// Fetch all tasks across relevant courses
$tasks = [];
if (!empty($course_ids)) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $query = "
        SELECT t.task_id, t.title, t.description, t.due_date, t.max_marks,
               m.title AS module_title, m.module_id, m.slug,
               c.course_name
        FROM tasks t
        JOIN modules m ON t.module_id = m.module_id
        JOIN courses c ON m.course_id = c.course_id
        WHERE m.course_id IN ($placeholders)
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$course_ids);
    $stmt->execute();
    $tasks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Sort by due date (asc/desc)
$sort = $_GET['sort'] ?? 'asc';
if ($sort === 'desc') {
    usort($tasks, function($a, $b) {
        return strtotime($b['due_date']) <=> strtotime($a['due_date']);
    });
} else {
    usort($tasks, function($a, $b) {
        return strtotime($a['due_date']) <=> strtotime($b['due_date']);
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Tasks – Athena Student Portal</title>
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
            <h1>All Tasks</h1>
        <p>
            <?php if ($role === 'student'): ?>
                Your assignments across all enrolled modules
            <?php elseif ($role === 'lecturer'): ?>
                Assignments in your taught modules
            <?php else: ?>
                All assignments in the system
            <?php endif; ?>
        </p>
        </div>
    </div>
</div>

<div class="module-container">
    <section class="tasks-page">
        <?php if (empty($tasks)): ?>
            <div class="empty-state">
                <h2>No tasks found</h2>
                <p>There are no assignments in your modules yet.</p>
            </div>
        <?php else: ?>
            <div class="sort-controls">
                <span>Sort by Due Date:</span>
                <a href="?sort=asc" class="sort-link <?php echo $sort === 'asc' ? 'active' : ''; ?>">Earliest first</a>
                <a href="?sort=desc" class="sort-link <?php echo $sort === 'desc' ? 'active' : ''; ?>">Latest first</a>
            </div>

            <div class="grid">
                <?php foreach ($tasks as $task): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($task['title']); ?></h3>
                        <p class="module-info">
                            <strong>Module:</strong> <?php echo htmlspecialchars($task['module_title']); ?><br>
                            <strong>Course:</strong> <?php echo htmlspecialchars($task['course_name']); ?>
                        </p>
                        <p><?php echo htmlspecialchars($task['description'] ?: 'No description'); ?></p>
                        <div class="task-footer">
                            <span class="due-date">
                                Due: <?php echo date('d M Y', strtotime($task['due_date'])); ?>
                            </span>
                            <span class="max-marks">Max Marks: <?php echo $task['max_marks']; ?></span>
                        </div>

                        <?php if ($role === 'lecturer' || $role === 'admin'): ?>
                            <div class="lecturer-actions">
                                <a href="edit_task.php?task_id=<?php echo $task['task_id']; ?>" class="btn-blue">Edit Task</a>
                                <a href="grade_task.php?task_id=<?php echo $task['task_id']; ?>" class="btn-blue">Grade Submissions</a>
                            </div>
                        <?php endif; ?>

                        <a href="module.php?slug=<?php echo htmlspecialchars($task['slug']); ?>" class="btn-blue">
                            View in Module
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>