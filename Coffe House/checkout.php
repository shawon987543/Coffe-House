<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    setFlash('warning', 'Please login to checkout.');
    redirect('login.php?redirect=checkout.php');
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    redirect('cart.php');
}

// Calculate Total
$total_price = 0;
$ids = array_keys($_SESSION['cart']);
$cart_items = [];

if (!empty($ids)) {
    $in = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['id']];
        $total_price += $p['price'] * $qty;
        $cart_items[] = ['product' => $p, 'qty' => $qty];
    }
}

// Handle Order Placement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $payment_method = $_POST['payment_method']; // stripe, paypal, razorpay

    // Simulate Payment Processing (Success)
    // In real app, integrate API here

    try {
        $pdo->beginTransaction();

        // 1. Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_status, transaction_id) VALUES (?, ?, 'completed', ?)");
        $txn_id = 'TXN-' . strtoupper(uniqid());
        $stmt->execute([$_SESSION['user_id'], $total_price, $txn_id]);
        $order_id = $pdo->lastInsertId();

        // 2. Create Order Items
        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, price) VALUES (?, ?, ?)");
        foreach ($cart_items as $item) {
            // For digital, we might just store 1 row per qty or 1 row total. 
            // Schema has no QTY column in order_items, usually digital is qty 1.
            // If user bought 2 copies, we insert 2 rows or should have added qty col.
            // Let's loop qty.
            for ($i = 0; $i < $item['qty']; $i++) {
                $itemStmt->execute([$order_id, $item['product']['id'], $item['product']['price']]);
            }
        }

        $pdo->commit();

        // Clear Cart
        unset($_SESSION['cart']);

        setFlash('success', 'Order placed successfully! Transaction ID: ' . $txn_id);
        redirect('orders.php');

    } catch (Exception $e) {
        $pdo->rollBack();
        setFlash('error', 'Order failed: ' . $e->getMessage());
    }
}

require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h5 class="mb-0">Billing & Payment</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <!-- User Info (Read Only) -->
                    <div class="row mb-4">
                        <div class="col">
                            <div class="form-outline">
                                <input type="text" id="form6Example1" class="form-control"
                                    value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" readonly />
                                <label class="form-label" for="form6Example1">Name</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4" />

                    <h5 class="mb-4">Payment Method</h5>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal"
                            checked />
                        <label class="form-check-label" for="paypal">
                            PayPal <i class="fab fa-paypal ms-2 text-primary"></i>
                        </label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe" />
                        <label class="form-check-label" for="stripe">
                            Credit Card (Stripe) <i class="fab fa-cc-stripe ms-2 text-info"></i>
                        </label>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="radio" name="payment_method" id="razorpay"
                            value="razorpay" />
                        <label class="form-check-label" for="razorpay">
                            Razorpay <i class="fas fa-money-bill-wave ms-2 text-success"></i>
                        </label>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> This is a demo. Payment will be simulated as "Success".
                    </div>

                    <button class="btn btn-primary btn-lg btn-block" type="submit" name="place_order">
                        Place Order ($<?php echo number_format($total_price, 2); ?>)
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($cart_items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                            <div>
                                <?php echo htmlspecialchars($item['product']['title']); ?>
                                <small class="text-muted d-block">x <?php echo $item['qty']; ?></small>
                            </div>
                            <span>$<?php echo number_format($item['product']['price'] * $item['qty'], 2); ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li
                        class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3 mt-3">
                        <div>
                            <strong>Total amount</strong>
                        </div>
                        <span><strong>$<?php echo number_format($total_price, 2); ?></strong></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>