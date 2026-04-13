<?php
session_start();
require 'config.php';
require 'helpers/notifications.php';

$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: messages.php");
    exit;
}

$conversation_id = (int)($_POST['conversation_id'] ?? 0);
$message_text = trim($_POST['message'] ?? '');
$attachment = null;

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

// Handle file attachment 
if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['attachment'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt'];
    $max_size = 10 * 1024 * 1024; // 10MB

    if (!in_array($file_ext, $allowed)) {
        $error = "Invalid file type. Allowed: JPG, PNG, GIF, PDF, DOC, DOCX, TXT.";
    } elseif ($file['size'] > $max_size) {
        $error = "File too large. Max 10MB.";
    } else {
        $new_name = uniqid('msg_') . '_' . $conversation_id . '.' . $file_ext;
        $upload_dir = 'uploads/chat_attachments/';
        $upload_path = $upload_dir . $new_name;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            $attachment = $upload_path;
        } else {
            $error = "Failed to upload attachment.";
        }
    }
}

// If there's no message text AND no attachment, reject
if (empty($message_text) && empty($attachment)) {
    header("Location: messages.php?conversation_id=$conversation_id&error=empty_message");
    exit;
}

$conn->begin_transaction();

try {
    // Insert the message
    $stmt = $conn->prepare("INSERT INTO messages (conversation_id, sender_id, message, sent_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $conversation_id, $user_id, $message_text);
    $stmt->execute();
    $message_id = $conn->insert_id;
    $stmt->close();

    // If there's an attachment, save it
    if ($attachment) {
        $file_type = in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif']) ? 'image' : 'file';
        $stmt = $conn->prepare("INSERT INTO message_attachments (message_id, file_url, file_type) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $message_id, $attachment, $file_type);
        $stmt->execute();
        $stmt->close();
    }

    // Notify other participants (not the sender)
    $stmt = $conn->prepare("
        SELECT user_id
        FROM conversation_members
        WHERE conversation_id = ? AND user_id != ?
    ");
    $stmt->bind_param("ii", $conversation_id, $user_id);
    $stmt->execute();
    $recipients = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $sender_name = $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; // or fetch from DB
    $msg = "New message from " . htmlspecialchars($sender_name) . " in " . ($conv['name'] ?? 'the chat');

    foreach ($recipients as $rec) {
        create_notification($conn, $rec['user_id'], $msg);
    }

    $conn->commit();
} catch (Exception $e) {
    $conn->rollback();
    header("Location: messages.php?conversation_id=$conversation_id&error=send_failed");
    exit;
}

// Redirect back to the conversation
header("Location: messages.php?conversation_id=$conversation_id");
exit;
?>