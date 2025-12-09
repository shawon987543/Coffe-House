<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="text-center mb-5">
    <div class="hero-section d-flex justify-content-center align-items-center">
        <div class="px-3">
            <h1 class="mb-3 fw-bold display-4">Artisan Coffee Experience</h1>
            <h4 class="mb-4 text-light opacity-75">Discover the finest blends roasted to perfection.</h4>
            <a class="btn btn-light btn-lg btn-rounded fw-bold text-primary" href="products.php" role="button">
                Order Now <i class="fas fa-mug-hot ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="mb-5">
    <h3 class="text-center mb-4 text-primary fw-bold">Our Best Blends</h3>
    <div class="row">
        <?php
        // Fetch 3 recent active products
        $stmt = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 3");
        $featured_products = $stmt->fetchAll();

        if (count($featured_products) > 0) {
            foreach ($featured_products as $product) {
                ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 hover-shadow">
                        <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                            <img src="<?php echo !empty($product['image_path']) ? htmlspecialchars($product['image_path']) : 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500&q=80'; ?>"
                                class="img-fluid rounded-top" alt="<?php echo htmlspecialchars($product['title']); ?>"
                                style="object-fit: cover; height: 200px; width: 100%;" />
                            <a href="product.php?id=<?php echo $product['id']; ?>">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                            </a>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h5>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($product['category']); ?></span>
                                <h6 class="mb-0 text-success fw-bold">$<?php echo number_format($product['price'], 2); ?></h6>
                            </div>
                            <p class="card-text text-truncate">
                                <?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?>
                            </p>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-block">View
                                Details</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="col-12 text-center"><p class="text-muted">No products found yet.</p></div>';
        }
        ?>
    </div>
    <div class="text-center mt-3">
        <a href="products.php" class="btn btn-outline-primary btn-rounded">View All Products</a>
    </div>
</section>

<!-- Testimonials / Features -->
<section class="mb-5 text-center">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-6">
            <h3 class="mb-4">Why Choose Us?</h3>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <i class="fas fa-check-circle fa-3x text-primary mb-3"></i>
                    <h5>High Quality</h5>
                    <p class="text-muted small">Curated assets</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                    <h5>Secure Payment</h5>
                    <p class="text-muted small">100% Secure checkout</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-bolt fa-3x text-primary mb-3"></i>
                    <h5>Instant Download</h5>
                    <p class="text-muted small">Access immediately</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>