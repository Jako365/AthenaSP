<?php
session_start();
require 'config.php';
require 'helpers/notifications.php';  // ← ADD THIS LINE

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

// Check if this is a group chat and user is a member
$stmt = $conn->prepare("
    SELECT c.is_group, cm.user_id AS is_member
    FROM conversation c
    LEFT JOIN conversation_members cm ON c.conversation_id = cm.conversation_id AND cm.user_id = ?
    WHERE c.conversation_id = ?
");
$stmt->bind_param("ii", $user_id, $conversation_id);
$stmt->execute();
$conv = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$conv || !$conv['is_member'] || !$conv['is_group']) {
    header("Location: messages.php?error=invalid_or_not_group");
    exit;
}

// Fetch all users except self and current members
$stmt = $conn->prepare("
    SELECT u.user_id, CONCAT(u.first_name, ' ', u.last_name) AS name, u.role
    FROM users u
    WHERE u.user_id != ?
    AND u.user_id NOT IN (
        SELECT user_id FROM conversation_members WHERE conversation_id = ?
    )
    ORDER BY u.first_name, u.last_name
");
$stmt->bind_param("ii", $user_id, $conversation_id);
$stmt->execute();
$available_users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Handle adding users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_users'])) {
    $new_members = $_POST['new_members'] ?? [];
    $new_members = array_filter(array_map('intval', $new_members));

    if (empty($new_members)) {
        $error = "No users selected.";
    } else {
        $conn->begin_transaction();
        try {
            foreach ($new_members as $member_id) {
                $stmt = $conn->prepare("
                    INSERT IGNORE INTO conversation_members (conversation_id, user_id, joined_at)
                    VALUES (?, ?, NOW())
                ");
                $stmt->bind_param("ii", $conversation_id, $member_id);
                $stmt->execute();
                $stmt->close();

                // Notify the new member
                $msg = "You have been added to the group chat: " . htmlspecialchars($conv['name'] ?? 'Group Chat');
                create_notification($conn, $member_id, $msg);
            }

            $conn->commit();
            $success = "Users added successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Failed to add users: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Users to Chat – Athena Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container add-users-page">
    <h1>Add Users to Chat</h1>
    <p>Group: <?php echo htmlspecialchars($conv['name'] ?? 'Unnamed Group'); ?></p>

    <?php if (isset($success)): ?>
        <div class="alert success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (empty($available_users)): ?>
        <p class="no-content">No more users available to add.</p>
    <?php else: ?>
        <form action="add_users.php?conversation_id=<?php echo $conversation_id; ?>" method="post">
            <input type="hidden" name="add_users" value="1">

            <div class="form-group">
                <label>Select users to add:</label>
                <div class="checkbox-list" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
                    <?php foreach ($available_users as $u): ?>
                        <label>
                            <input type="checkbox" name="new_members[]" value="<?php echo $u['user_id']; ?>">
                            <?php echo htmlspecialchars($u['name']) . ' (' . ucfirst($u['role']) . ')'; ?>
                        </label><br>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="btn-blue">Add Selected Users</button>
        </form>
    <?php endif; ?>

    <a href="messages.php?conversation_id=<?php echo $conversation_id; ?>" class="btn-blue">Back to Chat</a>
</div>

<?php include 'partials/footer.php'; ?>

</body>
</html>