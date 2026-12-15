<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize Inputs
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // 2. Force Role to 'student' for security
    $role = 'student'; 

    // 3. Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        header("Location: register.php?error=All fields are required");
        exit();
    }

    if (strlen($password) < 8) {
        header("Location: register.php?error=Password must be at least 8 characters");
        exit();
    }

    // 4. Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        header("Location: register.php?error=Email is already registered");
        exit();
    }

    // 5. Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 6. Insert into Database
    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $hashed_password, $role]);
        
        header("Location: login.php?success=Account created successfully. Please log in.");
        exit();
    } catch (PDOException $e) {
        header("Location: register.php?error=Database error. Please try again.");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>