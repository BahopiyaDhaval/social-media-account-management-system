<?php
include 'includes/functions.php';
redirectIfLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialManager - Your All-in-One Social Media Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .navbar-brand { font-weight: 800; color: #0d6efd !important; }
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #00d2ff 100%); color: white; padding: 100px 0; }
        .feature-icon { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
        .card { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .card:hover { transform: translateY(-10px); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-share-nodes me-2"></i>SocialManager</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3 active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link px-3 ms-lg-3" href="login.php">Login</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-primary rounded-pill px-4" href="signup.php">Get Started Free</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Master Your Social Presence</h1>
            <p class="lead mb-5 opacity-90 mx-auto" style="max-width: 700px;">Connect all your social media accounts in one platform. Schedule posts, track performance, and engage with your audience smarter than ever.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="signup.php" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary">Join Now</a>
                <button class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold">Watch Demo</button>
            </div>
        </div>
    </header>

    <section id="features" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Everything you need to grow</h2>
                <p class="text-muted">Powerful features to help you manage your social media workflow efficiently.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="feature-icon bg-primary-subtle text-primary"><i class="fas fa-calendar-check"></i></div>
                        <h4 class="fw-bold">Smart Scheduling</h4>
                        <p class="text-muted">Plan and schedule your content weeks in advance for Instagram, Facebook, Twitter, and LinkedIn.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="feature-icon bg-success-subtle text-success"><i class="fas fa-chart-line"></i></div>
                        <h4 class="fw-bold">Deep Analytics</h4>
                        <p class="text-muted">Track your growth, engagement, and reach with beautiful interactive charts and detailed reports.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="feature-icon bg-info-subtle text-info"><i class="fas fa-comments"></i></div>
                        <h4 class="fw-bold">Unified Inbox</h4>
                        <p class="text-muted">Manage all your DMs and comments from different platforms in one single, unified dashboard.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="feature-icon bg-warning-subtle text-warning"><i class="fas fa-users"></i></div>
                        <h4 class="fw-bold">Team Collaboration</h4>
                        <p class="text-muted">Invite your team members with custom roles and permissions to manage accounts together.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="feature-icon bg-danger-subtle text-danger"><i class="fas fa-photo-video"></i></div>
                        <h4 class="fw-bold">Content Library</h4>
                        <p class="text-muted">Store your brand assets, templates, and media files for easy access and consistent posting.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <div class="feature-icon bg-dark-subtle text-dark"><i class="fas fa-file-pdf"></i></div>
                        <h4 class="fw-bold">Auto Reports</h4>
                        <p class="text-muted">Generate professional PDF performance reports automatically and share them with your clients.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-top py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="fw-bold text-primary mb-3"><i class="fas fa-share-nodes me-2"></i>SocialManager</h4>
                    <p class="text-muted">Simplifying social media management for modern businesses and creators.</p>
                </div>
                <div class="col-lg-2 mb-4 mb-lg-0">
                    <h6 class="fw-bold mb-3">Product</h6>
                    <ul class="list-unstyled text-muted small">
                        <li><a href="#" class="text-decoration-none text-muted mb-2 d-block">Features</a></li>
                        <li><a href="#" class="text-decoration-none text-muted mb-2 d-block">Pricing</a></li>
                        <li><a href="#" class="text-decoration-none text-muted mb-2 d-block">Integrations</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 mb-4 mb-lg-0">
                    <h6 class="fw-bold mb-3">Company</h6>
                    <ul class="list-unstyled text-muted small">
                        <li><a href="#" class="text-decoration-none text-muted mb-2 d-block">About Us</a></li>
                        <li><a href="#" class="text-decoration-none text-muted mb-2 d-block">Careers</a></li>
                        <li><a href="#" class="text-decoration-none text-muted mb-2 d-block">Blog</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-3">Subscribe to our newsletter</h6>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Email address">
                        <button class="btn btn-primary">Subscribe</button>
                    </div>
                </div>
            </div>
            <hr class="my-5">
            <div class="d-flex justify-content-between align-items-center small text-muted">
                <p class="mb-0">&copy; 2026 SocialManager Inc. All rights reserved.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
