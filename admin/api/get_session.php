<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

echo json_encode([
    'logged_in' => isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'admin',
    'user_id' => $_SESSION['user_id'] ?? null,
    'name' => $_SESSION['user_name'] ?? null,
    'role' => $_SESSION['user_role'] ?? null
]);
?>