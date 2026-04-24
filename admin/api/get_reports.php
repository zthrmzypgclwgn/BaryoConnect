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

$type = $_GET['type'] ?? 'daily';
$start = $_GET['start'] ?? date('Y-m-d');
$end = $_GET['end'] ?? date('Y-m-d');

$sql = "SELECT dr.id, u.full_name as resident_name, dr.document_type, dr.purpose, dr.status, 
               dr.created_at, dr.processed_at
        FROM document_requests dr 
        JOIN users u ON dr.user_id = u.id 
        WHERE DATE(dr.created_at) BETWEEN ? AND ?
        ORDER BY dr.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start, $end);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(['success' => true, 'data' => $data, 'period' => ['type' => $type, 'start' => $start, 'end' => $end]]);
?>