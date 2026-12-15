<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

// 1. Filter Logic
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';

$query = "SELECT users.*, clubs.name as club_name 
          FROM users 
          LEFT JOIN clubs ON users.id = clubs.owner_id";
$params = [];

if ($role_filter) {
    $query .= " WHERE users.role = ?";
    $params[] = $role_filter;
}

$query .= " ORDER BY users.role ASC, users.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0" style="color: var(--primary-navy);">Manage Users</h2>
        <a href="admin_create_user.php" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i> Create User</a>
    </div>

    <!-- ROLE FILTER BAR -->
    <div class="card border-0 shadow-sm p-3 mb-4" style="border: 1px solid #e2e8f0 !important;">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-9">
                <select name="role" class="form-select" onchange="this.form.submit()">
                    <option value="">All Users (Categorized)</option>
                    <option value="student" <?= $role_filter == 'student' ? 'selected' : '' ?>>Only Students</option>
                    <option value="officer" <?= $role_filter == 'officer' ? 'selected' : '' ?>>Only Club Officers</option>
                    <option value="admin" <?= $role_filter == 'admin' ? 'selected' : '' ?>>Only Admins</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
        <div class="table-responsive">
            <table class="table table-hover mb-0 text-nowrap">
                <thead style="background-color: #f8fafc;">
                    <tr>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Role</th>
                        <th class="py-3">Owned Club</th>
                        <th class="py-3">Joined</th>
                        <th class="py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($users) == 0): ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">No users found matching this filter.</td></tr>
                    <?php endif; ?>

                    <?php foreach($users as $user): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold" style="color: var(--text-main);">
                                <?= htmlspecialchars($user['full_name']) ?>
                                <?php if($user['id'] === $_SESSION['user_id']): ?>
                                    <span class="badge bg-secondary ms-1" style="font-size: 0.6rem;">You</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 text-muted"><?= htmlspecialchars($user['email']) ?></td>
                            
                            <!-- ROLE CATEGORIZATION -->
                            <td class="py-3">
                                <?php if($user['role'] === 'admin'): ?>
                                    <span class="badge" style="background-color: var(--primary-navy); padding: 6px 10px;">Admin</span>
                                <?php elseif($user['role'] === 'officer'): ?>
                                    <span class="badge" style="background-color: var(--accent-teal); padding: 6px 10px;">Officer</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary" style="padding: 6px 10px;">Student</span>
                                <?php endif; ?>
                            </td>

                            <!-- OWNED CLUB -->
                            <td class="py-3 text-muted">
                                <?php if($user['role'] === 'officer'): ?>
                                    <?php if($user['club_name']): ?>
                                        <span class="text-primary fw-bold"><i class="fa-solid fa-users me-1"></i> <?= htmlspecialchars($user['club_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-warning small fst-italic">No club assigned</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>

                            <td class="py-3 text-muted"><?= date('M d, Y', strtotime($user['created_at'])) ?></td>

                            <!-- ACTIONS (No edit for self) -->
                            <td class="py-3 text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <?php if($user['id'] !== $_SESSION['user_id']): ?>
                                        <a href="admin_edit_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i> Edit</a>
                                        
                                        <form action="delete_user.php" method="POST" onsubmit="return confirm('WARNING: Deleting this user will remove all their data. Are you sure?');" class="m-0">
                                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    <?php else: ?>
                                        <a href="edit_profile.php" class="btn btn-sm btn-outline-secondary">Edit Profile</a>
                                    <?php endif; ?>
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