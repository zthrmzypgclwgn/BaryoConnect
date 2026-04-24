<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_POST['identifier']) && isset($_POST['password'])) {
    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];
    
    // Check users table
    $sql = "SELECT * FROM users WHERE (mobile = ? OR email = ?) AND role = 'resident' LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if(password_verify($password, $user['password'])) {
            if($user['is_verified'] == 1) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = 'resident';
                
                // Update last login
                $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                $update_stmt->close();
                
                header("Location: ../html/dashboard.php");
                exit();
            } else {
                header("Location: ../html/login.html?error=" . urlencode("Account pending verification"));
                exit();
            }
        } else {
            header("Location: ../html/login.html?error=" . urlencode("Invalid password"));
            exit();
        }
    } else {
        // Check admin table
        $admin_sql = "SELECT * FROM admin WHERE username = ? OR email = ? LIMIT 1";
        $admin_stmt = $conn->prepare($admin_sql);
        $admin_stmt->bind_param("ss", $identifier, $identifier);
        $admin_stmt->execute();
        $admin_result = $admin_stmt->get_result();
        
        if($admin_result->num_rows === 1) {
            $admin = $admin_result->fetch_assoc();
            if(password_verify($password, $admin['password'])) {
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['user_name'] = $admin['full_name'];
                $_SESSION['user_role'] = 'admin';
                
                header("Location: ../../admin/html/admin_dashboard.html");
                exit();
            }
        }
        
        header("Location: ../html/login.html?error=" . urlencode("Account not found"));
        exit();
    }
} else {
    header("Location: ../html/login.html");
    exit();
}
?>