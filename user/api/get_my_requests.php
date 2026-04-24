<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'resident') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT id, document_type, purpose, status, admin_remarks, created_at, processed_at 
        FROM document_requests WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
while($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

$total = count($requests);
$pending = count(array_filter($requests, fn($r) => $r['status'] === 'pending'));
$processing = count(array_filter($requests, fn($r) => $r['status'] === 'processing'));
$approved = count(array_filter($requests, fn($r) => $r['status'] === 'approved'));
$completed = count(array_filter($requests, fn($r) => $r['status'] === 'completed'));

echo json_encode([
    'success' => true,
    'requests' => $requests,
    'stats' => [
        'total' => $total,
        'pending' => $pending,
        'processing' => $processing,
        'approved' => $approved,
        'completed' => $completed
    ]
]);
?>