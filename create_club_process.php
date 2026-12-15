<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $cat = $_POST['category'];
    $owner_id = $_SESSION['user_id']; 
    
    // Default Image
    $image_path = 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80';

    // Handle File Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        // Create uploads folder if it doesn't exist
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO clubs (name, description, category, status, owner_id, image_url) VALUES (?, ?, ?, 'approved', ?, ?)");
        $stmt->execute([$name, $desc, $cat, $owner_id, $image_path]);
        
        header("Location: admin_manage_clubs.php?success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: create_club.php?error=Database error: " . $e->getMessage());
        exit();
    }
}
?>