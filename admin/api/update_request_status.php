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

$request_id = $_POST['id'] ?? 0;
$status = $_POST['status'] ?? '';
$admin_id = $_SESSION['user_id'];

$allowed = ['pending', 'processing', 'approved', 'completed', 'rejected'];
if(!in_array($status, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit();
}

$stmt = $conn->prepare("UPDATE document_requests SET status = ?, processed_by = ?, processed_at = NOW() WHERE id = ?");
$stmt->bind_param("sii", $status, $admin_id, $request_id);
echo json_encode(['success' => $stmt->execute(), 'message' => $stmt->affected_rows > 0 ? 'Status updated' : 'No changes made']);
?>