<?php
include 'db.php'; // Pastikan file ini sudah ada dan terkoneksi dengan database

// Ambil data produk berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "Produk tidak ditemukan.";
        exit;
    }
}

// Update produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $currentImage = $_POST['current_image']; // Gambar saat ini

    // Proses file upload jika ada file baru
    $image_url = $currentImage;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . uniqid() . "_" . $fileName;

        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                // Hapus gambar lama jika ada gambar baru
                if (file_exists($currentImage) && $image_url !== $currentImage) {
                    unlink($currentImage); // Hapus file lama
                }
                $image_url = $targetFilePath;
            } else {
                echo "Gagal mengunggah file.";
                exit;
            }
        } else {
            echo "Format file tidak didukung.";
            exit;
        }
    }

    // Update data produk ke database
    $query = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, image_url = ? WHERE id = ?");
    $query->bind_param("sdssi", $name, $price, $description, $image_url, $id);
    $query->execute();

    header("Location: admin.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Edit Produk</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h1 class="text-center">Edit Produk</h1>

        <!-- Form Edit Produk -->
        <div class="card my-4">
            <div class="card-header bg-primary text-white">Form Edit Produk</div>
            <div class="card-body">
                <form method="POST" action="edit_product.php?id=<?= $id ?>" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= $product['name'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga Produk</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?= $product['price'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Produk</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= $product['description'] ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Gambar Baru (Opsional)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="form-text text-muted">Gambar saat ini:</small>
                        <img src="<?= $product['image_url'] ?>" alt="<?= $product['name'] ?>" width="100" class="d-block mt-2">
                        <input type="hidden" name="current_image" value="<?= $product['image_url'] ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" name="update_product">Simpan Perubahan</button>
                    <a href="admin.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
