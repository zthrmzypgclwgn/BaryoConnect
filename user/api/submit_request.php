<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'resident') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$user_id = $_SESSION['user_id'];
$document_type = $_POST['document_type'] ?? '';
$purpose = $_POST['purpose'] ?? '';

// DEBUG
error_log("submit_request: user_id=$user_id, type=$document_type, purpose=$purpose");

$allowed = ['barangay_clearance', 'certificate_indigency', 'certificate_residency', 'barangay_id', 'solo_parent', 'senior_citizen', 'pwd_certification', 'protection_order'];
if(!in_array($document_type, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid document type: ' . $document_type]);
    exit();
}

if(empty($purpose)) {
    echo json_encode(['success' => false, 'message' => 'Purpose is required']);
    exit();
}

$stmt = $conn->prepare("INSERT INTO document_requests (user_id, document_type, purpose, status) VALUES (?, ?, ?, 'pending')");
$stmt->bind_param("iss", $user_id, $document_type, $purpose);

if($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Request submitted successfully!', 'request_id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit request: ' . $conn->error]);
}
?>