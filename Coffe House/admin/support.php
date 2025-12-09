<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support - Coffee House Admin</title>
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
                    <h2 class="mb-0 fw-bold">Customer Support</h2>
                    <p class="text-muted mb-0 small">Manage customer inquiries and tickets</p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Open Tickets</p>
                            <h3>0</h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);">
                            <i class="fas fa-envelope-open text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">In Progress</p>
                            <h3>0</h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Resolved</p>
                            <h3>0</h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1">Avg Response</p>
                            <h3>0h</h3>
                        </div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);">
                            <i class="fas fa-tachometer-alt text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Support Tickets -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Support Tickets</h5>
            </div>
            <div class="card-body text-center py-5">
                <i class="fas fa-headset fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No support tickets</h5>
                <p class="text-muted">Customer support tickets will appear here</p>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>

</html>