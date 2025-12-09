<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$message = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>Settings saved successfully!
        <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
    </div>';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Coffee House Admin</title>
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
                    <h2 class="mb-0 fw-bold">Settings</h2>
                    <p class="text-muted mb-0 small">Manage your store settings</p>
                </div>
            </div>
        </div>

        <?php echo $message; ?>

        <div class="row">
            <!-- General Settings -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">General Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label">Store Name</label>
                                <input type="text" class="form-control" value="Coffee House"
                                    placeholder="Enter store name">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Store Email</label>
                                <input type="email" class="form-control" value="hello@coffeehouse.com"
                                    placeholder="Enter email">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Store Phone</label>
                                <input type="tel" class="form-control" value="+1 (555) 123-4567"
                                    placeholder="Enter phone">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Store Address</label>
                                <textarea class="form-control" rows="3"
                                    placeholder="Enter address">123 Coffee Street, Brewing District, NY 10012</textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Currency</label>
                                <select class="form-select">
                                    <option selected>USD ($)</option>
                                    <option>EUR (€)</option>
                                    <option>GBP (£)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4 mb-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary text-start">
                                <i class="fas fa-database me-2"></i>Backup Database
                            </button>
                            <button class="btn btn-outline-primary text-start">
                                <i class="fas fa-trash me-2"></i>Clear Cache
                            </button>
                            <button class="btn btn-outline-primary text-start">
                                <i class="fas fa-sync me-2"></i>Sync Products
                            </button>
                            <button class="btn btn-outline-danger text-start">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold">System Info</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Version:</strong> 1.0.0</p>
                        <p class="mb-2"><strong>PHP:</strong> <?php echo phpversion(); ?></p>
                        <p class="mb-0"><strong>Database:</strong> MySQL</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>

</html>