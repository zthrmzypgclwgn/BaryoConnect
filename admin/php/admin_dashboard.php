<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../../user/html/login.html");
    exit();
}

require_once '../../config/config.php';

// Get pending accounts count
$pending_sql = "SELECT COUNT(*) as count FROM users WHERE is_verified = 0";
$pending_result = $conn->query($pending_sql);
$pending_count = $pending_result->fetch_assoc()['count'];

// Get total residents count
$total_sql = "SELECT COUNT(*) as count FROM users WHERE role = 'resident'";
$total_result = $conn->query($total_sql);
$total_count = $total_result->fetch_assoc()['count'];

// Get pending accounts list
$pending_list_sql = "SELECT id, full_name, mobile, email, created_at FROM users WHERE is_verified = 0 ORDER BY created_at DESC LIMIT 5";
$pending_list = $conn->query($pending_list_sql);
?>