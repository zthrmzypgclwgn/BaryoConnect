<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$user_id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

if($action === 'approve') {
    $stmt = $conn->prepare("UPDATE users SET is_verified = 1 WHERE id = ? AND role = 'resident'");
    $stmt->bind_param("i", $user_id);
    echo json_encode(['success' => $stmt->execute()]);
} elseif($action === 'reject') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'resident'");
    $stmt->bind_param("i", $user_id);
    echo json_encode(['success' => $stmt->execute()]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>