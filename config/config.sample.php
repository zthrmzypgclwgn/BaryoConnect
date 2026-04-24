<?php
// config.sample.php - RENAME to config.php and fill in your details
session_set_cookie_params(0, '/BaryoConnect/');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'baryoconnect_db';

$conn = new mysqli($host, $user, $password, $database);
if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>