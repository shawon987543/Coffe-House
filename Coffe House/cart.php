<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Handle Cart Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

    if ($action == 'add' && $product_id > 0) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        // For digital products, usually quantity 1 is enough, but let's allow incrementing
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        setFlash('success', 'Product added to cart!');
        redirect('cart.php');

    } elseif ($action == 'remove' && $product_id > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        setFlash('success', 'Product removed from cart.');
        redirect('cart.php');

    } elseif ($action == 'update') {
        // Handle bulk update if needed
        foreach ($_POST['qty'] as $pid => $qty) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                $_SESSION['cart'][$pid] = intval($qty);
            }
        }
        setFlash('success', 'Cart updated.');
        redirect('cart.php');
    }
}

// Fetch Cart Products
$cart_products = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    if (!empty($ids)) {
        $in = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
        $stmt->execute($ids);
        $cart_products = $stmt->fetchAll();
    }
}

require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h3 class="mb-4">Shopping Cart</h3>

        <?php displayFlash(); ?>

        <?php if (!empty($cart_products)): ?>
            <form action="cart.php" method="POST">
                <input type="hidden" name="action" value="update">

                <div class="card shadow-0 border mb-4">
                    <div class="card-body">
                        <?php foreach ($cart_products as $product):
                            $qty = $_SESSION['cart'][$product['id']];
                            $subtotal = $product['price'] * $qty;
                            $total_price += $subtotal;
                            ?>
                            <div class="row align-items-center mb-4 responsive-item-row">
                                <div class="col-md-2">
                                    <img src="<?php echo !empty($product['image_path']) ? htmlspecialchars($product['image_path']) : 'https://via.placeholder.com/100'; ?>"
                                        class="img-fluid rounded" alt="Product">
                                </div>
                                <div class="col-md-4">
                                    <h5 class="text-muted"><?php echo htmlspecialchars($product['title']); ?></h5>
                                    <span
                                        class="badge bg-secondary"><?php echo htmlspecialchars($product['category']); ?></span>
                                </div>
                                <div class="col-md-2">
                                    <!-- Mobile label for context -->
                                    <label class="d-md-none small text-muted mb-1">Quantity:</label>
                                    <div class="d-flex align-items-center">
                                        <input type="number" name="qty[<?php echo $product['id']; ?>]" class="form-control"
                                            value="<?php echo $qty; ?>" min="1" style="max-width: 80px;">
                                    </div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <!-- Mobile label for context -->
                                    <label class="d-md-none small text-muted mb-1 d-block text-start">Subtotal:</label>
                                    <h6 class="mb-0">$<?php echo number_format($subtotal, 2); ?></h6>
                                </div>
                                <div class="col-md-2 text-end">
                                    <!-- Remove Button -->
                                    <button form="remove-form-<?php echo $product['id']; ?>" type="submit"
                                        class="btn btn-link text-danger">
                                        Remove <i class="fas fa-trash ms-1"></i>
                                    </button>
                                </div>
                            </div>
                            <hr class="my-4" />
                        <?php endforeach; ?>

                        <div class="d-flex justify-content-between">
                            <a href="products.php" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>
                                Continue Shopping</a>
                            <button type="submit" class="btn btn-dark">Update Cart</button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Hidden Remove Forms -->
            <?php foreach ($cart_products as $product): ?>
                <form id="remove-form-<?php echo $product['id']; ?>" action="cart.php" method="POST" style="display:none;">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                </form>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="alert alert-info">Your cart is empty. <a href="products.php">Go Shopping</a></div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h5 class="mb-0">Summary</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                        Products
                        <span>$<?php echo number_format($total_price, 2); ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Shipping
                        <span>Starts at $0.00</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                        <div>
                            <strong>Total amount</strong>
                            <strong>
                                <p class="mb-0">(including VAT)</p>
                            </strong>
                        </div>
                        <span><strong>$<?php echo number_format($total_price, 2); ?></strong></span>
                    </li>
                </ul>

                <?php if (!empty($cart_products)): ?>
                    <a href="checkout.php" class="btn btn-primary btn-lg btn-block">
                        Go to checkout
                    </a>
                <?php else: ?>
                    <button class="btn btn-primary btn-lg btn-block" disabled>Go to checkout</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>