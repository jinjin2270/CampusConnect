<?php 
include 'includes/header.php'; 
require 'db.php';
include 'includes/navbar.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) { header("Location: events.php"); exit(); }
$event_id = $_GET['id'];
$user_id = $_SESSION['user_id'] ?? null;
$role = $_SESSION['role'] ?? null;

// Fetch Event Details (include club_id)
$stmt = $pdo->prepare("SELECT events.*, clubs.name as club_name FROM events JOIN clubs ON events.club_id = clubs.id WHERE events.id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();
if (!$event) { header("Location: events.php"); exit(); }

// Count how many people have registered
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM event_registrations WHERE event_id = ?");
$stmt->execute([$event_id]);
$registered_count = $stmt->fetch()['total'];
$spots_left = $event['capacity'] - $registered_count;

// Check if current user is already registered
$is_registered = false;
if ($user_id) {
    $stmt = $pdo->prepare("SELECT id FROM event_registrations WHERE event_id = ? AND user_id = ?");
    $stmt->execute([$event_id, $user_id]);
    if ($stmt->rowCount() > 0) { $is_registered = true; }
}

// Check if current student is an approved member of the event's host club
$is_club_member = false;
if ($user_id && $role === 'student') {
    $stmt = $pdo->prepare("SELECT id FROM club_members WHERE club_id = ? AND user_id = ? AND status = 'approved'");
    $stmt->execute([$event['club_id'], $user_id]);
    if ($stmt->rowCount() > 0) { $is_club_member = true; }
}
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="events.php" class="text-decoration-none mb-4 d-inline-block" style="color: var(--text-muted);">&larr; Back to Events</a>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">You have successfully registered for this event!</div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px; overflow: hidden;">
                <div class="p-5 text-white" style="background-color: var(--primary-navy);">
                    <span class="badge mb-3" style="background-color: var(--accent-teal);"><?= htmlspecialchars($event['club_name']) ?></span>
                    <h1 class="fw-bold mb-2"><?= htmlspecialchars($event['title']) ?></h1>
                    <p class="mb-0 opacity-75"><i class="fa-regular fa-clock me-2"></i> <?= date('l, F j, Y \a\t g:i A', strtotime($event['event_date'])) ?></p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6 class="fw-bold text-muted text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Location</h6>
                            <p class="fw-bold" style="color: var(--text-main);"><i class="fa-solid fa-location-dot me-2" style="color: var(--accent-teal);"></i> <?= htmlspecialchars($event['location']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-muted text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Availability</h6>
                            <p class="fw-bold" style="color: <?= $spots_left > 0 ? 'var(--success-green)' : 'var(--pending-amber)' ?>;">
                                <?= $spots_left ?> / <?= $event['capacity'] ?> spots remaining
                            </p>
                        </div>
                    </div>

                    <hr style="border-color: #e2e8f0;">
                    <h5 class="fw-bold mb-3 mt-4" style="color: var(--text-main);">About this Event</h5>
                    <p style="color: var(--text-muted); line-height: 1.7;"><?= nl2br(htmlspecialchars($event['description'])) ?></p>

                    <div class="mt-5 text-center">
                        <?php if (!$user_id): ?>
                            <a href="login.php" class="btn btn-lg px-5" style="background-color: var(--action-blue); color: white;">Log in to Register</a>
                        
                        <?php elseif ($role === 'admin' || $role === 'officer'): ?>
                            <button class="btn btn-lg px-5 btn-secondary" disabled>Only Students Can Register</button>

                        <?php elseif ($is_registered): ?>
                            <div class="alert alert-success">
                                <i class="fa-solid fa-check-circle me-2"></i> You are registered for this event.
                            </div>
                            <div class="mt-3">
                                <p class="text-muted small mb-2">Show this QR code to the club officer at the entrance:</p>
                                <?php
                                require_once 'phpqrcode/qrlib.php';
                                $qr_data = "EVENT:" . $event['id'] . "|USER:" . $user_id;
                                ob_start();
                                QRcode::png($qr_data, null, QR_ECLEVEL_L, 4);
                                $imageString = base64_encode(ob_get_contents());
                                ob_end_clean();
                                ?>
                                <img src="data:image/png;base64,<?= $imageString ?>" alt="Event QR Code" class="img-fluid border rounded p-2 bg-white" style="max-width: 200px;">
                            </div>
                        
                        <?php elseif (!$is_club_member): ?>
                            <button class="btn btn-lg px-5 btn-secondary" disabled>Join this club to register</button>

                        <?php elseif ($spots_left <= 0): ?>
                            <button class="btn btn-lg px-5" style="background-color: var(--pending-amber); color: white;" disabled>Event Full</button>
                        
                        <?php else: ?>
                            <form action="register_event_process.php" method="POST" class="m-0">
                                <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                                <button type="submit" class="btn btn-lg px-5" style="background-color: var(--action-blue); color: white; font-weight: 600;">Register Now</button>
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