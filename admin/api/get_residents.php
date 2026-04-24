<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$sql = "SELECT id, full_name, address, mobile, email, is_verified, created_at FROM users WHERE role = 'resident' ORDER BY created_at DESC";
$result = $conn->query($sql);

$residents = [];
while($row = $result->fetch_assoc()) {
    $residents[] = $row;
}

echo json_encode(['success' => true, 'residents' => $residents]);
?>