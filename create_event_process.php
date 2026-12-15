<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { header("Location: dashboard.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_id = $_POST['club_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);
    $capacity = $_POST['capacity'];

    $image_path = 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=600&q=80';

    // Handle File Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO events (club_id, title, description, event_date, location, capacity, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$club_id, $title, $description, $event_date, $location, $capacity, $image_path]);
        
        header("Location: create_event.php?success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: create_event.php?error=Database error. Please try again.");
        exit();
    }
}
?>