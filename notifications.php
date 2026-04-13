<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// - Handle actions 
$action_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_all_read'])) {
        $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        $action_message = "All notifications marked as read.";
        header("Location: notifications.php?msg=" . urlencode($action_message));
        exit;
    }

    if (isset($_POST['clear_all'])) {
        $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        $action_message = "All notifications cleared.";
        header("Location: notifications.php?msg=" . urlencode($action_message));
        exit;
    }

   
}

// Show feedback message if redirected
if (isset($_GET['msg'])) {
    $action_message = htmlspecialchars($_GET['msg']);
}

// - Fetch notifications 
$stmt = $conn->prepare("
    SELECT notification_id, message, created_at, is_read
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 50
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Athena Student Portal</title>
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

<div class="notifications-container">
    <h1>Your Notifications</h1>

    <?php if ($action_message): ?>
        <div class="feedback"><?= $action_message ?></div>
    <?php endif; ?>

    <?php if (empty($notifications)): ?>
        <div class="empty-state">
            <h2>No notifications yet</h2>
            <p>You'll see updates here when new assignments, grades, or messages arrive.</p>
        </div>
    <?php else: ?>
        <div class="action-bar">
            <form method="POST" style="display:inline;">
                <button type="submit" name="mark_all_read" class="btn-blue">Mark All as Read</button>
            </form>

            <form method="POST" style="display:inline;" 
                  onsubmit="return confirm('Are you sure you want to permanently delete ALL notifications?');">
                <button type="submit" name="clear_all" class="btn-blue">Clear All Notifications</button>
            </form>
        </div>

        <div class="notifications-list">
            <?php foreach ($notifications as $notif): ?>
                <div class="notification-item <?= $notif['is_read'] ? 'read' : 'unread' ?>">
                    <p class="message"><?= htmlspecialchars($notif['message']) ?></p>
                    <p class="date"><?= date('d M Y H:i', strtotime($notif['created_at'])) ?></p>
                    
                    <?php if (!$notif['is_read']): ?>
                        <!-- You can keep GET or change to POST later -->
                        <a href="mark_read.php?notif_id=<?= $notif['notification_id'] ?>" 
                           class="btn-blue">Mark as Read</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>