<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/navbar.php'; 

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT events.*, clubs.name as club_name 
    FROM event_registrations 
    JOIN events ON event_registrations.event_id = events.id 
    JOIN clubs ON events.club_id = clubs.id
    WHERE event_registrations.user_id = ?
    ORDER BY events.event_date ASC
");
$stmt->execute([$user_id]);
$my_events = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">My Registered Events</h2>
    
    <div class="row g-4">
        <?php if(count($my_events) == 0): ?>
            <div class="col-12"><div class="alert alert-info">You haven't registered for any events yet. <a href="events.php">Browse Events</a></div></div>
        <?php endif; ?>

        <?php foreach($my_events as $event): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm p-4 h-100" style="border: 1px solid #e2e8f0 !important;">
                    <h5 class="fw-bold" style="color: var(--primary-navy);"><?= htmlspecialchars($event['title']) ?></h5>
                    <p class="text-muted small mb-3"><?= htmlspecialchars($event['club_name']) ?></p>
                    
                    <div class="mb-3 text-muted" style="font-size: 0.85rem;">
                        <div><i class="fa-regular fa-calendar me-2"></i><?= date('M d, Y', strtotime($event['event_date'])) ?></div>
                        <div><i class="fa-solid fa-location-dot me-2"></i><?= htmlspecialchars($event['location']) ?></div>
                    </div>
                    
                    <div class="mt-auto">
                        <a href="event_details.php?id=<?= $event['id'] ?>" class="btn btn-outline-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>