<?php 
include 'includes/header.php'; 
require 'db.php';
include 'includes/navbar.php'; 

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$query = "SELECT * FROM clubs WHERE status = 'approved'";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}

$query .= " ORDER BY name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$clubs = $stmt->fetchAll();
?>

<div class="container mt-4 mt-md-5 mb-5">
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color: var(--text-main);">Discover Clubs</h2>
        <p class="mb-0" style="color: var(--text-muted);">Find your community and join the clubs that interest you.</p>
    </div>

    <!-- ADVANCED FILTER & SEARCH BAR -->
    <div class="card border-0 shadow-sm p-3 mb-4" style="border: 1px solid #e2e8f0 !important;">
        <form method="GET" class="row g-2 align-items-center">
            
            <!-- Search Input -->
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search club name or description..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            
            <!-- Category Auto-Submit Dropdown -->
            <div class="col-md-5">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="Technology" <?= $category == 'Technology' ? 'selected' : '' ?>>Technology</option>
                    <option value="Academic" <?= $category == 'Academic' ? 'selected' : '' ?>>Academic</option>
                    <option value="Arts & Culture" <?= $category == 'Arts & Culture' ? 'selected' : '' ?>>Arts & Culture</option>
                    <option value="Sports" <?= $category == 'Sports' ? 'selected' : '' ?>>Sports</option>
                </select>
            </div>
            
            <!-- Hidden submit button for when the user presses "Enter" on the keyboard -->
            <button type="submit" class="d-none"></button>
            
        </form>
    </div>

    <!-- CLUBS GRID -->
    <div class="row g-4">
        <?php if(count($clubs) == 0): ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-magnifying-glass mb-3" style="font-size: 3rem; color: #cbd5e1;"></i>
                <h4 class="fw-bold">No clubs found</h4>
                <p class="text-muted">Try adjusting your search keyword or category filter.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($clubs as $club): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 10px; overflow: hidden;">
                    <img src="<?= htmlspecialchars($club['image_url']) ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-3">
                            <span class="badge rounded-pill" style="background-color: rgba(13, 148, 136, 0.1); color: var(--accent-teal); font-weight: 600;">
                                <?= htmlspecialchars($club['category']) ?>
                            </span>
                        </div>
                        <h5 class="card-title fw-bold mb-2" style="color: var(--primary-navy);"><?= htmlspecialchars($club['name']) ?></h5>
                        <p class="card-text mb-4" style="color: var(--text-muted); font-size: 0.9rem;">
                            <?= htmlspecialchars(substr($club['description'], 0, 100)) ?>...
                        </p>
                        <div class="mt-auto">
                            <a href="club_details.php?id=<?= $club['id'] ?>" class="btn btn-outline-secondary w-100" style="font-size: 0.85rem;">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>