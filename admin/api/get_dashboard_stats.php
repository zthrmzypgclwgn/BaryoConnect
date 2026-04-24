<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$response = [
    'totalResidents' => 0,
    'pendingVerifications' => 0,
    'pendingRequests' => 0,
    'completedToday' => 0,
    'pendingUsers' => [],
    'recentRequests' => []
];

// Total residents
$r = $conn->query("SELECT COUNT(*) as c FROM users WHERE role = 'resident'");
if($r && $row = $r->fetch_assoc()) $response['totalResidents'] = (int)$row['c'];

// Pending verifications
$r = $conn->query("SELECT COUNT(*) as c FROM users WHERE is_verified = 0 AND role = 'resident'");
if($r && $row = $r->fetch_assoc()) $response['pendingVerifications'] = (int)$row['c'];

// Pending requests - check if table exists first
$table_check = $conn->query("SHOW TABLES LIKE 'document_requests'");
if($table_check && $table_check->num_rows > 0) {
    // Check which columns exist
    $columns = [];
    $col_result = $conn->query("SHOW COLUMNS FROM document_requests");
    while($col = $col_result->fetch_assoc()) {
        $columns[] = $col['Field'];
    }
    
    // Use 'status' column if it exists
    if(in_array('status', $columns)) {
        $r = $conn->query("SELECT COUNT(*) as c FROM document_requests WHERE status = 'pending'");
        if($r && $row = $r->fetch_assoc()) $response['pendingRequests'] = (int)$row['c'];
    }
    
    // Recent requests
    $date_col = in_array('created_at', $columns) ? 'created_at' : 'id';
    $r = $conn->query("SELECT dr.id, u.full_name as resident_name, dr.document_type, dr.status, dr.$date_col as created_at FROM document_requests dr JOIN users u ON dr.user_id = u.id ORDER BY dr.$date_col DESC LIMIT 5");
    if($r) while($row = $r->fetch_assoc()) $response['recentRequests'][] = $row;
}

// Pending users
$r = $conn->query("SELECT id, full_name, mobile, created_at FROM users WHERE is_verified = 0 AND role = 'resident' ORDER BY created_at DESC LIMIT 5");
if($r) while($row = $r->fetch_assoc()) $response['pendingUsers'][] = $row;

echo json_encode($response);
?>