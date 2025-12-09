<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('index.php');
}

$message = '';

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $title = trim($_POST['title']);
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    // File Uploads
    $image_path = '';

    // Upload Image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imgDir = '../uploads/images/';
        if (!is_dir($imgDir)) {
            mkdir($imgDir, 0777, true);
        }
        $imgName = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $imgDir . $imgName)) {
            $image_path = 'uploads/images/' . $imgName;
        }
    }

    if (!empty($title) && !empty($price)) {
        $stmt = $pdo->prepare("INSERT INTO products (title, description, price, category, image_path) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $price, $category, $image_path])) {
            $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>Product added successfully!
                <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
            </div>';
        } else {
            $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>Error adding product.
                <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
            </div>';
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>Product deleted successfully!
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>';
    }
}

// Search and Filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category_filter) {
    $query .= " AND category = ?";
    $params[] = $category_filter;
}

$query .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$catStmt = $pdo->query("SELECT DISTINCT category FROM products");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Coffee House</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        .stats-card {
            border-left: 4px solid;
            transition: transform 0.2s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .action-btn {
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            transform: scale(1.05);
        }

        .search-box {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            transition: border-color 0.3s ease;
        }

        .search-box:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .badge-status {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }
    </style>
</head>

<body class="bg-light">

    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <button id="sidebarToggle" class="btn btn-dark shadow-0 me-3 d-md-none">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h2 class="mb-0 fw-bold"
                        style="background: linear-gradient(135deg, #4e73df 0%, #36b9cc 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        Product Management</h2>
                    <p class="text-muted mb-0 small">Manage your coffee products inventory</p>
                </div>
            </div>
            <button class="btn btn-primary shadow-sm" data-mdb-toggle="modal" data-mdb-target="#addProductModal">
                <i class="fas fa-plus me-2"></i>Add New Product
            </button>
        </div>

        <?php echo $message; ?>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card stats-card shadow-sm" style="border-left-color: #1976d2;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Total Products</p>
                                <h3 class="mb-0 fw-bold"><?php echo count($products); ?></h3>
                            </div>
                            <div class="bg-light rounded-circle p-3">
                                <i class="fas fa-box fa-2x" style="color: #1976d2;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stats-card shadow-sm" style="border-left-color: #28a745;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Active Products</p>
                                <h3 class="mb-0 fw-bold">
                                    <?php echo count(array_filter($products, fn($p) => $p['status'] == 'active')); ?>
                                </h3>
                            </div>
                            <div class="bg-light rounded-circle p-3">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stats-card shadow-sm" style="border-left-color: #7c4dff;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1 small">Categories</p>
                                <h3 class="mb-0 fw-bold"><?php echo count($categories); ?></h3>
                            </div>
                            <div class="bg-light rounded-circle p-3">
                                <i class="fas fa-tags fa-2x" style="color: #7c4dff;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control search-box border-start-0"
                                placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $cat == $category_filter ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Products List</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4">Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($products) > 0): ?>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td class="px-4">
                                            <img src="<?php echo !empty($p['image_path']) ? '../' . $p['image_path'] : 'https://via.placeholder.com/50'; ?>"
                                                class="product-img shadow-sm" alt="Product" />
                                        </td>
                                        <td>
                                            <p class="fw-bold mb-0"><?php echo htmlspecialchars($p['title']); ?></p>
                                            <small
                                                class="text-muted"><?php echo htmlspecialchars(substr($p['description'], 0, 50)); ?>...</small>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-secondary"><?php echo htmlspecialchars($p['category']); ?></span>
                                        </td>
                                        <td>
                                            <span
                                                class="fw-bold text-success">$<?php echo number_format($p['price'], 2); ?></span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-status <?php echo $p['status'] == 'active' ? 'bg-success' : 'bg-warning'; ?>">
                                                <?php echo ucfirst($p['status']); ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="edit_product.php?id=<?php echo $p['id']; ?>"
                                                class="btn btn-sm btn-primary action-btn me-2" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger action-btn"
                                                onclick="return confirm('Are you sure you want to delete this product?')"
                                                title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No products found</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);">
                    <h5 class="modal-title text-white" id="addProductModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Add New Product
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Product Title *</label>
                                <input type="text" name="title" class="form-control" required
                                    placeholder="e.g., Ethiopian Blend" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Category *</label>
                                <select name="category" class="form-select">
                                    <option value="Beans">Coffee Beans</option>
                                    <option value="Drinks">Drinks</option>
                                    <option value="Bakery">Bakery</option>
                                    <option value="Equipment">Equipment</option>
                                    <option value="Bottled">Bottled</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Price ($) *</label>
                            <input type="number" step="0.01" name="price" class="form-control" required
                                placeholder="0.00" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                placeholder="Enter product description..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Product Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" />
                            <small class="text-muted">Recommended: 800x800px, max 2MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" name="add_product" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Product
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