<?php
session_start();
require 'config.php';

// Redirect if not logged in
if (empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$role    = $_SESSION['role'] ?? '';

// Fetch course IDs based on role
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
} else { // admin
    $stmt = $conn->prepare("SELECT course_id FROM courses");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $course_ids[] = $row['course_id'];
    }
    $stmt->close();
}

// Fetch modules if any courses
$modules = [];
if ($course_ids) {
    $placeholders = implode(',', array_fill(0, count($course_ids), '?'));
    $types = str_repeat('i', count($course_ids));

    $stmt = $conn->prepare("
        SELECT m.module_id, m.title, m.description, m.slug, c.course_name, c.banner_image 
        FROM modules m
        JOIN courses c ON m.course_id = c.course_id
        WHERE m.course_id IN ($placeholders)
        ORDER BY c.course_name, m.title
    ");
    $stmt->bind_param($types, ...$course_ids);
    $stmt->execute();
    $modules = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Modules - Athena Student Portal</title>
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

<?php if ($modules): ?>
    <?php 
    $banner = $modules[0]['banner_image'] ?? 'images/default-banner.jpg';
    $course = $modules[0]['course_name'] ?? 'Your Courses';
    ?>
    <div class="hero-divider">
        <img src="<?= htmlspecialchars($banner) ?>" alt="<?= htmlspecialchars($course) ?> Banner" loading="lazy">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1><?= htmlspecialchars($course) ?></h1>
                <p>Your enrolled modules and study materials</p>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="container">
    <?php if (empty($modules)): ?>
        <div class="empty-state">
            <h2>No modules enrolled yet</h2>
            <p>Contact your administrator or lecturer if this seems incorrect.</p>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($modules as $mod): ?>
                <a href="module.php?slug=<?= htmlspecialchars($mod['slug']) ?>" class="card">
                    <h3><?= htmlspecialchars($mod['title']) ?></h3>
                    <p><?= htmlspecialchars($mod['description'] ?: 'No description available') ?></p>
                    <span class="course-name"><?= htmlspecialchars($mod['course_name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>