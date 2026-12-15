<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { exit("Unauthorized"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $club_id = $_POST['club_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $owner_id = !empty($_POST['owner_id']) ? $_POST['owner_id'] : null;

    try {
        if ($owner_id) {
            // 1. Check if this user already owns a DIFFERENT club
            $check_stmt = $pdo->prepare("SELECT id FROM clubs WHERE owner_id = ? AND id != ?");
            $check_stmt->execute([$owner_id, $club_id]);
            if ($check_stmt->rowCount() > 0) {
                header("Location: admin_edit_club.php?id=$club_id&error=This user is already an officer of another club!");
                exit();
            }

            // 2. Check if this user is already an approved/pending member of ANOTHER club
            $member_check = $pdo->prepare("
                SELECT id FROM club_members 
                WHERE user_id = ? AND club_id != ? AND status IN ('approved', 'pending')
            ");
            $member_check->execute([$owner_id, $club_id]);
            if ($member_check->rowCount() > 0) {
                header("Location: admin_edit_club.php?id=$club_id&error=This student is already a member of another club!");
                exit();
            }

            // 3. Upgrade the user's role to 'officer' and add them as approved member of this club
            $stmt = $pdo->prepare("UPDATE users SET role = 'officer' WHERE id = ?");
            $stmt->execute([$owner_id]);

            // Optional: insert as club_members if you want officer to also appear as member
            // (If your design does not need this, remove the INSERT below)
            $stmt = $pdo->prepare("SELECT id FROM club_members WHERE user_id = ? AND club_id = ?");
            $stmt->execute([$owner_id, $club_id]);
            if ($stmt->rowCount() == 0) {
                $stmt = $pdo->prepare("INSERT INTO club_members (club_id, user_id, status) VALUES (?, ?, 'approved')");
                $stmt->execute([$club_id, $owner_id]);
            }
        }

        
        $stmt = $pdo->prepare("UPDATE clubs SET name = ?, description = ?, status = ?, owner_id = ? WHERE id = ?");
        $stmt->execute([$name, $description, $status, $owner_id, $club_id]);

        header("Location: admin_manage_clubs.php?success=1");
        exit();
    } catch (PDOException $e) {
        die("Error updating club: " . $e->getMessage());
    }
}
?>