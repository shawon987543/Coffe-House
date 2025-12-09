<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';

// Create coupons table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS coupons (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) UNIQUE NOT NULL,
        discount_type ENUM('percentage', 'fixed') DEFAULT 'percentage',
        discount_value DECIMAL(10,2) NOT NULL,
        min_purchase DECIMAL(10,2) DEFAULT 0,
        max_uses INT DEFAULT NULL,
        used_count INT DEFAULT 0,
        expires_at DATETIME DEFAULT NULL,
        is_active BOOLEAN DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    // Table already exists
}

// Handle Add Coupon
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_coupon'])) {
    $code = strtoupper(trim($_POST['code']));
    $discount_type = $_POST['discount_type'];
    $discount_value = $_POST['discount_value'];
    $min_purchase = $_POST['min_purchase'] ?? 0;
    $max_uses = !empty($_POST['max_uses']) ? $_POST['max_uses'] : NULL;
    $expires_at = !empty($_POST['expires_at']) ? $_POST['expires_at'] : NULL;

    if (!empty($code) && !empty($discount_value)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO coupons (code, discount_type, discount_value, min_purchase, max_uses, expires_at) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$code, $discount_type, $discount_value, $min_purchase, $max_uses, $expires_at])) {
                $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Coupon created successfully!
                    <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
                </div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>Error: Coupon code already exists!
                <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
            </div>';
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM coupons WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>Coupon deleted successfully!
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>';
    }
}

// Fetch Coupons
$stmt = $pdo->query("SELECT * FROM coupons ORDER BY id DESC");
$coupons = $stmt->fetchAll();

$activeCoupons = count(array_filter($coupons, fn($c) => $c['is_active']));
$totalRedemptions = array_sum(array_column($coupons, 'used_count'));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coupons - Coffee House Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <button id="sidebarToggle" class="btn btn-dark shadow-0 me-3 d-md-none">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h2 class="mb-0 fw-bold">Coupon Management</h2>
                    <p class="text-muted mb-0 small">Create and manage discount coupons</p>
                </div>
            </div>
            <button class="btn btn-primary" data-mdb-toggle="modal" data-mdb-target="#addCouponModal">
                <i class="fas fa-plus me-2"></i>Create Coupon
            </button>
        </div>

        <?php echo $message; ?>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Active Coupons</p>
                            <h3><?php echo $activeCoupons; ?></h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                            <i class="fas fa-tags text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Total Redemptions</p>
                            <h3><?php echo $totalRedemptions; ?></h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                            <i class="fas fa-ticket-alt text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Total Coupons</p>
                            <h3><?php echo count($coupons); ?></h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);">
                            <i class="fas fa-receipt text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coupons Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">All Coupons</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($coupons) > 0): ?>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Code</th>
                                    <th>Discount</th>
                                    <th>Min Purchase</th>
                                    <th>Uses</th>
                                    <th>Expires</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($coupons as $coupon): ?>
                                    <tr>
                                        <td class="px-4">
                                            <span
                                                class="badge bg-secondary"><?php echo htmlspecialchars($coupon['code']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($coupon['discount_type'] == 'percentage'): ?>
                                                <strong><?php echo $coupon['discount_value']; ?>%</strong> OFF
                                            <?php else: ?>
                                                <strong>$<?php echo number_format($coupon['discount_value'], 2); ?></strong> OFF
                                            <?php endif; ?>
                                        </td>
                                        <td>$<?php echo number_format($coupon['min_purchase'], 2); ?></td>
                                        <td>
                                            <?php echo $coupon['used_count']; ?> /
                                            <?php echo $coupon['max_uses'] ?? '∞'; ?>
                                        </td>
                                        <td>
                                            <?php echo $coupon['expires_at'] ? date('M d, Y', strtotime($coupon['expires_at'])) : 'Never'; ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge <?php echo $coupon['is_active'] ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo $coupon['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="?delete=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this coupon?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No coupons created yet</h5>
                        <p class="text-muted mb-4">Create your first coupon to offer discounts to customers</p>
                        <button class="btn btn-primary" data-mdb-toggle="modal" data-mdb-target="#addCouponModal">
                            <i class="fas fa-plus me-2"></i>Create Your First Coupon
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Coupon Modal -->
    <div class="modal fade" id="addCouponModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-plus-circle me-2"></i>Create New Coupon
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Coupon Code *</label>
                            <input type="text" name="code" class="form-control" required placeholder="e.g., SAVE20"
                                style="text-transform: uppercase;">
                            <small class="text-muted">Letters and numbers only, will be converted to uppercase</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Discount Type *</label>
                                <select name="discount_type" class="form-select" required>
                                    <option value="percentage">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount ($)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Discount Value *</label>
                                <input type="number" step="0.01" name="discount_value" class="form-control" required
                                    placeholder="10">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Minimum Purchase ($)</label>
                            <input type="number" step="0.01" name="min_purchase" class="form-control"
                                placeholder="0.00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Maximum Uses</label>
                            <input type="number" name="max_uses" class="form-control"
                                placeholder="Leave empty for unlimited">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Expiration Date</label>
                            <input type="datetime-local" name="expires_at" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" name="add_coupon" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Create Coupon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>

</html>