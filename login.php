<?php include 'includes/header.php'; ?>

<style>
    .auth-section {
        min-height: 100vh;
        background-image: url('assets/login-bg1.jpg');
        background-size: cover;
        background-position: center;
        position: relative;
    }
    .auth-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.31) 0%, rgba(30, 58, 138, 0.8) 100%);
        z-index: 1;
    }
    .auth-card {
        position: relative;
        z-index: 2;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }
    .auth-image-side {
        position: relative;
        z-index: 2;
        color: white;
        padding: 4rem;
    }
</style>

<div class="auth-section">
    <div class="auth-overlay"></div>
    
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="row w-100 justify-content-center">
            
            <!-- Left Side: Text (Hidden on Mobile) -->
            <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center auth-image-side">
                <h1 class="display-4 fw-bold mb-3">Welcome Back</h1>
                <p class="lead opacity-75 mb-4">Log back in to track your participation, register for upcoming events, and connect with your club officers.</p>
                <div class="d-flex align-items-center gap-3">
                    <i class="fa-solid fa-calendar-check" style="font-size: 2rem; color: var(--accent-teal);"></i>
                    <span class="fs-5 fw-semibold">Never miss an event again.</span>
                </div>
            </div>

            <!-- Right Side: The Form -->
            <div class="col-lg-5 col-md-8">
                <div class="auth-card p-5">
                    
                    <div class="mb-4 text-center">
                        <h2 class="fw-bold mb-2" style="color: var(--primary-navy);">Sign In</h2>
                        <p class="text-muted small">Enter your details to access your account.</p>
                    </div>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success py-2 border-0 shadow-sm" style="font-size: 0.85rem; background-color: rgba(22, 163, 74, 0.1); color: var(--success-green);"><?= htmlspecialchars($_GET['success']) ?></div>
                    <?php endif; ?>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger py-2 border-0 shadow-sm" style="font-size: 0.85rem;"><?= htmlspecialchars($_GET['error']) ?></div>
                    <?php endif; ?>

                    <form action="login_process.php" method="POST" id="loginForm">
                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" required placeholder="alex@university.edu">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-4" id="loginBtn">
                            <span id="btnText">Sign In</span>
                            <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                        
                        <p class="text-center text-muted mb-0" style="font-size: 0.9rem;">
                            Don't have an account? <a href="register.php" style="color: var(--accent-teal); font-weight: 600; text-decoration: none;">Register here</a>
                        </p>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', function() {
        document.getElementById('btnText').innerText = 'Signing in...';
        document.getElementById('btnSpinner').classList.remove('d-none');
        document.getElementById('loginBtn').disabled = true;
    });
</script>

</body>
</html>