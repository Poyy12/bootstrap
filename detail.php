<?php
include 'db.php';

// Ambil data produk berdasarkan ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die('Produk tidak ditemukan.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - <?= $product['name'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .container {
            flex: 1; /* Membuat konten utama mengisi sisa ruang */
        }

        footer {
            background-color: #212529; /* Warna footer */
            color: #fff; /* Warna teks footer */
            padding: 10px 0;
            text-align: center;
            position: relative;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center"><?= $product['name'] ?></h1>
        <div class="row mt-4">
            <div class="col-md-6">
                <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" class="img-fluid rounded">
            </div>
            <div class="container mt-5">
                <p><?= htmlspecialchars($product['description']) ?></p>
                <p>Harga: Rp<?= number_format($product['price'], 0, ',', '.') ?></p>
                <a href="checkout.php?product_id=<?= $product['id'] ?>" class="btn btn-primary">Checkout</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 PC Store. All rights reserved.</p>
    </footer>
</body>
</html>

