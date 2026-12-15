<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

$officer_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT events.*, clubs.name as club_name 
    FROM events 
    JOIN clubs ON events.club_id = clubs.id 
    WHERE clubs.owner_id = ?
    ORDER BY events.event_date DESC
");
$stmt->execute([$officer_id]);
$events = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">My Events</h2>
    
    <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th class="py-3 px-4">Event Title</th>
                        <th class="py-3">Date</th>
                        <th class="py-3">Location</th>
                        <th class="py-3">Capacity</th>
                        <th class="py-3 text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($events) == 0): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">You haven't created any events yet.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach($events as $event): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold" style="color: var(--text-main);"><?= htmlspecialchars($event['title']) ?></td>
                            <td class="py-3 text-muted"><?= date('M d, Y', strtotime($event['event_date'])) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($event['location']) ?></td>
                            <td class="py-3 text-muted"><?= $event['capacity'] ?> spots</td>
                            <td class="py-3 text-end px-4">
                                <a href="view_attendees.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-primary">View Attendees</a>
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