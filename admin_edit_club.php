<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

$club_id = $_GET['id'];

// Fetch the club details
$stmt = $pdo->prepare("SELECT * FROM clubs WHERE id = ?");
$stmt->execute([$club_id]);
$club = $stmt->fetch();

// Fetch ONLY eligible students:
// role = 'student'
// not already owning a club
// not already a member (pending or approved) of any other club
$stmt = $pdo->prepare("
    SELECT id, full_name, email 
    FROM users 
    WHERE role = 'student' 
    AND id NOT IN (SELECT owner_id FROM clubs WHERE owner_id IS NOT NULL)
    AND id NOT IN (
        SELECT user_id FROM club_members 
        WHERE status IN ('approved', 'pending') AND club_id != ?
    )
    ORDER BY full_name ASC
");
$stmt->execute([$club_id]);
$available_students = $stmt->fetchAll();
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0" style="color: var(--primary-navy);">Edit Club</h2>
                <a href="admin_manage_clubs.php" class="btn btn-outline-secondary btn-sm">Back</a>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm p-4">
                <form action="admin_edit_club_process.php" method="POST">
                    <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Club Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($club['name']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($club['description']) ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="approved" <?= $club['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="pending" <?= $club['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="rejected" <?= $club['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <!-- ASSIGN OFFICER DROPDOWN -->
                    <div class="mb-4">
                        <label class="form-label text-primary fw-bold">Assign Club Officer (Owner)</label>
                        <select name="owner_id" class="form-select border-primary">
                            <option value="">-- No Owner (Admin Managed) --</option>
                            <?php foreach($available_students as $student): ?>
                                <option value="<?= $student['id'] ?>" <?= $club['owner_id'] == $student['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($student['full_name']) ?> (<?= htmlspecialchars($student['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text mt-2">
                            <i class="fa-solid fa-info-circle"></i> Only students who are not already in another club or owning a club are shown here.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save Changes & Assign</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>