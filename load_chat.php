<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id) {
    http_response_code(403);
    echo '<div class="error">Unauthorized access.</div>';
    exit;
}

// Get conversation ID
$conversation_id = (int)($_GET['conversation_id'] ?? 0);
if ($conversation_id <= 0) {
    echo '<div class="error">Invalid conversation ID.</div>';
    exit;
}

// Check if user is a member of this conversation
$stmt = $conn->prepare("
    SELECT 1 
    FROM conversation_members 
    WHERE conversation_id = ? AND user_id = ?
");
$stmt->bind_param("ii", $conversation_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    http_response_code(403);
    echo '<div class="error">You are not part of this conversation.</div>';
    exit;
}
$stmt->close();

// Fetch messages
$stmt = $conn->prepare("
    SELECT m.message_id, m.message, m.sent_at,
           COALESCE(CONCAT(u.first_name, ' ', u.last_name), 'Unknown') AS sender_name,
           u.user_id AS sender_id,
           ma.file_url
    FROM messages m
    JOIN users u ON m.sender_id = u.user_id
    LEFT JOIN message_attachments ma ON m.message_id = ma.message_id
    WHERE m.conversation_id = ?
    ORDER BY m.sent_at ASC
");
$stmt->bind_param("i", $conversation_id);
$stmt->execute();
$messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Mark messages as read (only those from other users)
$stmt = $conn->prepare("
    UPDATE messages
    SET is_read = 1
    WHERE conversation_id = ? AND sender_id != ? AND is_read = 0
");
$stmt->bind_param("ii", $conversation_id, $user_id);
$stmt->execute();
$stmt->close();
?>

<!-- Messages HTML (returned to JS via fetch) -->
<?php if (empty($messages)): ?>
    <div class="no-messages">No messages yet. Say hello!</div>
<?php else: ?>
    <?php foreach ($messages as $msg): ?>
        <div class="message <?php echo ($msg['sender_id'] == $user_id) ? 'sent' : 'received'; ?>">
            <div class="sender">
                <?php echo htmlspecialchars($msg['sender_name']); ?>
                <small><?php echo date('H:i', strtotime($msg['sent_at'])); ?></small>
            </div>
            <div class="content">
                <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                <?php if (!empty($msg['file_url'])): ?>
                    <div class="attachment">
                        <a href="download.php?file=<?php echo urlencode($msg['file_url']); ?>" target="_blank">
                            <?php
                            $ext = strtolower(pathinfo($msg['file_url'], PATHINFO_EXTENSION));
                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                echo '<img src="' . htmlspecialchars($msg['file_url']) . '" alt="Attachment" class="msg-image">';
                            } else {
                                echo 'Attachment: ' . htmlspecialchars(basename($msg['file_url']));
                            }
                            ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>