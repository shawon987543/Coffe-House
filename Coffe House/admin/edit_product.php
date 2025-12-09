<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('index.php');
}

$id = $_GET['id'] ?? null;
if (!$id) {
    redirect('products.php');
}

// Fetch Product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    // Default to existing image
    $image_path = $product['image_path'];

    // Handle New Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imgDir = '../uploads/images/';
        $imgName = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $imgDir . $imgName)) {
            $image_path = 'uploads/images/' . $imgName;
        }
    }

    if (!empty($title) && !empty($price)) {
        $stmt = $pdo->prepare("UPDATE products SET title=?, description=?, price=?, category=?, image_path=? WHERE id=?");
        if ($stmt->execute([$title, $description, $price, $category, $image_path, $id])) {
            $message = '<div class="alert alert-success">Product updated successfully!</div>';
            // Refresh product data
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
        } else {
            $message = '<div class="alert alert-danger">Error updating product.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Coffee House</title>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.css" rel="stylesheet" />
    <style>
        .admin-sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            width: 250px;
            background-color: #333;
            color: #fff;
        }

        .admin-content {
            margin-left: 250px;
            padding: 20px;
        }

        .admin-sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 1.1rem;
            color: #ccc;
            display: block;
        }

        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            color: #fff;
            background-color: #555;
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .admin-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body class="bg-light">

    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Product</h2>
            <a href="products.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Products
            </a>
        </div>

        <?php echo $message; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control"
                            value="<?php echo htmlspecialchars($product['title']); ?>" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="Beans" <?php echo $product['category'] == 'Beans' ? 'selected' : ''; ?>>Beans
                            </option>
                            <option value="Drinks" <?php echo $product['category'] == 'Drinks' ? 'selected' : ''; ?>>
                                Drinks</option>
                            <option value="Bakery" <?php echo $product['category'] == 'Bakery' ? 'selected' : ''; ?>>
                                Bakery</option>
                            <option value="Equipment" <?php echo $product['category'] == 'Equipment' ? 'selected' : ''; ?>>Equipment</option>
                            <option value="Bottled" <?php echo $product['category'] == 'Bottled' ? 'selected' : ''; ?>>
                                Bottled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control"
                            value="<?php echo htmlspecialchars($product['price']); ?>" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"
                            rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        <?php if (!empty($product['image_path'])): ?>
                            <img src="../<?php echo $product['image_path']; ?>" style="width: 100px; height: auto;"
                                class="rounded mb-2">
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*" />
                        <small class="text-muted">Leave blank to keep existing image</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Product</button>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
</body>

</html>