<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../config/config.php';

if(isset($_POST['register_btn'])) {
    // Get form data
    $full_name = trim($_POST['full_name']);
    $address = trim($_POST['address']);
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = [];
    
    // Check if passwords match
    if($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Check password length
    if(strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    
    // Check mobile number format
    if(!preg_match('/^[0-9]{10}$/', $mobile)) {
        $errors[] = "Mobile number must be 10 digits";
    }
    
    // Check if mobile already exists
    $check_sql = "SELECT id FROM users WHERE mobile = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $mobile);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if($check_result->num_rows > 0) {
        $errors[] = "Mobile number already registered";
    }
    $check_stmt->close();
    
    // Check if email already exists (if provided)
    if(!empty($email)) {
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        } else {
            $check_email_sql = "SELECT id FROM users WHERE email = ?";
            $check_email_stmt = $conn->prepare($check_email_sql);
            $check_email_stmt->bind_param("s", $email);
            $check_email_stmt->execute();
            $check_email_result = $check_email_stmt->get_result();
            
            if($check_email_result->num_rows > 0) {
                $errors[] = "Email already registered";
            }
            $check_email_stmt->close();
        }
    }
    
    // Handle file upload
    $id_photo_path = '';
    if(isset($_FILES['id_photo']) && $_FILES['id_photo']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['id_photo'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if(!in_array($file['type'], $allowed_types)) {
            $errors[] = "Only JPG, JPEG, and PNG files are allowed";
        }
        
        if($file['size'] > $max_size) {
            $errors[] = "File size must be less than 5MB";
        }
        
        if(empty($errors)) {
            // Create upload directory if it doesn't exist
            $upload_dir = '../../uploads/id_photos/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = time() . '_' . uniqid() . '.' . $file_extension;
            $destination = $upload_dir . $filename;
            
            if(move_uploaded_file($file['tmp_name'], $destination)) {
                $id_photo_path = 'uploads/id_photos/' . $filename;
            } else {
                $errors[] = "Failed to upload ID photo";
            }
        }
    } else {
        $errors[] = "ID photo is required";
    }
    
    // If there are errors, redirect back with error messages
    if(!empty($errors)) {
        $error_string = implode('. ', $errors);
        header("Location: ../html/signup.html?error=" . urlencode($error_string));
        exit();
    }
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Format mobile number with +63
    $formatted_mobile = '+63' . $mobile;
    
    // Insert into database
    $sql = "INSERT INTO users (full_name, address, mobile, email, password, id_photo, role, is_verified, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'resident', 0, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $full_name, $address, $formatted_mobile, $email, $hashed_password, $id_photo_path);
    
    if($stmt->execute()) {
        // Registration successful
        header("Location: ../html/login.html?success=" . urlencode("Registration successful! Please wait for admin verification."));
        exit();
    } else {
        header("Location: ../html/signup.html?error=" . urlencode("Registration failed: " . $conn->error));
        exit();
    }
    
    $stmt->close();
} else {
    // Direct access to this file
    header("Location: ../html/signup.html");
    exit();
}

$conn->close();
?>