<?php
session_start();
header('Content-Type: application/json');

if(isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
    echo json_encode([
        'logged_in' => true,
        'user_id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role']
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
?>