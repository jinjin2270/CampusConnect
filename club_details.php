<?php 
include 'includes/header.php'; 
require 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: clubs.php");
    exit();
}

$club_id = $_GET['id'];
$user_id = $_SESSION['user_id'] ?? null;
$role = $_SESSION['role'] ?? null;

// Fetch the specific club
$stmt = $pdo->prepare("SELECT * FROM clubs WHERE id = ? AND status = 'approved'");
$stmt->execute([$club_id]);
$club = $stmt->fetch();

if (!$club) {
    header("Location: clubs.php");
    exit();
}

// Check if the user already requested to join
$membership_status = null;
if ($user_id) {
    $stmt = $pdo->prepare("SELECT status FROM club_members WHERE club_id = ? AND user_id = ?");
    $stmt->execute([$club_id, $user_id]);
    $membership = $stmt->fetch();
    if ($membership) {
        $membership_status = $membership['status'];
    }
}

include 'includes/navbar.php'; 
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <a href="clubs.php" class="text-decoration-none mb-4 d-inline-block" style="color: var(--text-muted);">
                &larr; Back to all clubs
            </a>

            <!-- Success/Error Messages -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px; overflow: hidden;">
                
                <div class="p-5 text-white" style="background-color: var(--primary-navy);">
                    <span class="badge mb-3" style="background-color: var(--accent-teal);"><?= htmlspecialchars($club['category']) ?></span>
                    <h1 class="fw-bold mb-0"><?= htmlspecialchars($club['name']) ?></h1>
                </div>

                <div class="card-body p-5">
                    <h5 class="fw-bold mb-3" style="color: var(--text-main);">About Us</h5>
                    <p style="color: var(--text-muted); line-height: 1.7;">
                        <?= nl2br(htmlspecialchars($club['description'])) ?>
                    </p>

                    <hr class="my-4" style="border-color: #e2e8f0;">

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1" style="color: var(--text-main);">Interested in joining?</h6>
                            <p class="mb-0" style="font-size: 0.9rem; color: var(--text-muted);">Submit a request to the club officers.</p>
                        </div>
                        
                        <!-- Logic for the Join Button -->
                        <?php if (!$user_id): ?>
                            <a href="login.php" class="btn btn-lg px-4" style="background-color: var(--action-blue); color: white;">Log in to Join</a>
                        
                        <?php elseif ($role === 'admin' || $role === 'officer'): ?>
                            <!-- ADMIN/OFFICER VIEW -->
                            <button class="btn btn-lg px-4 btn-secondary" disabled>Only Students Can Join</button>

                        <?php elseif ($membership_status === 'pending'): ?>
                            <button class="btn btn-lg px-4" style="background-color: var(--pending-amber); color: white;" disabled>Pending Approval</button>
                        
                        <?php elseif ($membership_status === 'approved'): ?>
                            <button class="btn btn-lg px-4" style="background-color: var(--success-green); color: white;" disabled>Already a Member</button>
                        
                        <?php else: ?>
                            <!-- The actual form to join (Only for students) -->
                            <form action="join_club_process.php" method="POST" class="m-0">
                                <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
                                <button type="submit" class="btn btn-lg px-4" style="background-color: var(--action-blue); color: white; font-weight: 500;">Request to Join</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>