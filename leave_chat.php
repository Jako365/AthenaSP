<?php
session_start();
require 'config.php';
require 'helpers/notifications.php';

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    header("Location: index.php");
    exit;
}

$conversation_id = (int)($_GET['conversation_id'] ?? 0);
if (!$conversation_id) {
    header("Location: messages.php?error=no_conversation");
    exit;
}

// Check if user is in this conversation
$stmt = $conn->prepare("
    SELECT 1 FROM conversation_members WHERE conversation_id = ? AND user_id = ?
");
$stmt->bind_param("ii", $conversation_id, $user_id);
$stmt->execute();
if (!$stmt->get_result()->num_rows) {
    header("Location: messages.php?error=not_member");
    exit;
}
$stmt->close();

// Remove the user from the conversation
$stmt = $conn->prepare("
    DELETE FROM conversation_members WHERE conversation_id = ? AND user_id = ?
");
$stmt->bind_param("ii", $conversation_id, $user_id);
$stmt->execute();
$stmt->close();

// Check if conversation is now empty (no members left)
$stmt = $conn->prepare("SELECT COUNT(*) AS member_count FROM conversation_members WHERE conversation_id = ?");
$stmt->bind_param("i", $conversation_id);
$stmt->execute();
$member_count = $stmt->get_result()->fetch_assoc()['member_count'] ?? 0;
$stmt->close();

// If no members left, delete the conversation 
if ($member_count == 0) {
    $stmt = $conn->prepare("DELETE FROM conversation WHERE conversation_id = ?");
    $stmt->bind_param("i", $conversation_id);
    $stmt->execute();
    $stmt->close();
}

// Notify remaining members (if any)
if ($member_count > 0) {
    $msg = "A member has left the conversation.";
    $stmt = $conn->prepare("
        SELECT user_id FROM conversation_members WHERE conversation_id = ? AND user_id != ?
    ");
    $stmt->bind_param("ii", $conversation_id, $user_id);
    $stmt->execute();
    $recipients = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($recipients as $rec) {
        create_notification($conn, $rec['user_id'], $msg);
    }
}

// Redirect back to messages list
header("Location: messages.php");
exit;
?>