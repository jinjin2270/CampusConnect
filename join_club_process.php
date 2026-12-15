<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please log in first");
    exit();
}

if ($_SESSION['role'] !== 'student') {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_id = $_POST['club_id'];
    $user_id = $_SESSION['user_id'];

    // 1. Check if they already joined ANY club
    $stmt = $pdo->prepare("SELECT id FROM club_members WHERE user_id = ? AND status = 'approved'");
    $stmt->execute([$user_id]);
    if ($stmt->rowCount() > 0) {
        header("Location: club_details.php?id=$club_id&error=You can only join one club. You have already joined a club.");
        exit();
    }

    // 2. Check if they already requested THIS club
    $stmt = $pdo->prepare("SELECT id FROM club_members WHERE club_id = ? AND user_id = ?");
    $stmt->execute([$club_id, $user_id]);
    if ($stmt->rowCount() > 0) {
        header("Location: club_details.php?id=$club_id&error=You have already requested to join this club.");
        exit();
    }

    // 3. Insert the request
    try {
        $stmt = $pdo->prepare("INSERT INTO club_members (club_id, user_id) VALUES (?, ?)");
        $stmt->execute([$club_id, $user_id]);
        header("Location: club_details.php?id=$club_id&success=Request submitted! Waiting for officer approval.");
        exit();
    } catch (PDOException $e) {
        header("Location: club_details.php?id=$club_id&error=Something went wrong.");
        exit();
    }
}
?>