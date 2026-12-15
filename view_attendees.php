<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) { header("Location: officer_events.php"); exit(); }
$event_id = $_GET['id'];
$officer_id = $_SESSION['user_id'];

// Verify the event belongs to this officer's club
$stmt = $pdo->prepare("
    SELECT events.title, events.event_date 
    FROM events 
    JOIN clubs ON events.club_id = clubs.id 
    WHERE events.id = ? AND clubs.owner_id = ?
");
$stmt->execute([$event_id, $officer_id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: officer_events.php");
    exit();
}

// Fetch attendees and check if they scanned in
$stmt = $pdo->prepare("
    SELECT users.full_name, users.email, event_registrations.registered_at, attendance.scanned_at 
    FROM event_registrations 
    JOIN users ON event_registrations.user_id = users.id 
    LEFT JOIN attendance ON attendance.event_id = event_registrations.event_id AND attendance.user_id = event_registrations.user_id
    WHERE event_registrations.event_id = ?
    ORDER BY users.full_name ASC
");
$stmt->execute([$event_id]);
$attendees = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <a href="officer_events.php" class="text-decoration-none mb-3 d-inline-block" style="color: var(--text-muted);">&larr; Back to Events</a>
    
    <h2 class="fw-bold mb-1" style="color: var(--primary-navy);">Attendees: <?= htmlspecialchars($event['title']) ?></h2>
    <p class="text-muted mb-4">Event Date: <?= date('l, F j, Y', strtotime($event['event_date'])) ?></p>
    
    <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th class="py-3 px-4">Student Name</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Registered On</th>
                        <th class="py-3 text-end px-4">Attendance Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($attendees) == 0): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">No one has registered for this event yet.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach($attendees as $person): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold" style="color: var(--text-main);"><?= htmlspecialchars($person['full_name']) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($person['email']) ?></td>
                            <td class="py-3 text-muted"><?= date('M d, g:i A', strtotime($person['registered_at'])) ?></td>
                            <td class="py-3 text-end px-4">
                                <?php if($person['scanned_at']): ?>
                                    <span class="badge" style="background-color: var(--success-green); padding: 6px 10px;">
                                        <i class="fa-solid fa-check me-1"></i> Attended
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary" style="padding: 6px 10px;">
                                        Registered (Not Scanned)
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>