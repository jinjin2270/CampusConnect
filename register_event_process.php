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
    $event_id = $_POST['event_id'];
    $user_id = $_SESSION['user_id'];

    // 1. Check if student is an approved member of the club hosting this event
    $stmt = $pdo->prepare("
        SELECT clubs.name 
        FROM events 
        JOIN clubs ON events.club_id = clubs.id
        JOIN club_members ON club_members.club_id = clubs.id
        WHERE events.id = ? AND club_members.user_id = ? AND club_members.status = 'approved'
    ");
    $stmt->execute([$event_id, $user_id]);
    $membership = $stmt->fetch();

    if (!$membership) {
        header("Location: event_details.php?id=$event_id&error=You must be an approved member of this club to register for its events.");
        exit();
    }

    // 2. Check if already registered
    $stmt = $pdo->prepare("SELECT id FROM event_registrations WHERE event_id = ? AND user_id = ?");
    $stmt->execute([$event_id, $user_id]);
    if ($stmt->rowCount() > 0) {
        header("Location: event_details.php?id=$event_id&error=You are already registered.");
        exit();
    }

    // 3. Check capacity
    $stmt = $pdo->prepare("SELECT capacity, (SELECT COUNT(*) FROM event_registrations WHERE event_id = events.id) as registered FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();
    
    if ($event['registered'] >= $event['capacity']) {
        header("Location: event_details.php?id=$event_id&error=Sorry, this event is full.");
        exit();
    }

    // 4. Register the user
    try {
        $stmt = $pdo->prepare("INSERT INTO event_registrations (event_id, user_id) VALUES (?, ?)");
        $stmt->execute([$event_id, $user_id]);
        
        header("Location: event_details.php?id=$event_id&success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: event_details.php?id=$event_id&error=Something went wrong.");
        exit();
    }
}
?>