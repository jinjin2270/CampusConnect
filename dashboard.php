<?php 
include 'includes/header.php'; 
require 'db.php';

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/navbar.php'; 

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// --- FETCH ADMIN ANALYTICS DATA ---
$club_stats = [];
$total_students = 0;
$total_officers = 0;

if ($role === 'admin') {
    $total_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
    $total_officers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'officer'")->fetchColumn();

    $stmt = $pdo->query("
        SELECT clubs.name, users.full_name as owner_name,
        (SELECT COUNT(*) FROM club_members WHERE club_id = clubs.id AND status = 'approved') as member_count
        FROM clubs
        LEFT JOIN users ON clubs.owner_id = users.id
        WHERE clubs.status = 'approved'
        ORDER BY member_count DESC
    ");
    $club_stats = $stmt->fetchAll();
}

// --- FETCH OFFICER'S CLUB DATA ---
$officer_club = null;
$officer_member_count = 0;
if ($role === 'officer') {
    $stmt = $pdo->prepare("SELECT * FROM clubs WHERE owner_id = ?");
    $stmt->execute([$user_id]);
    $officer_club = $stmt->fetch();

    if ($officer_club) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM club_members WHERE club_id = ? AND status = 'approved'");
        $stmt->execute([$officer_club['id']]);
        $officer_member_count = $stmt->fetchColumn();
    }
}
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="row">
        <!-- Welcome Banner -->
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow-sm p-4" style="border: 1px solid #e2e8f0 !important;">
                <h2 class="fw-bold mb-1" style="color: var(--primary-navy);">Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>
                <p class="mb-0" style="color: var(--text-muted);">You are logged in as a <strong><?= htmlspecialchars($role) ?></strong>.</p>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- STUDENT DASHBOARD                          -->
        <!-- ========================================== -->
        <?php if ($role === 'student'): ?>
            <?php 
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM club_members WHERE user_id = ? AND status = 'approved'");
            $stmt->execute([$user_id]);
            $joined_clubs = $stmt->fetch()['total'];

            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM event_registrations WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $registered_events = $stmt->fetch()['total'];
            ?>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">My Club</h5>
                    <p class="text-muted small">
                        <?php if($joined_clubs > 0): ?>
                            You are an active member of your club.
                        <?php else: ?>
                            You haven't joined a club yet.
                        <?php endif; ?>
                    </p>
                    <a href="my_clubs.php" class="btn btn-outline-primary w-100 mt-auto">Go to My Club</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">My Events</h5>
                    <p class="text-muted small">You have registered for <strong><?= $registered_events ?></strong> events.</p>
                    <a href="my_events.php" class="btn btn-outline-primary w-100 mt-auto">View My Events</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">Participation History</h5>
                    <p class="text-muted small">View your points and badges.</p>
                    <a href="my_history.php" class="btn btn-outline-primary w-100 mt-auto">View History</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- ========================================== -->
        <!-- CLUB OFFICER DASHBOARD                     -->
        <!-- ========================================== -->
        <?php if ($role === 'officer'): ?>
            
            <!-- NEW: Officer Club Banner -->
            <div class="col-md-12 mb-4">
                <?php if($officer_club): ?>
                    <div class="card border-0 shadow-sm text-white" style="background-color: var(--action-blue);">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-column flex-md-row">
                            <div>
                                <h4 class="fw-bold mb-1"><i class="fa-solid fa-shield-halved me-2"></i> Managing: <?= htmlspecialchars($officer_club['name']) ?></h4>
                                <p class="mb-0 opacity-75">Category: <?= htmlspecialchars($officer_club['category']) ?> | Approved Members: <?= $officer_member_count ?></p>
                            </div>
                            <a href="club_details.php?id=<?= $officer_club['id'] ?>" class="btn btn-light mt-3 mt-md-0 fw-bold text-primary">View Public Page</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> <strong>No Club Assigned:</strong> You are currently an officer, but the Admin has not assigned a club to you yet. Please contact the Admin.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Officer Tools -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">Manage Members</h5>
                    <p class="text-muted small">Approve requests and remove students from your club.</p>
                    <a href="manage_members.php" class="btn w-100 mt-auto" style="background-color: var(--pending-amber); color: white;">Manage Members</a>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">Create Event</h5>
                    <p class="text-muted small">Publish a new event for students to register.</p>
                    <a href="create_event.php" class="btn btn-primary w-100 mt-auto">Create Event</a>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">My Events</h5>
                    <p class="text-muted small">View your events and check attendee lists.</p>
                    <a href="officer_events.php" class="btn btn-outline-primary w-100 mt-auto">View My Events</a>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">Scan QR Code</h5>
                    <p class="text-muted small">Scan student QR codes to mark attendance.</p>
                    <a href="scan_qr.php" class="btn btn-primary w-100 mt-auto">Open Scanner</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- ========================================== -->
        <!-- ADMIN DASHBOARD                            -->
        <!-- ========================================== -->
        <?php if ($role === 'admin'): ?>
            
            <!-- QUICK STATS -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100 bg-white" style="border: 1px solid #e2e8f0 !important;">
                    <h3 class="fw-bold mb-0" style="color: var(--action-blue);"><?= $total_students ?></h3>
                    <p class="text-muted small mb-0 fw-bold">Total Students</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100 bg-white" style="border: 1px solid #e2e8f0 !important;">
                    <h3 class="fw-bold mb-0" style="color: var(--accent-teal);"><?= $total_officers ?></h3>
                    <p class="text-muted small mb-0 fw-bold">Total Club Officers</p>
                </div>
            </div>

            <!-- CLUB ANALYTICS GRAPH -->
            <div class="col-md-12 mb-5">
                <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
                    <div class="card-header bg-white p-4 border-bottom">
                        <h5 class="fw-bold mb-0" style="color: var(--primary-navy);"><i class="fa-solid fa-chart-bar me-2" style="color: var(--action-blue);"></i> Club Memberships Breakdown</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if(count($club_stats) == 0): ?>
                            <p class="text-muted">No clubs have been created yet.</p>
                        <?php endif; ?>

                        <?php foreach($club_stats as $stat): ?>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-end mb-1">
                                    <div>
                                        <span class="fw-bold" style="color: var(--text-main);"><?= htmlspecialchars($stat['name']) ?></span>
                                        <br>
                                        <span class="text-muted" style="font-size: 0.75rem;">
                                            Officer: <?= htmlspecialchars($stat['owner_name'] ?? 'None Assigned') ?>
                                        </span>
                                    </div>
                                    <span class="badge bg-secondary rounded-pill"><?= $stat['member_count'] ?> students</span>
                                </div>
                                <?php 
                                    $percentage = ($stat['member_count'] / 50) * 100; 
                                    if($percentage > 100) $percentage = 100;
                                    if($percentage < 5 && $stat['member_count'] > 0) $percentage = 5;
                                ?>
                                <div class="progress" style="height: 10px; background-color: #f1f5f9;">
                                    <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%; background-color: var(--accent-teal);" aria-valuenow="<?= $stat['member_count'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ADMIN ACTION BUTTONS -->
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">Manage Users</h5>
                    <p class="text-muted small">View, create, edit, and delete users.</p>
                    <a href="manage_users.php" class="btn btn-outline-dark w-100 mt-auto">Manage Users</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">Manage Clubs</h5>
                    <p class="text-muted small">Approve, edit, or assign officers to clubs.</p>
                    <a href="admin_manage_clubs.php" class="btn btn-outline-dark w-100 mt-auto">Manage Clubs</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <h5 class="fw-bold">Reports & Exports</h5>
                    <p class="text-muted small">Export user data and view platform stats.</p>
                    <a href="admin_reports.php" class="btn btn-outline-dark w-100 mt-auto">View Reports</a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>