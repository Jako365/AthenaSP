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
    die("Invalid student ID.");
}

// Fetch courses for select
$courses_stmt = $conn->prepare("SELECT course_id, course_name FROM courses ORDER BY course_name");
$courses_stmt->execute();
$courses = $courses_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$courses_stmt->close();

// Fetch existing
$stmt = $conn->prepare("
    SELECT u.first_name, u.last_name, u.username, u.email, u.profile_picture,
           s.enrolment_year, s.course_id
    FROM students s
    JOIN users u ON s.student_id = u.user_id
    WHERE s.student_id = ?
");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    die("Student not found.");
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $enrolment_year = (int)$_POST['enrolment_year'] ?? 0;
    $course_id = (int)$_POST['course_id'] ?? 0;
    $profile_picture = $item['profile_picture'] ?? ''; // Keep existing by default

    if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || $enrolment_year <= 0 || $course_id <= 0) {
        $error_message = "Please fill all required fields.";
    } else {
        // Optional: upload new picture
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_picture'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $max_size = 2 * 1024 * 1024; // 2MB

            if (!in_array($file_ext, $allowed)) {
                $error_message = "Invalid image type. Allowed: JPG, PNG, GIF.";
            } elseif ($file['size'] > $max_size) {
                $error_message = "Image too large. Max 2MB.";
            } else {
                $new_name = uniqid('profile_') . '_' . $item_id . '.' . $file_ext;
                $upload_dir = 'uploads/profiles/';
                $upload_path = $upload_dir . $new_name;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    // Delete old if exists and different
                    if ($item['profile_picture'] && file_exists($item['profile_picture']) && $item['profile_picture'] !== $upload_path) {
                        unlink($item['profile_picture']);
                    }
                    $profile_picture = $upload_path;
                } else {
                    $error_message = "Failed to upload image.";
                }
            }
        }

        if (!$error_message) {
            $conn->begin_transaction();
            try {
                // Update users
                $sql = "UPDATE users SET first_name = ?, last_name = ?, username = ?, email = ?, profile_picture = ? WHERE user_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssi", $first_name, $last_name, $username, $email, $profile_picture, $item_id);
                $stmt->execute();

                // Optional password update
                if (!empty($password)) {
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt_pass = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
                    $stmt_pass->bind_param("si", $password_hash, $item_id);
                    $stmt_pass->execute();
                }

                // Update students
                $stmt_student = $conn->prepare("UPDATE students SET first_name = ?, last_name = ?, enrolment_year = ?, course_id = ? WHERE student_id = ?");
                $stmt_student->bind_param("ssiii", $first_name, $last_name, $enrolment_year, $course_id, $item_id);
                $stmt_student->execute();

                $conn->commit();
                $success_message = "Student updated successfully!";
                header("Location: admin_students.php?success=saved");
                exit;
            } catch (Exception $e) {
                $conn->rollback();
                $error_message = "Failed to save student. " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student – Athena Admin</title>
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
    <h1>Edit Student</h1>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="admin_student_edit.php?id=<?php echo $item_id; ?>" method="post" enctype="multipart/form-data" class="task-form">
        <div class="form-group">
            <label for="first_name">First Name <span class="required">*</span></label>
            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($item['first_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="last_name">Last Name <span class="required">*</span></label>
            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($item['last_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="username">Username <span class="required">*</span></label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($item['username'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($item['email'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password (Leave blank to keep current)</label>
            <input type="password" id="password" name="password">
        </div>

        <div class="form-group">
            <label for="enrolment_year">Enrolment Year <span class="required">*</span></label>
            <input type="number" id="enrolment_year" name="enrolment_year" min="1900" max="<?php echo date('Y'); ?>" value="<?php echo htmlspecialchars($item['enrolment_year'] ?? date('Y')); ?>" required>
        </div>

        <div class="form-group">
            <label for="course_id">Course <span class="required">*</span></label>
            <select id="course_id" name="course_id" required>
                <option value="">Select Course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo $course['course_id']; ?>" <?php echo ($item['course_id'] ?? 0) == $course['course_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($course['course_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="profile_picture">Profile Picture (optional)</label>
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            <?php if (!empty($item['profile_picture'])): ?>
                <small>Current: <img src="<?php echo htmlspecialchars($item['profile_picture']); ?>" alt="Profile" style="max-width: 100px;"></small>
            <?php endif; ?>
            <small>JPG, PNG, GIF only, max 2MB</small>
        </div>

        <button type="submit" class="btn-blue">Save Student</button>
    </form>

    <a href="admin_students.php" class="btn-blue">Back to Students List</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>