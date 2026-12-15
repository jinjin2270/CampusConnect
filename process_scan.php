<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { exit("Unauthorized."); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $qr_data = $_POST['qr_data'];
    
    if (strpos($qr_data, 'EVENT:') === 0 && strpos($qr_data, '|USER:') !== false) {
        $parts = explode('|', $qr_data);
        $event_id = str_replace('EVENT:', '', $parts[0]);
        $user_id = str_replace('USER:', '', $parts[1]);

        // CHECK: Does this event belong to the logged-in officer's club?
        $stmt = $pdo->prepare("
            SELECT events.id 
            FROM events 
            JOIN clubs ON events.club_id = clubs.id 
            WHERE events.id = ? AND clubs.owner_id = ?
        ");
        $stmt->execute([$event_id, $_SESSION['user_id']]);
        if ($stmt->rowCount() == 0) {
            echo "<span class='text-danger'>Unauthorized: This event does not belong to your club.</span>";
            exit();
        }

        // Check if already scanned
        $stmt = $pdo->prepare("SELECT id FROM attendance WHERE event_id = ? AND user_id = ?");
        $stmt->execute([$event_id, $user_id]);
        if ($stmt->rowCount() > 0) {
            echo "<span class='text-warning'>Student has already been scanned for this event.</span>";
            exit();
        }

        // Insert into attendance
        $stmt = $pdo->prepare("INSERT INTO attendance (event_id, user_id) VALUES (?, ?)");
        $stmt->execute([$event_id, $user_id]);
        
        echo "<span class='text-success'><i class='fa-solid fa-check'></i> Attendance recorded successfully!</span>";
    } else {
        echo "<span class='text-danger'>Invalid QR Code.</span>";
    }
}
?>