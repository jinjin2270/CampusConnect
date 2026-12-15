<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { exit("Unauthorized"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['user_id'];
    $name = trim($_POST['full_name']);
    $role = $_POST['role'];

    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, role = ? WHERE id = ?");
    $stmt->execute([$name, $role, $id]);
    
    header("Location: manage_users.php");
    exit();
}
?>