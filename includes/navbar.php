<?php 
$is_logged_in = isset($_SESSION['user_id']); 
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--primary-navy);">
    <div class="container">
        
        <!-- PREMIUM TYPOGRAPHY LOGO -->
        <a class="navbar-brand" href="index.php" style="font-family: 'Inter', sans-serif; font-size: 1.4rem; letter-spacing: -0.5px;">
            <span class="fw-bold text-white">Campus</span><span class="fw-light" style="color: var(--accent-teal);">Connect</span>
        </a>
        
        <!-- Hamburger Menu Button for Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'clubs.php' ? 'active' : '' ?>" href="clubs.php">Browse Clubs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'events.php' ? 'active' : '' ?>" href="events.php">Events</a>
                </li>
                <?php if($is_logged_in): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3">
                <?php if($is_logged_in): ?>
                    
                    <!-- User Info & Profile Link (Top Right) -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-white text-start text-lg-end d-none d-lg-block">
                            <div style="font-size: 0.9rem; font-weight: 600;"><?= htmlspecialchars($_SESSION['full_name']) ?></div>
                            <div style="font-size: 0.75rem; color: var(--accent-teal); text-transform: uppercase; font-weight: 700;"><?= htmlspecialchars($_SESSION['role']) ?></div>
                        </div>
                        <!-- MY PROFILE LINK HERE -->
                        <a href="edit_profile.php" class="btn btn-sm btn-outline-light px-3 py-2 rounded-2" style="font-size: 0.85rem;">My Profile</a>
                    </div>
                    
                    <a href="logout.php" class="btn btn-sm btn-outline-light px-3 py-2 rounded-2 text-center" style="font-size: 0.85rem;">Logout</a>
                    
                <?php else: ?>
                    <a href="login.php" class="text-decoration-none text-white text-center" style="font-size: 0.95rem; font-weight: 500;">Log in</a>
                    <a href="register.php" class="btn btn-sm px-3 py-2 rounded-2 text-center" style="background-color: var(--action-blue); color: white; font-weight: 500;">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>