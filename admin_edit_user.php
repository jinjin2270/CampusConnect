<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-4">Edit User: <?= htmlspecialchars($user['full_name']) ?></h2>
            <div class="card border-0 shadow-sm p-4">
                <form action="admin_edit_user_process.php" method="POST">
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="student" <?= $user['role'] == 'student' ? 'selected' : '' ?>>Student</option>
                            <?php if($user['role'] !== 'student'): ?>
                                <option value="officer" <?= $user['role'] == 'officer' ? 'selected' : '' ?>>Club Officer</option>
                            <?php endif; ?>
                            <?php if($user['role'] === 'admin'): ?>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            <?php endif; ?>
                        </select>
                        <div class="form-text mt-2">
                            <i class="fa-solid fa-info-circle text-primary"></i> To promote a student to an Officer, go to <strong>Manage Clubs</strong> and assign them to a club.
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>