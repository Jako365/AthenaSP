<?php
session_start();
require 'config.php';
require 'helpers/notifications.php';  // Assuming you have this from earlier

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id || ($role !== 'lecturer' && $role !== 'admin')) {
    header("Location: index.php");
    exit;
}

$module_id = $_GET['module_id'] ?? 0;
if (!$module_id) {
    die("Invalid module ID.");
}

// Fetch module details (for title, course name)
$stmt = $conn->prepare("
    SELECT m.title AS module_title, c.course_name
    FROM modules m
    JOIN courses c ON m.course_id = c.course_id
    WHERE m.module_id = ?
");
$stmt->bind_param("i", $module_id);
$stmt->execute();
$module = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$module) {
    die("Module not found.");
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date = $_POST['due_date'] ?? '';
    $max_marks = (int)($_POST['max_marks'] ?? 0);
    $file_url = null;

    if (empty($title) || empty($due_date) || $max_marks <= 0) {
        $error_message = "Please fill all required fields.";
    } else {
        // Optional file upload (e.g. instructions PDF)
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
                $new_name = uniqid('task_') . '_' . $module_id . '.' . $file_ext;
                $upload_dir = 'uploads/task_instructions/';
                $upload_path = $upload_dir . $new_name;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $file_url = $upload_path;
                } else {
                    $error_message = "Failed to upload file.";
                }
            }
        }

        if (!$error_message) {
            // Insert new task
            $stmt = $conn->prepare("
                INSERT INTO tasks (module_id, title, description, file_url, due_date, max_marks)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("issssi", $module_id, $title, $description, $file_url, $due_date, $max_marks);
            if ($stmt->execute()) {
                $task_id = $conn->insert_id;

                // Notify all students in the module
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

                $notification_msg = "New assignment '" . htmlspecialchars($title) . "' has been posted in your module.";

                foreach ($students as $student) {
                    create_notification($conn, $student['student_id'], $notification_msg);
                }

                $success_message = "Assignment created successfully!";
                // Redirect back to module page
                header("Location: module.php?id=$module_id&success=assignment_created");
                exit;
            } else {
                $error_message = "Failed to create assignment.";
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
    <title>Create Assignment – Athena Student Portal</title>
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
    <h1>Create New Assignment</h1>
    <p class="info">For module: <?php echo htmlspecialchars($module['module_title']); ?> (<?php echo htmlspecialchars($module['course_name']); ?>)</p>
    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <form action="create_assignment.php?module_id=<?php echo $module_id; ?>" method="post" enctype="multipart/form-data" class="assignment-form">
        <div class="form-group">
            <label for="title">Assignment Title <span class="required">*</span></label>
            <input type="text" id="title" name="title" required placeholder="e.g. Week 5 Lab Report">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="6" placeholder="Enter assignment details, instructions, or rubric..."></textarea>
        </div>
        <div class="form-group">
            <label for="due_date">Due Date <span class="required">*</span></label>
            <input type="date" id="due_date" name="due_date" required>
        </div>
        <div class="form-group">
            <label for="max_marks">Max Marks <span class="required">*</span></label>
            <input type="number" id="max_marks" name="max_marks" min="1" required placeholder="e.g. 100">
        </div>
        <div class="form-group">
            <label for="instructions">Upload Instructions / Rubric (optional)</label>
            <input type="file" id="instructions" name="instructions" accept=".pdf,.doc,.docx">
            <small>PDF or Word document only, max 10MB</small>
        </div>
        <button type="submit" class="btn-blue">Create Assignment</button>
    </form>

    <a href="module.php?id=<?php echo $module_id; ?>" class="back-link">Back to Module</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>