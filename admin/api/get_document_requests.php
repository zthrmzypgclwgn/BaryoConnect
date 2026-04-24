<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$sql = "SELECT dr.id, u.full_name as resident_name, dr.document_type, dr.purpose, dr.status, dr.created_at 
        FROM document_requests dr 
        JOIN users u ON dr.user_id = u.id 
        ORDER BY FIELD(dr.status, 'pending', 'processing', 'approved', 'completed', 'rejected'), dr.created_at DESC";
$result = $conn->query($sql);

$requests = [];
while($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode(['success' => true, 'requests' => $requests]);
?>