<?php
// config.php - Database connection settings
$db_host = "127.0.0.1";  
$db_name = "athena_student_portal";
$db_user = "root";
$db_pass = "";  

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to support emojis and special characters
$conn->set_charset("utf8mb4");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>