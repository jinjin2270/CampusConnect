<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

$stmt = $pdo->query("SELECT clubs.*, users.full_name as owner_name FROM clubs LEFT JOIN users ON clubs.owner_id = users.id ORDER BY clubs.name ASC");
$clubs = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0" style="color: var(--primary-navy);">Manage All Clubs</h2>
        <a href="create_club.php" class="btn btn-primary">+ Create New Club</a>
    </div>

    <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th class="py-3 px-4">Club Name</th>
                        <th class="py-3">Category</th>
                        <th class="py-3">Primary Officer</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($clubs as $club): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold" style="color: var(--text-main);"><?= htmlspecialchars($club['name']) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($club['category']) ?></td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($club['owner_name'] ?? 'None Assigned') ?></td>
                            <td class="py-3">
                                <span class="badge" style="background-color: <?= $club['status'] === 'approved' ? 'var(--success-green)' : 'var(--pending-amber)' ?>;">
                                    <?= ucfirst(htmlspecialchars($club['status'])) ?>
                                </span>
                            </td>
                            <td class="py-3 text-end px-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <!-- EDIT BUTTON -->
                                    <a href="admin_edit_club.php?id=<?= $club['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                                    
                                    <!-- DELETE BUTTON -->
                                    <form action="delete_club.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this club?');" class="m-0">
                                        <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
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