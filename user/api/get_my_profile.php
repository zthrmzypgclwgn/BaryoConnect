<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT id, full_name, address, mobile, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$sql2 = "SELECT * FROM user_details WHERE user_id = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$details = $stmt2->get_result()->fetch_assoc();

$is_complete = false;
if($details) {
    $is_complete = !empty($details['birthdate']) && 
                   !empty($details['birthplace']) && 
                   !empty($details['civil_status']) && 
                   !empty($details['gender']) && 
                   !empty($details['occupation']) && 
                   $details['years_residing'] > 0;
}

echo json_encode([
    'success' => true,
    'user' => $user,
    'details' => $details,
    'is_complete' => $is_complete
]);
?>