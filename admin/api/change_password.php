<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';

// Get current admin
$stmt = $conn->prepare("SELECT password FROM admin WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if(!password_verify($current, $admin['password'])) {
    echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
    exit();
}

$hash = password_hash($new, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hash, $_SESSION['user_id']);

echo json_encode(['success' => $stmt->execute(), 'message' => $stmt->affected_rows > 0 ? 'Password changed' : 'No changes']);
?>