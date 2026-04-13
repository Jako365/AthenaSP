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
    die("Invalid admin ID.");
}

// Fetch modules for select
$modules_stmt = $conn->prepare("SELECT module_id, title FROM modules ORDER BY title");
$modules_stmt->execute();
$modules = $modules_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$modules_stmt->close();

// Fetch admins for created_by select
$admins_stmt = $conn->prepare("
    SELECT a.admin_id, CONCAT(u.first_name, ' ', u.last_name) AS name
    FROM admins a
    JOIN users u ON a.admin_id = u.user_id
    ORDER BY u.first_name, u.last_name
");
$admins_stmt->execute();
$admins = $admins_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$admins_stmt->close();

// Fetch existing
$stmt = $conn->prepare("
    SELECT lr.module_id, lr.day_of_week, lr.start_time, lr.end_time, lr.location, lr.created_by
    FROM lectures_recurring lr
    WHERE lr.recurring_id = ?
");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    die("Lecture not found.");
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $module_id = (int)$_POST['module_id'] ?? 0;
    $day_of_week = (int)$_POST['day_of_week'] ?? 0;
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $created_by = (int)$_POST['created_by'] ?? 0;

    if (empty($module_id) || empty($day_of_week) || empty($start_time) || empty($end_time) || empty($created_by)) {
        $error_message = "Please fill all required fields.";
    } else {
        // Update lecture
        $stmt = $conn->prepare("
            UPDATE lectures_recurring
            SET module_id = ?, day_of_week = ?, start_time = ?, end_time = ?, location = ?, created_by = ?
            WHERE recurring_id = ?
        ");
        $stmt->bind_param(
            "iisssii",
            $module_id,
            $day_of_week,
            $start_time,
            $end_time,
            $location,
            $created_by,
            $item_id
        );
        if ($stmt->execute()) {
            $success_message = "Lecture updated successfully!";
            header("Location: admin_lectures.php?success=saved");
            exit;
        } else {
            $error_message = "Failed to update lecture: " . $stmt->error;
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
    <title>Edit Lecture – Athena Admin</title>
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
    <h1>Edit Lecture</h1>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="admin_lecture_edit.php?id=<?php echo $item_id; ?>" method="post" class="task-form">
        <div class="form-group">
            <label for="module_id">Module <span class="required">*</span></label>
            <select id="module_id" name="module_id" required>
                <option value="">Select Module</option>
                <?php foreach ($modules as $module): ?>
                    <option value="<?php echo $module['module_id']; ?>" <?php echo ($item['module_id'] ?? 0) == $module['module_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($module['title']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="day_of_week">Day of Week <span class="required">*</span></label>
            <select id="day_of_week" name="day_of_week" required>
                <option value="">Select Day</option>
                <option value="1" <?php echo ($item['day_of_week'] ?? 0) == 1 ? 'selected' : ''; ?>>Monday</option>
                <option value="2" <?php echo ($item['day_of_week'] ?? 0) == 2 ? 'selected' : ''; ?>>Tuesday</option>
                <option value="3" <?php echo ($item['day_of_week'] ?? 0) == 3 ? 'selected' : ''; ?>>Wednesday</option>
                <option value="4" <?php echo ($item['day_of_week'] ?? 0) == 4 ? 'selected' : ''; ?>>Thursday</option>
                <option value="5" <?php echo ($item['day_of_week'] ?? 0) == 5 ? 'selected' : ''; ?>>Friday</option>
                <option value="6" <?php echo ($item['day_of_week'] ?? 0) == 6 ? 'selected' : ''; ?>>Saturday</option>
                <option value="7" <?php echo ($item['day_of_week'] ?? 0) == 7 ? 'selected' : ''; ?>>Sunday</option>
            </select>
        </div>

        <div class="form-group">
            <label for="start_time">Start Time <span class="required">*</span></label>
            <input type="time" id="start_time" name="start_time" value="<?php echo htmlspecialchars($item['start_time'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="end_time">End Time <span class="required">*</span></label>
            <input type="time" id="end_time" name="end_time" value="<?php echo htmlspecialchars($item['end_time'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($item['location'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="created_by">Created By <span class="required">*</span></label>
            <select id="created_by" name="created_by" required>
                <option value="">Select Admin</option>
                <?php foreach ($admins as $admin): ?>
                    <option value="<?php echo $admin['admin_id']; ?>" <?php echo ($item['created_by'] ?? 0) == $admin['admin_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($admin['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn-blue">Save Lecture</button>
    </form>

    <a href="admin_lectures.php" class="btn-blue">Back to Lectures List</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>