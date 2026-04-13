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

// Fetch courses for select
$courses_stmt = $conn->prepare("SELECT course_id, course_name FROM courses ORDER BY course_name");
$courses_stmt->execute();
$courses = $courses_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$courses_stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $enrolment_year = (int)$_POST['enrolment_year'] ?? 0;
    $course_id = (int)$_POST['course_id'] ?? 0;
    $profile_picture = ''; // Default empty

    if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password) || $enrolment_year <= 0 || $course_id <= 0) {
        $error_message = "Please fill all required fields.";
    } else {
        // Optional: upload picture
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
                $new_name = uniqid('profile_') . '_' . time() . '.' . $file_ext;
                $upload_dir = 'uploads/profiles/';
                $upload_path = $upload_dir . $new_name;

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $profile_picture = $upload_path;
                } else {
                    $error_message = "Failed to upload image.";
                }
            }
        }

        if (!$error_message) {
            $conn->begin_transaction();
            try {
                // Create new user
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (first_name, last_name, username, email, password_hash, role, profile_picture) VALUES (?, ?, ?, ?, ?, 'student', ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssss", $first_name, $last_name, $username, $email, $password_hash, $profile_picture);
                $stmt->execute();
                $new_id = $stmt->insert_id;

                // Create student
                $stmt_student = $conn->prepare("INSERT INTO students (student_id, first_name, last_name, enrolment_year, course_id) VALUES (?, ?, ?, ?, ?)");
                $stmt_student->bind_param("issii", $new_id, $first_name, $last_name, $enrolment_year, $course_id);
                $stmt_student->execute();

                $conn->commit();
                $success_message = "Student created successfully!";
                header("Location: admin_students.php?success=saved");
                exit;
            } catch (Exception $e) {
                $conn->rollback();
                $error_message = "Failed to create student. " . $e->getMessage();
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
    <title>Create Student – Athena Admin</title>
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
    <h1>Create Student</h1>

    <?php if ($success_message): ?>
        <div class="alert success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="alert error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="create_student.php" method="post" enctype="multipart/form-data" class="task-form">
        <div class="form-group">
            <label for="first_name">First Name <span class="required">*</span></label>
            <input type="text" id="first_name" name="first_name" required>
        </div>

        <div class="form-group">
            <label for="last_name">Last Name <span class="required">*</span></label>
            <input type="text" id="last_name" name="last_name" required>
        </div>

        <div class="form-group">
            <label for="username">Username <span class="required">*</span></label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password <span class="required">*</span></label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="enrolment_year">Enrolment Year <span class="required">*</span></label>
            <input type="number" id="enrolment_year" name="enrolment_year" min="1900" max="<?php echo date('Y'); ?>" value="<?php echo date('Y'); ?>" required>
        </div>

        <div class="form-group">
            <label for="course_id">Course <span class="required">*</span></label>
            <select id="course_id" name="course_id" required>
                <option value="">Select Course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?php echo $course['course_id']; ?>">
                        <?php echo htmlspecialchars($course['course_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="profile_picture">Profile Picture (optional)</label>
            <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            <small>JPG, PNG, GIF only, max 2MB</small>
        </div>

        <button type="submit" class="btn-blue">Create Student</button>
    </form>

    <a href="admin_students.php" class="btn-blue">Back to Students List</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>