<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/navbar.php'; 

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (isset($_POST['update_profile'])) {
    $new_name = trim($_POST['full_name']);
    $new_password = $_POST['password'];

    if (!empty($new_password)) {
        // Update name and password
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, password = ? WHERE id = ?");
        $stmt->execute([$new_name, $hashed, $user_id]);
    } else {
        // Update name only
        $stmt = $pdo->prepare("UPDATE users SET full_name = ? WHERE id = ?");
        $stmt->execute([$new_name, $user_id]);
    }
    $_SESSION['full_name'] = $new_name; // Update session
    header("Location: edit_profile.php?success=1");
    exit();
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">My Profile</h2>
            <?php if(isset($_GET['success'])): ?><div class="alert alert-success">Profile updated successfully!</div><?php endif; ?>
            
            <div class="card border-0 shadow-sm p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email Address (Cannot be changed)</label>
                        <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">New Password (Leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 8 characters">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>