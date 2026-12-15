<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

$stmt = $pdo->query("SELECT * FROM clubs WHERE status = 'pending'");
$pending_clubs = $stmt->fetchAll();
?>

<div class="container mt-5 mb-5">
    <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">Approve Clubs</h2>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th class="py-3 px-4">Club Name</th>
                        <th class="py-3">Category</th>
                        <th class="py-3">Description</th>
                        <th class="py-3 text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($pending_clubs) == 0): ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">No pending club requests.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach($pending_clubs as $club): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold"><?= htmlspecialchars($club['name']) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($club['category']) ?></td>
                            <td class="py-3 text-muted" style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($club['description']) ?></td>
                            <td class="py-3 text-end px-4">
                                <form action="approve_club_process.php" method="POST" class="d-inline">
                                    <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
                                    <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                                    <button type="submit" name="action" value="reject" class="btn btn-sm btn-outline-danger">Reject</button>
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