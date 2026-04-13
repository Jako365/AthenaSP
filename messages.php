<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    header("Location: index.php");
    exit;
}

// Fetch conversations
$stmt = $conn->prepare("
    SELECT c.conversation_id, c.name, c.is_group, 
           GROUP_CONCAT(CASE WHEN u.user_id != ? THEN CONCAT(u.first_name, ' ', u.last_name) ELSE NULL END SEPARATOR ', ') AS participants,
           (SELECT message FROM messages WHERE conversation_id = c.conversation_id ORDER BY sent_at DESC LIMIT 1) AS last_message,
           (SELECT sent_at FROM messages WHERE conversation_id = c.conversation_id ORDER BY sent_at DESC LIMIT 1) AS last_sent
    FROM conversation_members cm
    JOIN conversation c ON cm.conversation_id = c.conversation_id
    JOIN conversation_members cm2 ON cm.conversation_id = cm2.conversation_id
    JOIN users u ON cm2.user_id = u.user_id
    WHERE cm.user_id = ?
    GROUP BY c.conversation_id
    ORDER BY last_sent DESC
");
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$conversations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch users for new chat (exclude self)
$stmt = $conn->prepare("
    SELECT user_id, CONCAT(first_name, ' ', last_name) AS name, role
    FROM users
    WHERE user_id != ?
    ORDER BY first_name, last_name
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$all_users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Selected conversation
$conversation_id = (int)($_GET['conversation_id'] ?? 0);

// Conversation info
$conv_info = null;
if ($conversation_id) {
    $stmt = $conn->prepare("SELECT name, is_group FROM conversation WHERE conversation_id = ?");
    $stmt->bind_param("i", $conversation_id);
    $stmt->execute();
    $conv_info = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages – Athena Student Portal</title>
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
    <script src="messages.js"></script>
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<!-- Google Translate (top-right) -->
<div id="google_translate_element" style="position:fixed; top:20px; right:20px; z-index:1000;"></div>
<script type="text/javascript">
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'cy,fr,es,zh-CN,ar',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');
}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<div class="messages-container">
    <!-- Conversation List -->
    <aside class="chat-list">
        <button class="btn-blue" onclick="toggleCreateForm()"></i> New Chat </button>

        <div id="create-form" style="display:none; margin:1.5rem 0;">
            <form action="create_chat.php" method="post" class="create-form">
                <label>
                    <input type="checkbox" name="is_group" onclick="toggleGroupOptions()"> Group Chat
                </label>

                <div id="group-name" style="display:none; margin-top:1rem;">
                    <label for="name">Group Name</label>
                    <input type="text" id="name" name="name" placeholder="e.g. Project Team">
                </div>

                <label>Select Members</label>
                <div class="checkbox-list" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
                    <?php foreach ($all_users as $u): ?>
                        <label>
                            <input type="checkbox" name="members[]" value="<?php echo $u['user_id']; ?>">
                            <?php echo htmlspecialchars($u['name']) . ' (' . ucfirst($u['role']) . ')'; ?>
                        </label><br>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn-blue">Create</button>
            </form>
        </div>

        <?php if (empty($conversations)): ?>
            <p class="empty-state">No chats yet - start one!</p>
        <?php else: ?>
            <?php foreach ($conversations as $conv): ?>
                <div class="chat-item <?php echo $conversation_id == $conv['conversation_id'] ? 'active' : ''; ?>">
                    <a href="?conversation_id=<?php echo $conv['conversation_id']; ?>">
                        <div class="name">
                            <?php echo htmlspecialchars($conv['name'] ?: $conv['participants'] ?: 'Chat'); ?>
                        </div>
                        <div class="preview">
                            <?php echo htmlspecialchars($conv['last_message'] ?? 'No messages yet'); ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </aside>

    <!-- Chat Area -->
    <main class="chat-panel">
        <?php if ($conversation_id && $conv_info): ?>
            <header class="chat-header">
                <h3><?php echo htmlspecialchars($conv_info['name'] ?: 'Chat'); ?></h3>
                <div class="chat-actions">
                    <?php if ($conv_info['is_group']): ?>
                        <a href="add_users.php?conversation_id=<?php echo $conversation_id; ?>" class="btn-blue">
                            <i class="fas fa-user-plus"></i> Add Users
                        </a>
                    <?php endif; ?>

                    <a href="leave_chat.php?conversation_id=<?php echo $conversation_id; ?>" 
                       class="btn-red"
                       onclick="return confirm('Leave this chat? You won\'t receive messages anymore.')">
                        <i class="fas fa-sign-out-alt"></i> Leave
                    </a>
                </div>
            </header>

            <div id="chat-messages" class="chat-messages">
                <p class="loading">Loading messages...</p>
            </div>

            <div class="chat-input">
                <form action="send_message.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="conversation_id" value="<?php echo $conversation_id; ?>">
                    <textarea name="message" placeholder="Type your message..." required></textarea>
                    <div class="input-controls">
                        <label for="attach" class="attach-btn" title="Attach file">
                            <i class="fas fa-paperclip"></i>
                        </label>
                        <input type="file" id="attach" name="attachment" hidden>
                        <button type="submit" class="btn-blue">Send</button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Select or start a conversation to begin messaging.</p>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
function toggleCreateForm() {
    const form = document.getElementById('create-form');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function toggleGroupOptions() {
    const isGroup = document.querySelector('input[name="is_group"]').checked;
    document.getElementById('group-name').style.display = isGroup ? 'block' : 'none';
}
</script>

<?php include 'partials/footer.php'; ?>

</body>
</html>