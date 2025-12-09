<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Search and Filter Logic
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$query = "SELECT * FROM products WHERE status = 'active'";
$params = [];

if ($search) {
    $query .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get unique categories for filter
$catStmt = $pdo->query("SELECT DISTINCT category FROM products WHERE status = 'active'");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

?>

<!-- Search & Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-6">
                <div class="form-outline">
                    <input type="text" name="search" id="search" class="form-control"
                        value="<?php echo htmlspecialchars($search); ?>" />
                    <label class="form-label" for="search">Search Products...</label>
                </div>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $cat == $category ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Products Grid -->
<div class="row">
    <?php if (count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-6 mb-4">
                <div class="card h-100 hover-shadow">
                    <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                        <img src="<?php echo !empty($product['image_path']) ? htmlspecialchars($product['image_path']) : 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=500&q=80'; ?>"
                            class="img-fluid rounded-top" alt="<?php echo htmlspecialchars($product['title']); ?>"
                            style="object-fit: cover; height: 200px; width: 100%;" />
                        <a href="product.php?id=<?php echo $product['id']; ?>">
                            <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                        </a>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h5>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary"><?php echo htmlspecialchars($product['category']); ?></span>
                            <h6 class="mb-0 text-success fw-bold">$<?php echo number_format($product['price'], 2); ?></h6>
                        </div>
                        <p class="card-text text-truncate mb-4 text-muted">
                            <?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?>
                        </p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-rounded mt-auto">View
                            Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <h3>No products found.</h3>
            <p class="text-muted">Try adjusting your search or filters.</p>
            <a href="products.php" class="btn btn-outline-primary">Clear Filters</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>