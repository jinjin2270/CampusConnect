<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

// Get System Stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_clubs = $pdo->query("SELECT COUNT(*) FROM clubs WHERE status = 'approved'")->fetchColumn();
$total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$total_registrations = $pdo->query("SELECT COUNT(*) FROM event_registrations")->fetchColumn();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0" style="color: var(--primary-navy);">System Reports</h2>
        <a href="export_users.php" class="btn btn-success"><i class="fa-solid fa-file-excel me-2"></i> Export Users CSV</a>
    </div>
    
    <div class="row g-4">
        <!-- Stat Cards -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-4 text-center">
                <h3 class="fw-bold mb-0" style="color: var(--primary-navy);"><?= $total_users ?></h3>
                <p class="text-muted small mb-0">Total Users</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-4 text-center">
                <h3 class="fw-bold mb-0" style="color: var(--accent-teal);"><?= $total_clubs ?></h3>
                <p class="text-muted small mb-0">Approved Clubs</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-4 text-center">
                <h3 class="fw-bold mb-0" style="color: var(--action-blue);"><?= $total_events ?></h3>
                <p class="text-muted small mb-0">Total Events</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-4 text-center">
                <h3 class="fw-bold mb-0" style="color: var(--pending-amber);"><?= $total_registrations ?></h3>
                <p class="text-muted small mb-0">Event Sign-ups</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>