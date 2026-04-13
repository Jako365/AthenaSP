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

$item_id = $_GET['id'] ?? 0;
if (!$item_id) {
    die("Invalid department ID.");
}

// Fetch existing
$stmt = $conn->prepare("
    SELECT name, description
    FROM departments
    WHERE department_id = ?
");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    die("Department not found.");
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        $error_message = "Please fill the required fields.";
    } else {
        // Update department
        $stmt = $conn->prepare("
            UPDATE departments
            SET name = ?, description = ?
            WHERE department_id = ?
        ");
        $stmt->bind_param("ssi", $name, $description, $item_id);
        if ($stmt->execute()) {
            $success_message = "Department updated successfully!";
            header("Location: admin_departments.php?success=saved");
            exit;
        } else {
            $error_message = "Failed to update department: " . $stmt->error;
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
    <title>Edit Department – Athena Admin</title>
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
    <h1>Edit Department</h1>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="admin_department_edit.php?id=<?php echo $item_id; ?>" method="post" class="task-form">
        <div class="form-group">
            <label for="name">Department Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn-blue">Save Department</button>
    </form>

    <a href="admin_departments.php" class="btn-blue">Back to Departments List</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>