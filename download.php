<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    die("Unauthorized - Please log in.");
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';

$file_path = $_GET['file'] ?? '';

if (!$file_path) {
    http_response_code(404);
    die("File not specified.");
}

/*
-----------------------------------
Secure file path check
-----------------------------------
*/

$real_path = realpath($file_path);

$allowed_dirs = [
    realpath('uploads/submissions/'),
    realpath('uploads/chat_attachments/')
];

$valid = false;

foreach ($allowed_dirs as $dir) {
    if ($dir && strpos($real_path, $dir) === 0) {
        $valid = true;
        break;
    }
}

if (!$real_path || !$valid || !file_exists($real_path)) {
    http_response_code(403);
    die("Invalid file path.");
}

/*
-----------------------------------
Check if file is a chat attachment
-----------------------------------
*/

$stmt = $conn->prepare("
    SELECT m.conversation_id
    FROM message_attachments ma
    JOIN messages m ON ma.message_id = m.message_id
    WHERE ma.file_url = ?
");

$stmt->bind_param("s", $file_path);
$stmt->execute();
$chat = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($chat) {

    $stmt = $conn->prepare("
        SELECT 1
        FROM conversation_members
        WHERE conversation_id = ? AND user_id = ?
    ");

    $stmt->bind_param("ii", $chat['conversation_id'], $user_id);
    $stmt->execute();

    if (!$stmt->get_result()->num_rows) {
        http_response_code(403);
        die("Unauthorized.");
    }

    $stmt->close();

    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($real_path) . '"');
    header('Content-Length: ' . filesize($real_path));
    readfile($real_path);
    exit;
}

/*
-----------------------------------
Otherwise check assignment submission
-----------------------------------
*/

$stmt = $conn->prepare("
    SELECT s.student_id, c.lecturer_id
    FROM submissions s
    JOIN tasks t ON s.task_id = t.task_id
    JOIN modules m ON t.module_id = m.module_id
    JOIN courses c ON m.course_id = c.course_id
    WHERE s.file_url = ?
");

$stmt->bind_param("s", $file_path);
$stmt->execute();
$submission = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$submission) {
    http_response_code(404);
    die("File record not found.");
}

$authorized = false;

if ($role === 'student' && $user_id == $submission['student_id']) {
    $authorized = true;
}

if ($role === 'lecturer' && $user_id == $submission['lecturer_id']) {
    $authorized = true;
}

if ($role === 'admin') {
    $authorized = true;
}

if (!$authorized) {
    http_response_code(403);
    die("Unauthorized.");
}

/*
-----------------------------------
Send file
-----------------------------------
*/

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($real_path) . '"');
header('Content-Length: ' . filesize($real_path));

readfile($real_path);
exit;
?>