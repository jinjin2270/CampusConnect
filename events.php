<?php 
include 'includes/header.php'; 
require 'db.php';
include 'includes/navbar.php'; 

$date_filter = isset($_GET['date_filter']) ? $_GET['date_filter'] : '';

$query = "SELECT events.*, clubs.name as club_name FROM events JOIN clubs ON events.club_id = clubs.id WHERE 1=1";
$params = [];

// Date Filter Logic
if ($date_filter == 'this_week') {
    $query .= " AND events.event_date >= NOW() AND events.event_date <= DATE_ADD(NOW(), INTERVAL 7 DAY)";
} elseif ($date_filter == 'this_month') {
    $query .= " AND events.event_date >= NOW() AND events.event_date <= DATE_ADD(NOW(), INTERVAL 1 MONTH)";
} else {
    $query .= " AND events.event_date >= NOW()"; // Default: All upcoming
}

$query .= " ORDER BY events.event_date ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$events = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color: var(--text-main);">Upcoming Events</h2>
        <p class="mb-0" style="color: var(--text-muted);">Discover what's happening on campus and register to attend.</p>
    </div>

    <!-- CLEAN DATE FILTER BAR (No Reset Button) -->
    <div class="card border-0 shadow-sm p-3 mb-4" style="border: 1px solid #e2e8f0 !important;">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-9">
                <select name="date_filter" class="form-select" onchange="this.form.submit()">
                    <option value="">All Upcoming Events</option>
                    <option value="this_week" <?= $date_filter == 'this_week' ? 'selected' : '' ?>>Next 7 Days</option>
                    <option value="this_month" <?= $date_filter == 'this_month' ? 'selected' : '' ?>>Next 30 Days</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
            </div>
        </form>
    </div>

    <!-- EVENTS GRID -->
    <div class="row g-4">
        <?php if(count($events) == 0): ?>
            <div class="col-12 text-center py-5">
                <i class="fa-regular fa-calendar-xmark mb-3" style="font-size: 3rem; color: #cbd5e1;"></i>
                <h4 class="fw-bold">No events found</h4>
                <p class="text-muted">There are no events matching your filter.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($events as $event): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 10px; overflow: hidden;">
                    <div class="position-relative">
                        <img src="<?= htmlspecialchars($event['image_url']) ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3 bg-white text-center rounded shadow-sm p-2" style="width: 55px;">
                            <div style="font-size: 0.7rem; font-weight: 700; color: var(--accent-teal);"><?= date('M', strtotime($event['event_date'])) ?></div>
                            <div style="font-size: 1.3rem; font-weight: 800; line-height: 1; color: var(--text-main);"><?= date('d', strtotime($event['event_date'])) ?></div>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge bg-light text-dark" style="font-size: 0.75rem; border: 1px solid #e2e8f0;">
                                <?= htmlspecialchars($event['club_name']) ?>
                            </span>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: var(--primary-navy);"><?= htmlspecialchars($event['title']) ?></h5>
                        
                        <div class="mb-3 text-muted" style="font-size: 0.85rem;">
                            <div class="mb-1"><i class="fa-regular fa-clock me-2"></i><?= date('g:i A', strtotime($event['event_date'])) ?></div>
                            <div><i class="fa-solid fa-location-dot me-2"></i><?= htmlspecialchars($event['location']) ?></div>
                        </div>

                        <a href="event_details.php?id=<?= $event['id'] ?>" class="btn w-100 mt-auto" style="background-color: var(--action-blue); color: white;">View & Register</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>