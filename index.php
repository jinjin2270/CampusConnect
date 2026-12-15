<?php 
include 'includes/header.php'; 
require 'db.php';
include 'includes/navbar.php'; 

$clubs = $pdo->query("SELECT * FROM clubs WHERE status = 'approved' ORDER BY RAND() LIMIT 4")->fetchAll();
$events = $pdo->query("SELECT * FROM events WHERE event_date >= NOW() ORDER BY event_date ASC LIMIT 4")->fetchAll();
?>

<style>
    /* --- HERO SECTION STYLES --- */
    .hero-section {
        position: relative;
        min-height: 90vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background-color: #0F172A;
    }

    /* The Slideshow Backgrounds */
    .hero-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        opacity: 0;
        z-index: 0;
        /* Changed to 16 seconds total loop for 4 images */
        animation: slideShow 16s infinite;
    }

    /* Assign images and delays (4 seconds apart) */
    .bg1 { background-image: url('assets/bg1.jpg'); animation-delay: 0s; }
    .bg2 { background-image: url('assets/bg2.jpg'); animation-delay: 4s; }
    .bg3 { background-image: url('assets/bg3.jpg'); animation-delay: 8s; }
    .bg4 { background-image: url('assets/bg4.jpg'); animation-delay: 12s; }

    /* The Crossfade Loop */
    @keyframes slideShow {
        0% { opacity: 0; }
        10% { opacity: 1; }   /* Fade in quickly */
        25% { opacity: 1; }   /* Stay fully visible */
        35% { opacity: 0; }   /* Fade out slowly */
        100% { opacity: 0; }  /* Wait for the next loop */
    }

    /* The Blue Gradient Overlay over the images */
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(90deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 58, 138, 0.85) 45%, rgba(30, 58, 138, 0.3) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
    }

    /* Gradient Button */
    .btn-gradient {
        background: linear-gradient(90deg, #2563EB 0%, #0D9488 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.4);
        color: white;
    }
    
    /* Text Fade */
    .fade-in { animation: fadeIn 1.5s ease-out forwards; opacity: 0; }
    @keyframes fadeIn { to { opacity: 1; } }
</style>

<!-- HERO SECTION WITH SLIDESHOW -->
<div class="hero-section">
    <!-- 4 Background Images -->
    <div class="hero-bg bg1"></div>
    <div class="hero-bg bg2"></div>
    <div class="hero-bg bg3"></div>
    <div class="hero-bg bg4"></div>

    <!-- Gradient Overlay -->
    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <div class="row">
            <div class="col-lg-8">
                <!-- Main Headline -->
                <h1 class="display-2 fw-bold mb-4 fade-in" style="line-height: 1.1; animation-delay: 0.4s;">
                    Your Campus Life,<br> 
                    <span style="color: var(--accent-teal);">All in One Place.</span>
                </h1>

                <!-- Subtitle -->
                <p class="lead mb-5 fade-in" style="max-width: 600px; font-size: 1.1rem; opacity: 0.9; animation-delay: 0.6s;">
                    Discover exciting clubs, register for epic events, and connect with students who share your passions. Experience the modern way to engage with university life.
                </p>

                <!-- Call to Action Button -->
                <div class="fade-in" style="animation-delay: 0.8s;">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-gradient btn-lg px-5 py-3 rounded-pill">
                            Go to Dashboard <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-gradient btn-lg px-5 py-3 rounded-pill">
                            Get Started <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RECOMMENDED CLUBS -->
<div class="py-5 bg-white">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: var(--primary-navy);">Explore Clubs</h3>
                <p class="text-muted small mb-0">Find your community and start networking.</p>
            </div>
            <a href="clubs.php" class="btn btn-sm btn-outline-primary">View All Clubs</a>
        </div>
        
        <div class="row g-4">
            <?php foreach($clubs as $club): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm hover-lift d-flex flex-column" style="border-radius: 12px; overflow: hidden;">
                        <img src="<?= htmlspecialchars($club['image_url'] ?? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80') ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                        <div class="card-body p-3 d-flex flex-column">
                            <span class="badge mb-2 align-self-start" style="background-color: rgba(13, 148, 136, 0.1); color: var(--accent-teal);"><?= htmlspecialchars($club['category']) ?></span>
                            <h6 class="fw-bold mb-2" style="color: var(--primary-navy);"><?= htmlspecialchars($club['name']) ?></h6>
                            <a href="club_details.php?id=<?= $club['id'] ?>" class="btn btn-sm w-100 mt-auto" style="background-color: var(--action-blue); color: white;">View Club</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- TRENDING EVENTS -->
<div class="py-5" style="background-color: var(--bg-light);">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: var(--primary-navy);">Trending Events</h3>
                <p class="text-muted small mb-0">Don't miss out on the latest campus activities.</p>
            </div>
            <a href="events.php" class="btn btn-sm btn-outline-primary">View All Events</a>
        </div>
        
        <div class="row g-4">
            <?php foreach($events as $event): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm hover-lift d-flex flex-column" style="border-radius: 12px; overflow: hidden;">
                        <div class="position-relative">
                            <img src="<?= htmlspecialchars($event['image_url'] ?? 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=600&q=80') ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3 bg-white text-center rounded shadow-sm p-2" style="width: 55px;">
                                <div style="font-size: 0.7rem; font-weight: 700; color: var(--accent-teal);"><?= date('M', strtotime($event['event_date'])) ?></div>
                                <div style="font-size: 1.3rem; font-weight: 800; line-height: 1; color: var(--text-main);"><?= date('d', strtotime($event['event_date'])) ?></div>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <h6 class="fw-bold mb-2" style="color: var(--primary-navy);"><?= htmlspecialchars($event['title']) ?></h6>
                            <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot me-1"></i> <?= htmlspecialchars($event['location']) ?></p>
                            <a href="event_details.php?id=<?= $event['id'] ?>" class="btn btn-sm w-100 mt-auto" style="background-color: var(--primary-navy); color: white;">Details & Register</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>