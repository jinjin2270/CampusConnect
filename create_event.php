<?php 
include 'includes/header.php'; 
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') { header("Location: dashboard.php"); exit(); }
include 'includes/navbar.php'; 

$officer_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT id, name FROM clubs WHERE status = 'approved' AND owner_id = ?");
$stmt->execute([$officer_id]);
$clubs = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0" style="color: var(--primary-navy);">Create New Event</h2>
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Event created successfully!</div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
                <div class="card-body p-4 p-md-5">
                    <!-- Notice the enctype="multipart/form-data" here -->
                    <form action="create_event_process.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Host Club</label>
                            <select name="club_id" class="form-select" required>
                                <option value="">Select a club...</option>
                                <?php foreach($clubs as $club): ?>
                                    <option value="<?= $club['id'] ?>"><?= htmlspecialchars($club['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Event Title</label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Annual Tech Hackathon">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" required placeholder="Details about the event..."></textarea>
                        </div>
                        
                        <!-- NEW IMAGE UPLOAD FIELD -->
                        <div class="mb-3">
                            <label class="form-label">Event Cover Image (Optional)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div class="form-text">Upload a JPG or PNG to make your event stand out.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date & Time</label>
                                <input type="datetime-local" name="event_date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" required placeholder="e.g. Main Auditorium">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Capacity (Max Attendees)</label>
                            <input type="number" name="capacity" class="form-control" required min="1" placeholder="e.g. 100">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Publish Event</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>