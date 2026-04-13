<?php
session_start();
require 'config.php';
header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;
$data = json_decode(file_get_contents('php://input'), true);

$conv_id = $data['conversation_id'] ?? null;
$new_name = trim($data['name'] ?? '');

if (!$user_id || !$conv_id || !$new_name) exit(json_encode(['success'=>false,'error'=>'Missing data']));

// Ensure user is a member
$stmt = $conn->prepare("SELECT 1 FROM conversation_members WHERE conversation_id = ? AND user_id = ?");
$stmt->bind_param("ii", $conv_id, $user_id);
$stmt->execute();
if (!$stmt->get_result()->fetch_assoc()) exit(json_encode(['success'=>false,'error'=>'Not a member']));
$stmt->close();

// Update name
$stmt = $conn->prepare("UPDATE conversation SET name = ? WHERE conversation_id = ?");
$stmt->bind_param("si", $new_name, $conv_id);
if ($stmt->execute()) echo json_encode(['success'=>true]);
else echo json_encode(['success'=>false,'error'=>$stmt->error]);
$stmt->close();
?>
