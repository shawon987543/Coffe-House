<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch Orders
$stmt = $pdo->prepare("
    SELECT o.id as order_id, o.total_amount, o.created_at, o.transaction_id, p.title, p.image_path 
    FROM orders o 
    JOIN order_items oi ON o.id = oi.order_id 
    JOIN products p ON oi.product_id = p.id 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders_raw = $stmt->fetchAll();

// Group by Order ID
$orders = [];
foreach ($orders_raw as $row) {
    $orders[$row['order_id']]['details'] = [
        'amount' => $row['total_amount'],
        'date' => $row['created_at'],
        'txn' => $row['transaction_id']
    ];
    $orders[$row['order_id']]['items'][] = [
        'title' => $row['title'],
        'image' => $row['image_path']
    ];
}

require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h3 class="mb-4">My Orders</h3>
        <?php displayFlash(); ?>

        <?php if (empty($orders)): ?>
            <div class="alert alert-info">You haven't purchased anything yet. <a href="products.php">Start shopping!</a>
            </div>
        <?php else: ?>
            <div class="accordion" id="accordionOrders">
                <?php foreach ($orders as $oid => $data): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?php echo $oid; ?>">
                            <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse"
                                data-mdb-target="#collapse<?php echo $oid; ?>" aria-expanded="false"
                                aria-controls="collapse<?php echo $oid; ?>">
                                Order #<?php echo $oid; ?> - <?php echo date('M d, Y', strtotime($data['details']['date'])); ?>
                                - $<?php echo number_format($data['details']['amount'], 2); ?>
                            </button>
                        </h2>
                        <div id="collapse<?php echo $oid; ?>" class="accordion-collapse collapse"
                            aria-labelledby="heading<?php echo $oid; ?>" data-mdb-parent="#accordionOrders">
                            <div class="accordion-body">
                                <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($data['details']['txn']); ?></p>
                                <div class="list-group">
                                    <?php foreach ($data['items'] as $item): ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/50'; ?>"
                                                    class="rounded-circle me-3"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                                <?php echo htmlspecialchars($item['title']); ?>
                                            </div>
                                            <span class="badge bg-success rounded-pill">Confirmed</span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-3 text-end">
                                    <button class="btn btn-outline-dark btn-sm">Download Invoice</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>