<?php
// db.php - Database Connection
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change if different
define('DB_PASS', '');           // Change if you have password
define('DB_NAME', 'ai_tool_finder');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

$conn->set_charset('utf8mb4');
?>
