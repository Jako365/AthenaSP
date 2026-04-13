<?php
session_start();

// Redirect logged-in users straight to dashboard
if (isset($_SESSION['role'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Athena Student Portal</title>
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

<!-- Navbar  -->
<div class="navbar">
    <a href="index.php" class="logo-link">
        <img src="AthenaSP.png" alt="Athena Student Portal" class="logo-img">
    </a>

    <!-- No nav-links or dropdown when not logged in -->
    <div class="nav-links" style="visibility: hidden;">
    </div>

    <!-- User actions hidden on landing page -->
    <div class="user-actions" style="visibility: hidden;">
    </div>
</div>

<div class="hero-divider">
    <img src="istockphoto-1386452753-612x612.jpg" alt="Athena Student Portal Hero" loading="lazy">
    <!-- Optional: Overlay text or branding if the image allows space -->
    <div class="hero-overlay">
        <div class="hero-content">
            <h1>Welcome to AthenaSP</h1>
            <p>Your intelligent student companion — powered by wisdom and progress <br> <br></p>
            <a href="login.php" class="btn-yellow">Login</a>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>