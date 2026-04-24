<?php
require_once 'session_handler.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../../config/config.php';

$user_id = $_SESSION['user_id'];
$birthdate = $_POST['birthdate'] ?? null;
$birthplace = $_POST['birthplace'] ?? '';
$civil_status = $_POST['civil_status'] ?? 'single';
$gender = $_POST['gender'] ?? 'other';
$occupation = $_POST['occupation'] ?? '';
$tin = $_POST['tin'] ?? '';
$years_residing = intval($_POST['years_residing'] ?? 0);

$check = $conn->prepare("SELECT id FROM user_details WHERE user_id = ?");
$check->bind_param("i", $user_id);
$check->execute();
$exists = $check->get_result()->num_rows > 0;

if($exists) {
    $sql = "UPDATE user_details SET birthdate=?, birthplace=?, civil_status=?, gender=?, occupation=?, tin=?, years_residing=? WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssii", $birthdate, $birthplace, $civil_status, $gender, $occupation, $tin, $years_residing, $user_id);
} else {
    $sql = "INSERT INTO user_details (user_id, birthdate, birthplace, civil_status, gender, occupation, tin, years_residing) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssssi", $user_id, $birthdate, $birthplace, $civil_status, $gender, $occupation, $tin, $years_residing);
}

if($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Profile saved!']);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>