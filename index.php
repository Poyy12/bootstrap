<?php
require_once 'db.php';
session_start();

// Get search and filter parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'name_asc';

// Build query
$sql = "SELECT * FROM products WHERE 1=1";
if ($search) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
}
if ($category) {
    $sql .= " AND category = ?";
}

// Add sorting
switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    case 'name_desc':
        $sql .= " ORDER BY name DESC";
        break;
    default:
        $sql .= " ORDER BY name ASC";
}

$stmt = $conn->prepare($sql);
if ($search && $category) {
    $search = "%$search%";
    $stmt->bind_param("sss", $search, $search, $category);
} elseif ($search) {
    $search = "%$search%";
    $stmt->bind_param("ss", $search, $search);
} elseif ($category) {
    $stmt->bind_param("s", $category);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 200px;
            object-fit: contain;
        }
        .product-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary fw-bold">PC Store</h1>
            <div>
                <a href="cart.php" class="btn btn-success me-2">
                    <i class="bi bi-cart"></i> Cart (<span id="cart-count">0</span>)
                </a>
                <a href="login.php" class="btn btn-outline-primary">Login for admin</a>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="row mb-4">
            <div class="col-md-8">
                <form method="GET" action="index.php" class="d-flex gap-2">
                    <input type="text" class="form-control" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
                    <select name="category" class="form-select w-auto">
                        <option value="">All Categories</option>
                        <option value="Desktop" <?= $category === 'Desktop' ? 'selected' : '' ?>>Desktop</option>
                        <option value="Laptop" <?= $category === 'Laptop' ? 'selected' : '' ?>>Laptop</option>
                        <option value="Components" <?= $category === 'Components' ? 'selected' : '' ?>>Components</option>
                    </select>
                    <select name="sort" class="form-select w-auto">
                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
                        <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price (Low-High)</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price (High-Low)</option>
                    </select>
                    <button class="btn btn-primary" type="submit">Search</button>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php while ($product = $result->fetch_assoc()): ?>
                <div class="col">
                    <div class="card h-100 product-card">
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-muted"><?= substr(htmlspecialchars($product['description']), 0, 100) ?>...</p>
                            <h6 class="text-primary mb-3">Rp<?= number_format($product['price'], 0, ',', '.') ?></h6>
                            <div class="d-flex justify-content-between">
                                <a href="detail.php?id=<?= $product['id'] ?>" class="btn btn-outline-secondary">Detail</a>
                                <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-primary">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/cart.js"></script>
</body>
</html>
