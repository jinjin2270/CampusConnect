<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { exit("Unauthorized"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['membership_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE club_members SET status = 'approved' WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'reject' || $action === 'kick') {
        // If kicked or rejected, we delete the row so they can join another club if they want
        $stmt = $pdo->prepare("DELETE FROM club_members WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: manage_members.php?success=1");
    exit();
}
?>