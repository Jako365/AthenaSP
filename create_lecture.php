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

// Fetch modules for select
$modules_stmt = $conn->prepare("SELECT module_id, title FROM modules ORDER BY title");
$modules_stmt->execute();
$modules = $modules_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$modules_stmt->close();

// Fetch admins for created_by select (assuming admins only; expand if lecturers needed)
$admins_stmt = $conn->prepare("
    SELECT a.admin_id, CONCAT(u.first_name, ' ', u.last_name) AS name
    FROM admins a
    JOIN users u ON a.admin_id = u.user_id
    ORDER BY u.first_name, u.last_name
");
$admins_stmt->execute();
$admins = $admins_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$admins_stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $module_id = (int)$_POST['module_id'] ?? 0;
    $day_of_week = (int)$_POST['day_of_week'] ?? 0;
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $type = $_POST['type'] ?? 'lecture'; // Default to 'lecture'
    $description = trim($_POST['description'] ?? '');
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $created_by = (int)$_POST['created_by'] ?? 0;

    if (empty($module_id) || empty($day_of_week) || empty($start_time) || empty($end_time) ||
        empty($start_date) || empty($end_date) || empty($created_by)) {
        $error_message = "Please fill all required fields.";
    } else {
        // Insert new lecture
        $stmt = $conn->prepare("
            INSERT INTO lectures_recurring 
            (module_id, day_of_week, start_time, end_time, location, type, description, start_date, end_date, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "iisssssssi",
            $module_id, $day_of_week, $start_time, $end_time, $location, 
            $type, $description, $start_date, $end_date, $created_by
        );
        if ($stmt->execute()) {
            $success_message = "Lecture created successfully!";
            header("Location: admin_lectures.php?success=saved");
            exit;
        } else {
            $error_message = "Failed to create lecture: " . $stmt->error;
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
    <title>Create Lecture – Athena Admin</title>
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
    <h1>Create Lecture</h1>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="create_lecture.php" method="post" class="task-form">
        <div class="form-group">
            <label for="module_id">Module <span class="required">*</span></label>
            <select id="module_id" name="module_id" required>
                <option value="">Select Module</option>
                <?php foreach ($modules as $module): ?>
                    <option value="<?php echo $module['module_id']; ?>">
                        <?php echo htmlspecialchars($module['title']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="day_of_week">Day of Week <span class="required">*</span></label>
            <select id="day_of_week" name="day_of_week" required>
                <option value="">Select Day</option>
                <option value="1">Monday</option>
                <option value="2">Tuesday</option>
                <option value="3">Wednesday</option>
                <option value="4">Thursday</option>
                <option value="5">Friday</option>
                <option value="6">Saturday</option>
                <option value="7">Sunday</option>
            </select>
        </div>

        <div class="form-group">
            <label for="start_time">Start Time <span class="required">*</span></label>
            <input type="time" id="start_time" name="start_time" required>
        </div>

        <div class="form-group">
            <label for="end_time">End Time <span class="required">*</span></label>
            <input type="time" id="end_time" name="end_time" required>
        </div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location">
        </div>

        <div class="form-group">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="lecture" selected>Lecture</option>
                <option value="seminar">Seminar</option>
                <option value="lab">Lab</option>
                <option value="tutorial">Tutorial</option>
            </select>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"></textarea>
        </div>

        <div class="form-group">
            <label for="start_date">Start Date <span class="required">*</span></label>
            <input type="date" id="start_date" name="start_date" required>
        </div>

        <div class="form-group">
            <label for="end_date">End Date <span class="required">*</span></label>
            <input type="date" id="end_date" name="end_date" required>
        </div>

        <div class="form-group">
            <label for="created_by">Created By <span class="required">*</span></label>
            <select id="created_by" name="created_by" required>
                <option value="">Select Admin</option>
                <?php foreach ($admins as $admin): ?>
                    <option value="<?php echo $admin['admin_id']; ?>">
                        <?php echo htmlspecialchars($admin['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn-blue">Create Lecture</button>
    </form>

    <a href="admin_lectures.php" class="btn-blue">Back to Lectures List</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>