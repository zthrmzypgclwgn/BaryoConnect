<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

// Delete all document requests
$conn->query("DELETE FROM document_requests");
// Delete all residents (keep admin)
$conn->query("DELETE FROM users WHERE role = 'resident'");

echo json_encode(['success' => true, 'message' => 'System reset complete']);
?>