<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/navbar.php'; 

$user_id = $_SESSION['user_id'];

// 1. Fetch the club details INCLUDING the image_url
$stmt = $pdo->prepare("
    SELECT clubs.id, clubs.name, clubs.category, clubs.description, clubs.image_url, club_members.status 
    FROM club_members 
    JOIN clubs ON club_members.club_id = clubs.id 
    WHERE club_members.user_id = ?
");
$stmt->execute([$user_id]);
$my_club = $stmt->fetch();

// If they are approved, fetch the events for this club
$club_events = [];
if ($my_club && $my_club['status'] === 'approved') {
    $evt_stmt = $pdo->prepare("SELECT * FROM events WHERE club_id = ? AND event_date >= NOW() ORDER BY event_date ASC");
    $evt_stmt->execute([$my_club['id']]);
    $club_events = $evt_stmt->fetchAll();
}
?>

<div class="container mt-4 mt-md-5 mb-5">
    <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">My Club</h2>
    
    <?php if(!$my_club): ?>
        <!-- EMPTY STATE -->
        <div class="text-center py-5">
            <i class="fa-solid fa-users-slash mb-3" style="font-size: 4rem; color: #cbd5e1;"></i>
            <h4 class="fw-bold" style="color: var(--text-main);">No Clubs Joined Yet</h4>
            <p class="text-muted mb-4">You haven't joined any clubs. Discover your community now!</p>
            <a href="clubs.php" class="btn btn-primary px-4 py-2">Browse Clubs</a>
        </div>

    <?php else: ?>
        <!-- CLUB DETAILS CARD WITH IMAGE -->
        <div class="card border-0 shadow-sm mb-5" style="border: 1px solid #e2e8f0 !important; border-radius: 12px; overflow: hidden;">
            
            <!-- NEW: Club Cover Image Banner -->
            <img src="<?= htmlspecialchars($my_club['image_url'] ?? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80') ?>" 
                 class="card-img-top" 
                 style="height: 250px; object-fit: cover;">

            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="fw-bold mb-1" style="color: var(--primary-navy);"><?= htmlspecialchars($my_club['name']) ?></h3>
                        <span class="badge" style="background-color: rgba(13, 148, 136, 0.1); color: var(--accent-teal);"><?= htmlspecialchars($my_club['category']) ?></span>
                    </div>
                    <span class="badge" style="background-color: <?= $my_club['status'] === 'approved' ? 'var(--success-green)' : 'var(--pending-amber)' ?>; padding: 8px 12px;">
                        Status: <?= ucfirst(htmlspecialchars($my_club['status'])) ?>
                    </span>
                </div>
                <p class="text-muted mb-0" style="font-size: 1.05rem;"><?= nl2br(htmlspecialchars($my_club['description'])) ?></p>
                
                <?php if($my_club['status'] === 'pending'): ?>
                    <div class="alert alert-warning mt-4 mb-0"><i class="fa-solid fa-clock me-2"></i> Your request to join is pending officer approval. You will see events once approved.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- CLUB EVENTS SECTION -->
        <?php if ($my_club['status'] === 'approved'): ?>
            <h4 class="fw-bold mb-4" style="color: var(--text-main);"><i class="fa-regular fa-calendar-alt me-2" style="color: var(--action-blue);"></i> Upcoming Club Events</h4>
            
            <div class="row g-4">
                <?php if(count($club_events) == 0): ?>
                    <div class="col-12"><div class="alert alert-info">Your club hasn't posted any upcoming events yet.</div></div>
                <?php endif; ?>

                <?php foreach($club_events as $event): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm d-flex flex-column" style="border: 1px solid #e2e8f0 !important; border-radius: 12px; overflow: hidden;">
                            <img src="<?= htmlspecialchars($event['image_url']) ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold mb-2" style="color: var(--primary-navy);"><?= htmlspecialchars($event['title']) ?></h5>
                                <div class="mb-3 text-muted" style="font-size: 0.85rem;">
                                    <div class="mb-1"><i class="fa-regular fa-clock me-2"></i><?= date('M d, Y \a\t g:i A', strtotime($event['event_date'])) ?></div>
                                    <div><i class="fa-solid fa-location-dot me-2"></i><?= htmlspecialchars($event['location']) ?></div>
                                </div>
                                <a href="event_details.php?id=<?= $event['id'] ?>" class="btn w-100 mt-auto" style="background-color: var(--action-blue); color: white;">View & Register</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>