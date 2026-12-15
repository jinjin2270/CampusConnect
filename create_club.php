<?php 
include 'includes/header.php'; 
require 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { 
    header("Location: dashboard.php"); 
    exit(); 
}
include 'includes/navbar.php'; 
?>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-4" style="color: var(--primary-navy);">Create a New Club</h2>
            
            <!-- Changed the success message -->
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">Club created successfully and is now active!</div>
            <?php endif; ?>
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm p-4">
                <form action="create_club_process.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label">Club Cover Image (Optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Club Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. AI & Robotics Club">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="Technology">Technology</option>
                            <option value="Arts & Culture">Arts & Culture</option>
                            <option value="Academic">Academic</option>
                            <option value="Sports">Sports</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Club</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>