<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $task_id   = (int)($_POST['task_id'] ?? 0);
    $module_id = (int)($_POST['module_id'] ?? 0);

    if (!$task_id || !$module_id || !isset($_FILES['submission']) || $_FILES['submission']['error'] !== UPLOAD_ERR_OK) {
        header("Location: index.php");
        exit;
    }
    
    $stmt = $conn->prepare("SELECT slug FROM modules WHERE module_id = ?");
    $stmt->bind_param("i", $module_id);
    $stmt->execute();
    $slug = $stmt->get_result()->fetch_assoc()['slug'] ?? '';
    $stmt->close();

    if (!$slug) {
        header("Location: index.php");
        exit;
    }

    $stmt = $conn->prepare("
        SELECT t.task_id
        FROM tasks t
        JOIN modules m ON t.module_id = m.module_id
        JOIN courses c ON m.course_id = c.course_id
        JOIN students s ON c.course_id = s.course_id
        WHERE t.task_id = ? AND t.module_id = ? AND s.student_id = ?
    ");
    $stmt->bind_param("iii", $task_id, $module_id, $user_id);
    $stmt->execute();

    if (!$stmt->get_result()->num_rows) {
        header("Location: module.php?slug=$slug&error=unauthorized");
        exit;
    }
    $stmt->close();

    $file = $_FILES['submission'];

    $original_name = $file['name'];
    $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    $allowed_ext = ['pdf','doc','docx','ppt','pptx','zip','rar'];
    $max_size = 10 * 1024 * 1024;

    if (!in_array($file_ext, $allowed_ext)) {
        header("Location: module.php?slug=$slug&error=invalid_type");
        exit;
    }

    if ($file['size'] > $max_size) {
        header("Location: module.php?slug=$slug&error=too_large");
        exit;
    }

    $new_name = uniqid('sub_') . '_' . $user_id . '_' . $task_id . '.' . $file_ext;

    $upload_dir = 'uploads/submissions/';
    $upload_path = $upload_dir . $new_name;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $upload_path)) {

        $stmt = $conn->prepare("
            INSERT INTO submissions
            (task_id, student_id, file_url, original_filename, text_submission, submitted_at, grade, feedback, graded_at)
            VALUES (?, ?, ?, ?, NULL, NOW(), NULL, NULL, NULL)

            ON DUPLICATE KEY UPDATE
                file_url = VALUES(file_url),
                original_filename = VALUES(original_filename),
                text_submission = NULL,
                submitted_at = NOW(),
                grade = NULL,
                feedback = NULL,
                graded_at = NULL
        ");

        $stmt->bind_param("iiss", $task_id, $user_id, $upload_path, $original_name);
        $stmt->execute();
        $stmt->close();

        header("Location: module.php?slug=$slug&success=1");
        exit;

    } else {

        header("Location: module.php?slug=$slug&error=upload_failed");
        exit;

    }
}

header("Location: index.php");
exit;