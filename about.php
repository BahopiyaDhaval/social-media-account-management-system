<?php
include 'includes/functions.php';
redirectIfLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SocialManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: 800; color: #0d6efd !important; }
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #00d2ff 100%); color: white; padding: 80px 0; }
        .about-image { border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-share-nodes me-2"></i>SocialManager</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3 active" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link px-3 ms-lg-3" href="login.php">Login</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-primary rounded-pill px-4" href="signup.php">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">About SocialManager</h1>
            <p class="lead opacity-90 mx-auto" style="max-width: 600px;">We are on a mission to simplify social media management for modern businesses, creators, and marketers.</p>
        </div>
    </header>

    <section class="py-5 my-5">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80" alt="Our Team" class="img-fluid about-image mt-4" style="height:400px; width:100%; object-fit:cover;">
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h2 class="fw-bold mb-4">Empowering your digital presence</h2>
                    <p class="text-muted fs-5 mb-4">SocialManager was born out of frustration. As social media managers, we were tired of switching between apps, paying for expensive tools, and struggling to collaborate with our teams.</p>
                    <p class="text-muted fs-5 mb-4">So we built a centralized hub that brings everything together: scheduling, analytics, a unified inbox, and a central content repository.</p>
                    <div class="d-flex gap-4 mt-5">
                        <div>
                            <h3 class="fw-bold text-primary">10k+</h3>
                            <p class="text-muted">Active Users</p>
                        </div>
                        <div>
                            <h3 class="fw-bold text-primary">50M+</h3>
                            <p class="text-muted">Posts Published</p>
                        </div>
                        <div>
                            <h3 class="fw-bold text-primary">24/7</h3>
                            <p class="text-muted">Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-top py-5 mt-auto">
        <div class="container text-center">
            <h4 class="fw-bold text-primary mb-3"><i class="fas fa-share-nodes me-2"></i>SocialManager</h4>
            <p class="text-muted mb-4">Simplifying social media management for you.</p>
            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="#" class="text-muted"><i class="fab fa-twitter fs-5"></i></a>
                <a href="#" class="text-muted"><i class="fab fa-facebook fs-5"></i></a>
                <a href="#" class="text-muted"><i class="fab fa-linkedin fs-5"></i></a>
            </div>
            <p class="mb-0 small text-muted">&copy; 2026 SocialManager Inc. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
