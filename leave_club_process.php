<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id'])) { exit("Unauthorized"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $membership_id = $_POST['membership_id'];
    $stmt = $pdo->prepare("DELETE FROM club_members WHERE id = ? AND user_id = ?");
    $stmt->execute([$membership_id, $_SESSION['user_id']]);
    header("Location: my_clubs.php");
    exit();
}
?>