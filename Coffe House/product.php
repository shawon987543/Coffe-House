<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    redirect('products.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

require_once 'includes/header.php';
?>

<div class="row mt-4">
    <!-- Product Image -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-0 border rounded-3">
            <img src="<?php echo !empty($product['image_path']) ? htmlspecialchars($product['image_path']) : 'https://via.placeholder.com/600x400?text=Product+Image'; ?>"
                class="w-100 h-100 rounded" alt="<?php echo htmlspecialchars($product['title']); ?>" />
        </div>
    </div>

    <!-- Product Details -->
    <div class="col-md-6 mb-4">
        <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product['title']); ?></h2>

        <div class="mb-3">
            <span class="badge bg-primary me-2"><?php echo htmlspecialchars($product['category']); ?></span>
            <span class="text-muted">Digital Download</span>
        </div>

        <h3 class="text-success mb-4">$<?php echo number_format($product['price'], 2); ?></h3>

        <p class="lead mb-4">
            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
        </p>

        <div class="d-flex gap-3">
            <form action="cart.php" method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" class="btn btn-primary btn-lg btn-rounded">
                    <i class="fas fa-cart-plus me-2"></i> Add to Cart
                </button>
            </form>
            <!-- 
            <button class="btn btn-outline-dark btn-lg btn-rounded">
                <i class="fas fa-heart me-2"></i> Wishlist
            </button> 
            -->
        </div>

        <hr class="my-4">

        <div class="bg-light p-3 rounded">
            <h5 class="mb-3"><i class="fas fa-shield-alt me-2"></i>Why buy from us?</h5>
            <ul class="list-unstyled mb-0">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Instant Download</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Secure Payment</li>
                <li class="mb-0"><i class="fas fa-check text-success me-2"></i> 24/7 Support</li>
            </ul>
        </div>
    </div>
</div>

<!-- Related Products Section (Simple implementation: same category) -->
<?php
$relStmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? AND status = 'active' LIMIT 4");
$relStmt->execute([$product['category'], $id]);
$related = $relStmt->fetchAll();

if (count($related) > 0):
    ?>
    <div class="row mt-5">
        <h3 class="mb-4">Related Products</h3>
        <?php foreach ($related as $rel): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100">
                    <img src="<?php echo !empty($rel['image_path']) ? htmlspecialchars($rel['image_path']) : 'https://via.placeholder.com/300x200?text=No+Image'; ?>"
                        class="card-img-top" alt="Related" />
                    <div class="card-body">
                        <h5 class="card-title h6"><?php echo htmlspecialchars($rel['title']); ?></h5>
                        <p class="card-text text-success fw-bold">$<?php echo number_format($rel['price'], 2); ?></p>
                        <a href="product.php?id=<?php echo $rel['id']; ?>"
                            class="btn btn-sm btn-outline-primary stretched-link">View</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>