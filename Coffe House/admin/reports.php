<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Fetch statistics
$totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE payment_status = 'completed'")->fetchColumn() ?? 0;
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Coffee House Admin</title>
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
                    <h2 class="mb-0 fw-bold">Reports & Analytics</h2>
                    <p class="text-muted mb-0 small">View business insights and statistics</p>
                </div>
            </div>
            <button class="btn btn-primary">
                <i class="fas fa-download me-2"></i>Export Report
            </button>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Total Revenue</p>
                            <h3>$<?php echo number_format($totalRevenue, 2); ?></h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                            <i class="fas fa-dollar-sign text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Total Orders</p>
                            <h3><?php echo $totalOrders; ?></h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Products</p>
                            <h3><?php echo $totalProducts; ?></h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);">
                            <i class="fas fa-box text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Customers</p>
                            <h3><?php echo $totalUsers; ?></h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);">
                            <i class="fas fa-users text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">Revenue Overview</h5>
                    </div>
                    <div class="card-body text-center py-5">
                        <i class="fas fa-chart-line fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Revenue Chart</h5>
                        <p class="text-muted">Chart visualization coming soon</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">Top Products</h5>
                    </div>
                    <div class="card-body text-center py-5">
                        <i class="fas fa-chart-pie fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Product Stats</h5>
                        <p class="text-muted">Coming soon</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>

</html>