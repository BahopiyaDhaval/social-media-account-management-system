<?php
include 'includes/functions.php';
redirectIfLoggedIn();
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Simulate sending email
    $success = "Thank you! Your message has been sent. We'll get back to you shortly.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SocialManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: 800; color: #0d6efd !important; }
        .hero-section { background: linear-gradient(135deg, #0d6efd 0%, #00d2ff 100%); color: white; padding: 60px 0; }
        .contact-card { border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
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
                    <li class="nav-item"><a class="nav-link px-3" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link px-3 active" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link px-3 ms-lg-3" href="login.php">Login</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-primary rounded-pill px-4" href="signup.php">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Get in Touch</h1>
            <p class="lead opacity-90 mx-auto" style="max-width: 600px;">Have questions about SocialManager? Our team is here to help.</p>
        </div>
    </header>

    <section class="py-5">
        <div class="container py-4">
            <div class="row align-items-start">
                <div class="col-lg-5 mb-5 mb-lg-0 pe-lg-5">
                    <h2 class="fw-bold mb-4">Contact Information</h2>
                    <p class="text-muted mb-5">Fill out the form and our team will get back to you within 24 hours.</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3">
                            <i class="fas fa-map-marker-alt fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Our Office</h5>
                            <p class="text-muted mb-0">123 Social Ave, Tech District, CA 94103</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success-subtle text-success rounded-circle p-3 me-3">
                            <i class="fas fa-phone fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Phone</h5>
                            <p class="text-muted mb-0">+1 (555) 123-4567</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="bg-info-subtle text-info rounded-circle p-3 me-3">
                            <i class="fas fa-envelope fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Email</h5>
                            <p class="text-muted mb-0">support@socialmanager.com</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
                    <div class="card contact-card p-4 p-md-5">
                        <h3 class="fw-bold mb-4">Send a Message</h3>
                        <?php if($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">First Name</label>
                                    <input type="text" class="form-control form-control-lg bg-light" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Last Name</label>
                                    <input type="text" class="form-control form-control-lg bg-light" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" class="form-control form-control-lg bg-light" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea class="form-control form-control-lg bg-light" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill">Send Message</button>
                        </form>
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
