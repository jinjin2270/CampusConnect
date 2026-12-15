<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/navbar.php'; 

$user_id = $_SESSION['user_id'];

// Fetch events the student has actually attended (scanned)
$stmt = $pdo->prepare("
    SELECT events.title, events.event_date, clubs.name as club_name, attendance.scanned_at 
    FROM attendance 
    JOIN events ON attendance.event_id = events.id 
    JOIN clubs ON events.club_id = clubs.id
    WHERE attendance.user_id = ?
    ORDER BY attendance.scanned_at DESC
");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll();

// Calculate points (10 points per event)
$total_points = count($history) * 10;

// Determine Badge
$badge = "Beginner";
$badge_color = "#94a3b8"; // Gray
if ($total_points >= 30) { $badge = "Active Member"; $badge_color = "var(--accent-teal)"; }
if ($total_points >= 50) { $badge = "Campus Legend"; $badge_color = "var(--success-green)"; }
?>

<div class="container mt-4 mt-md-5 mb-5">
    <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">My Participation History</h2>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 text-center h-100">
                <h5 class="fw-bold text-muted text-uppercase" style="font-size: 0.8rem;">Total Activity Points</h5>
                <h1 class="display-4 fw-bold mb-0" style="color: var(--action-blue);"><?= $total_points ?></h1>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 text-center h-100 d-flex flex-column justify-content-center">
                <h5 class="fw-bold text-muted text-uppercase mb-3" style="font-size: 0.8rem;">Current Badge</h5>
                <div>
                    <span class="badge rounded-pill p-3 fs-5" style="background-color: <?= $badge_color ?>;">
                        <i class="fa-solid fa-medal me-2"></i> <?= $badge ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th class="py-3 px-4">Event Name</th>
                        <th class="py-3">Host Club</th>
                        <th class="py-3">Date Attended</th>
                        <th class="py-3 text-end px-4">Points Earned</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($history) == 0): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">You haven't attended any events yet.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach($history as $item): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold" style="color: var(--text-main);"><?= htmlspecialchars($item['title']) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($item['club_name']) ?></td>
                            <td class="py-3 text-muted"><?= date('M d, Y', strtotime($item['scanned_at'])) ?></td>
                            <td class="py-3 text-end px-4 fw-bold" style="color: var(--success-green);">+10</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>