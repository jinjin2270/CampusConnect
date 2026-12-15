<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_id = $_POST['club_id'];
    $action = $_POST['action'];
    
    $new_status = ($action === 'approve') ? 'approved' : 'rejected';

    $stmt = $pdo->prepare("UPDATE clubs SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $club_id]);

    header("Location: approve_clubs.php");
    exit();
}
?>