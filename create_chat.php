<?php
session_start();
require 'config.php';

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: messages.php");
    exit;
}

// Get form data
$is_group = isset($_POST['is_group']) && $_POST['is_group'] === 'on' ? 1 : 0;
$group_name = trim($_POST['name'] ?? '');
$members = $_POST['members'] ?? []; // array of user_ids

// Validation
if (empty($members)) {
    header("Location: messages.php?error=no_members");
    exit;
}

// Clean members: remove duplicates, convert to int, exclude self
$members = array_unique(array_filter(array_map('intval', $members)));
$members = array_diff($members, [$user_id]);

if (empty($members)) {
    header("Location: messages.php?error=no_valid_members");
    exit;
}

// For 1:1 chat: force is_group = 0 if only one member
if (count($members) === 1) {
    $is_group = 0;
}

// Set conversation name
if ($is_group) {
    $conversation_name = !empty($group_name) ? $group_name : 'Group Chat';
} else {
    // 1:1 chat: use the recipient's name
    $recipient_id = $members[0];
    $stmt = $conn->prepare("SELECT CONCAT(first_name, ' ', last_name) AS name FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $recipient_id);
    $stmt->execute();
    $recipient = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $conversation_name = $recipient ? $recipient['name'] : 'New Chat';
}

// Create conversation
$stmt = $conn->prepare("INSERT INTO conversation (name, is_group, created_at) VALUES (?, ?, NOW())");
$stmt->bind_param("si", $conversation_name, $is_group);
$stmt->execute();
$conversation_id = $conn->insert_id;
$stmt->close();

// Add creator as member
$stmt = $conn->prepare("INSERT INTO conversation_members (conversation_id, user_id, joined_at) VALUES (?, ?, NOW())");
$stmt->bind_param("ii", $conversation_id, $user_id);
$stmt->execute();
$stmt->close();

// Add selected members
foreach ($members as $member_id) {
    $stmt = $conn->prepare("INSERT INTO conversation_members (conversation_id, user_id, joined_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $conversation_id, $member_id);
    $stmt->execute();
    $stmt->close();
}

// Welcome message
$welcome_msg = $is_group 
    ? "Group chat '$conversation_name' created."
    : "Conversation started with $conversation_name.";

$stmt = $conn->prepare("INSERT INTO messages (conversation_id, sender_id, message, sent_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $conversation_id, $user_id, $welcome_msg);
$stmt->execute();
$stmt->close();

// Redirect to the new chat
header("Location: messages.php?conversation_id=$conversation_id");
exit;
?>