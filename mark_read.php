<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    header("Location: index.php");
    exit;
}

// Mark a single notification as read
$notification_id = (int)($_GET['notif_id'] ?? 0);

if ($notification_id > 0) {
    // Mark one notification as read
    $stmt = $conn->prepare("
        UPDATE notifications 
        SET is_read = 1 
        WHERE notification_id = ? AND user_id = ?
    ");
    $stmt->bind_param("ii", $notification_id, $user_id);
    $stmt->execute();
    $stmt->close();
} else {
    // Mark ALL notifications as read (useful for "Mark All" button)
    $stmt = $conn->prepare("
        UPDATE notifications 
        SET is_read = 1 
        WHERE user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to notifications page
header("Location: notifications.php");
exit;
?>