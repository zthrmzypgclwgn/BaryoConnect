<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$full_name = $_POST['full_name'] ?? '';
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';

$stmt = $conn->prepare("UPDATE admin SET full_name = ?, username = ?, email = ? WHERE id = ?");
$stmt->bind_param("sssi", $full_name, $username, $email, $_SESSION['user_id']);

if($stmt->execute()) {
    $_SESSION['user_name'] = $full_name;
    echo json_encode(['success' => true, 'message' => 'Profile updated']);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>