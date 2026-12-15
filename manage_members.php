<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

$officer_id = $_SESSION['user_id'];

// Get the club this officer owns
$club_stmt = $pdo->prepare("SELECT id, name FROM clubs WHERE owner_id = ?");
$club_stmt->execute([$officer_id]);
$club = $club_stmt->fetch();

if (!$club) {
    die("<div class='container mt-5'><div class='alert alert-danger'>You do not own any club yet. Please ask the Admin to assign you a club.</div></div>");
}

// Fetch all members for this club
$stmt = $pdo->prepare("
    SELECT club_members.id as membership_id, users.full_name, users.email, club_members.status, club_members.joined_at
    FROM club_members 
    JOIN users ON club_members.user_id = users.id 
    WHERE club_members.club_id = ? AND club_members.is_officer = 0
    ORDER BY club_members.status ASC, club_members.joined_at DESC
");
$stmt->execute([$club['id']]);
$members = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <h2 class="fw-bold mb-1" style="color: var(--primary-navy);">Manage Members</h2>
    <p class="text-muted mb-4">Club: <strong><?= htmlspecialchars($club['name']) ?></strong></p>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Action completed successfully.</div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover mb-0 text-nowrap">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th class="py-3 px-4">Student Name</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($members) == 0): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">No members in your club yet.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach($members as $member): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold" style="color: var(--text-main);"><?= htmlspecialchars($member['full_name']) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($member['email']) ?></td>
                            <td class="py-3">
                                <span class="badge" style="background-color: <?= $member['status'] === 'approved' ? 'var(--success-green)' : 'var(--pending-amber)' ?>;">
                                    <?= ucfirst(htmlspecialchars($member['status'])) ?>
                                </span>
                            </td>
                            <td class="py-3 text-end px-4">
                                <form action="process_member.php" method="POST" class="d-inline">
                                    <input type="hidden" name="membership_id" value="<?= $member['membership_id'] ?>">
                                    
                                    <?php if($member['status'] === 'pending'): ?>
                                        <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                                        <button type="submit" name="action" value="reject" class="btn btn-sm btn-outline-danger">Reject</button>
                                    <?php else: ?>
                                        <button type="submit" name="action" value="kick" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to remove this student from the club?');">Remove</button>
                                    <?php endif; ?>
                                </form>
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