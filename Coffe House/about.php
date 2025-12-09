<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="bg-primary text-white py-5 mb-5 text-center hero-section"
    style="background-image: linear-gradient(rgba(111, 78, 55, 0.8), rgba(62, 39, 35, 0.9)), url('https://images.unsplash.com/photo-1447933601400-b8a90126a67d?auto=format&fit=crop&w=1500&q=80');">
    <div class="container">
        <h1 class="display-4 fw-bold">About Coffee House</h1>
        <p class="lead">Brewing passion since 2010.</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=80"
                class="img-fluid rounded shadow-3-strong" alt="Coffee Process" />
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4">Our Story</h2>
            <p class="text-muted">
                Coffee House began with a simple mission: to connect people with the world's finest coffee beans.
                What started as a small cart in downtown has grown into a community of coffee lovers dedicated to
                quality,
                sustainability, and the art of brewing.
            </p>
            <p class="text-muted">
                We travel the globe to source ethically grown beans directly from farmers. Every batch is roasted
                locally in small numbers to ensure peak freshness and flavor profile.
            </p>
        </div>
    </div>

    <div class="row text-center mb-5 bg-light p-5 rounded">
        <div class="col-md-4 mb-4 mb-md-0">
            <i class="fas fa-leaf fa-3x text-success mb-3"></i>
            <h5 class="fw-bold">Sustainably Sourced</h5>
            <p class="text-muted small">We support eco-friendly farming practices.</p>
        </div>
        <div class="col-md-4 mb-4 mb-md-0">
            <i class="fas fa-fire fa-3x text-danger mb-3"></i>
            <h5 class="fw-bold">Hand Roasted</h5>
            <p class="text-muted small">Roasted daily for maximum freshness.</p>
        </div>
        <div class="col-md-4">
            <i class="fas fa-heart fa-3x text-primary mb-3"></i>
            <h5 class="fw-bold">Community First</h5>
            <p class="text-muted small">5% of profits go to local charities.</p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>