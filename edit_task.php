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
$task_id = $_GET['task_id'] ?? 0;
if (!$task_id) {
    die("Invalid task ID.");
}
// Fetch current task details
$stmt = $conn->prepare("
    SELECT t.title, t.description, t.file_url, t.due_date, t.max_marks,
           m.module_id, m.title AS module_title, m.slug, c.course_name
    FROM tasks t
    JOIN modules m ON t.module_id = m.module_id
    JOIN courses c ON m.course_id = c.course_id
    WHERE t.task_id = ?
");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$task) {
    die("Task not found.");
}
$module_id = $task['module_id'];
$module_slug = $task['slug'];
$success_message = '';
$error_message = '';
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date = $_POST['due_date'] ?? '';
    $max_marks = (int)($_POST['max_marks'] ?? 0);
    $file_url = $task['file_url']; // Keep existing file by default
    if (empty($title) || empty($due_date) || $max_marks <= 0) {
        $error_message = "Please fill all required fields.";
    } else {
        // Optional: upload new file (replaces old one)
        if (isset($_FILES['instructions']) && $_FILES['instructions']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['instructions'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx'];
            $max_size = 10 * 1024 * 1024; // 10MB
            if (!in_array($file_ext, $allowed)) {
                $error_message = "Invalid file type. Allowed: PDF, DOC, DOCX.";
            } elseif ($file['size'] > $max_size) {
                $error_message = "File too large. Max 10MB.";
            } else {
                $new_name = uniqid('task_') . '_' . $module_id . '_' . $task_id . '.' . $file_ext;
                $upload_dir = 'uploads/task_instructions/';
                $upload_path = $upload_dir . $new_name;
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $file_url = $upload_path;
                    // Optional: delete old file if exists
                    if ($task['file_url'] && file_exists($task['file_url'])) {
                        unlink($task['file_url']);
                    }
                } else {
                    $error_message = "Failed to upload file.";
                }
            }
        }
        if (!$error_message) {
            // Update task
            $stmt = $conn->prepare("
                UPDATE tasks
                SET title = ?, description = ?, file_url = ?, due_date = ?, max_marks = ?
                WHERE task_id = ?
            ");
            $stmt->bind_param("ssssii", $title, $description, $file_url, $due_date, $max_marks, $task_id);
            if ($stmt->execute()) {
                $success_message = "Assignment updated successfully!";
                $stmt_notify = $conn->prepare("
                    SELECT s.student_id
                    FROM students s
                    JOIN courses c ON s.course_id = c.course_id
                    JOIN modules m ON c.course_id = m.course_id
                    WHERE m.module_id = ?
                ");
                $stmt_notify->bind_param("i", $module_id);
                $stmt_notify->execute();
                $students = $stmt_notify->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt_notify->close();
                $msg = "The assignment '" . htmlspecialchars($title) . "' has been updated.";
                foreach ($students as $student) {
                    create_notification($conn, $student['student_id'], $msg);
                }
                header("Location: module.php?slug=$module_slug&success=assignment_updated");
                exit;
            } else {
                $error_message = "Failed to update assignment.";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Assignment – Athena Student Portal</title>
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
<div class="container task-page">
    <h1>Edit Assignment</h1>
    <p class="subtitle">For module: <?php echo htmlspecialchars($task['module_title']); ?> (<?php echo htmlspecialchars($task['course_name']); ?>)</p>
    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <form action="edit_task.php?task_id=<?php echo $task_id; ?>" method="post" enctype="multipart/form-data" class="task-form">
        <div class="form-group">
            <label for="title">Assignment Title <span class="required">*</span></label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="6"><?php echo htmlspecialchars($task['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label for="due_date">Due Date <span class="required">*</span></label>
            <input type="date" id="due_date" name="due_date" value="<?php echo htmlspecialchars($task['due_date']); ?>" required>
        </div>
        <div class="form-group">
            <label for="max_marks">Max Marks <span class="required">*</span></label>
            <input type="number" id="max_marks" name="max_marks" min="1" value="<?php echo htmlspecialchars($task['max_marks']); ?>" required>
        </div>
        <div class="form-group">
            <label for="instructions">Update Instructions / Rubric (optional)</label>
            <input type="file" id="instructions" name="instructions" accept=".pdf,.doc,.docx">
            <?php if (!empty($task['file_url'])): ?>
                <small>Current file: <a href="download.php?file=<?php echo urlencode($task['file_url']); ?>" target="_blank">View</a></small>
            <?php endif; ?>
            <small>PDF or Word document only, max 10MB</small>
        </div>
        <button type="submit" class="btn-blue">Save Changes</button>
    </form>
    <a href="module.php?slug=<?php echo $module_slug; ?>" class="btn-blue">Back to Module</a>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>