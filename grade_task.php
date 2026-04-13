<?php
session_start();
require 'config.php';
require 'helpers/notifications.php';
$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';
if (!$user_id || !in_array($role, ['lecturer', 'admin'])) {
    header("Location: index.php");
    exit;
}
$task_id = (int)($_GET['task_id'] ?? 0);
if (!$task_id) {
    die("Invalid task ID.");
}
// Fetch task details
$stmt = $conn->prepare("
    SELECT t.title AS task_title, t.description AS task_description,
           m.title AS module_title, m.module_id
    FROM tasks t
    JOIN modules m ON t.module_id = m.module_id
    WHERE t.task_id = ?
");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$task) {
    die("Task not found.");
}
// Fetch all submissions with student name
$stmt = $conn->prepare("
    SELECT s.submission_id, s.file_url, s.submitted_at, s.grade, s.feedback,
           CONCAT(st.first_name, ' ', st.last_name) AS student_name,
           s.student_id
    FROM submissions s
    JOIN students st ON s.student_id = st.student_id
    WHERE s.task_id = ?
    ORDER BY s.submitted_at ASC
");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$submissions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
// Handle grade/feedback update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id'])) {
    $submission_id = (int)$_POST['submission_id'];
    $grade = $_POST['grade'] !== '' ? $_POST['grade'] : null;
    $feedback = $_POST['feedback'] ?? '';
    $stmt = $conn->prepare("
        UPDATE submissions
        SET grade = ?, feedback = ?, graded_at = NOW()
        WHERE submission_id = ?
    ");
    $stmt->bind_param("ssi", $grade, $feedback, $submission_id);
    $success = $stmt->execute();
    $stmt->close();
    if ($success) {
        $stmt = $conn->prepare("SELECT student_id FROM submissions WHERE submission_id = ?");
        $stmt->bind_param("i", $submission_id);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($student) {
            $msg = "Your submission for task '" . htmlspecialchars($task['task_title']) . "' has been graded.";
            create_notification($conn, $student['student_id'], $msg);
        }
    }
    header("Location: grade_task.php?task_id=$task_id&success=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Task: <?= htmlspecialchars($task['task_title']) ?> – Athena Student Portal</title>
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
        includedLanguages: 'cy,fr,es,zh-CN,ar', // Welsh, French, Spanish, Mandarin, Arabic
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
            <h1>Grade Task: <?= htmlspecialchars($task['task_title']) ?></h1>
            <p>
                Module: <?= htmlspecialchars($task['module_title']) ?> | 
                Description: <?= htmlspecialchars($task['task_description'] ?: 'No description') ?>
            </p>
        </div>
    </div>
</div>
<div class="module-container">
    <section class="tasks-page">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert success">Grade and feedback updated successfully!</div>
        <?php endif; ?>
        <?php if (empty($submissions)): ?>
            <div class="empty-state">
                <h2>No submissions found</h2>
                <p>There are no submissions yet for this task.</p>
            </div>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($submissions as $sub): ?>
                    <div class="card">
                        <h3><?= htmlspecialchars($sub['student_name']) ?></h3>
                        <p class="module-info">
                            Submitted: <?= date('d M Y H:i', strtotime($sub['submitted_at'])) ?>
                        </p>
                        <?php if (!empty($sub['file_url'])): ?>
                            <a href="download.php?file=<?= urlencode($sub['file_url']) ?>" class="btn-blue">Download Submission</a>
                        <?php endif; ?>
                        <form action="grade_task.php?task_id=<?= $task_id ?>" method="post" class="task-form">
                            <input type="hidden" name="submission_id" value="<?= $sub['submission_id'] ?>">
                            <div class="form-group">
                                <label for="grade-<?= $sub['submission_id'] ?>">Grade:</label>
                                <input type="text" id="grade-<?= $sub['submission_id'] ?>" name="grade"
                                       value="<?= htmlspecialchars($sub['grade'] ?? '') ?>"
                                       placeholder="e.g. 85/100">
                            </div>
                            <div class="form-group">
                                <label for="feedback-<?= $sub['submission_id'] ?>">Feedback:</label>
                                <textarea id="feedback-<?= $sub['submission_id'] ?>" name="feedback" placeholder="Enter feedback..."><?= htmlspecialchars($sub['feedback'] ?? '') ?></textarea>
                            </div>
                            <button type="submit" class="btn-blue">Save Grade & Feedback</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <a href="module.php?id=<?= $task['module_id'] ?? 0 ?>" class="btn-blue">Back to Module</a>
    </section>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>