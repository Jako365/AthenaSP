<?php
session_start();
require 'config.php';
require 'helpers/notifications.php';  

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

if (!$user_id || $role !== 'admin') {
    header("Location: index.php");
    exit;
}

$success_message = '';
$error_message = '';

// Fetch departments for select
$depts_stmt = $conn->prepare("SELECT department_id, name FROM departments ORDER BY name");
$depts_stmt->execute();
$departments = $depts_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$depts_stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = trim($_POST['course_name'] ?? '');
    $department_id = (int)$_POST['department_id'] ?? 0;
    $description = trim($_POST['description'] ?? '');

    if (empty($course_name) || empty($department_id)) {
        $error_message = "Please fill all required fields.";
    } else {
        // Insert new course
        $stmt = $conn->prepare("
            INSERT INTO courses (course_name, department_id, description)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("siis", $course_name, $department_id, $description);
        if ($stmt->execute()) {
            $success_message = "Course created successfully!";
            header("Location: admin_courses.php?success=saved");
            exit;
        } else {
            $error_message = "Failed to create course: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course – Athena Admin</title>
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
    <h1>Create Course</h1>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="create_course.php" method="post" class="task-form">
        <div class="form-group">
            <label for="course_name">Course Name <span class="required">*</span></label>
            <input type="text" id="course_name" name="course_name" required>
        </div>

        <div class="form-group">
            <label for="department_id">Department <span class="required">*</span></label>
            <select id="department_id" name="department_id" required>
                <option value="">Select Department</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['department_id']; ?>">
                        <?php echo htmlspecialchars($dept['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"></textarea>
        </div>

        <button type="submit" class="btn-blue">Create Course</button>
    </form>

    <a href="admin_course.php" class="btn-blue">Back to Courses List</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>