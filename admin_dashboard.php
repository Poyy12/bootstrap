<?php
session_start();
if (!isset($_SESSION['session_username'])) {
    header('Location: login.php');
    exit;
}
include 'db.php'; // Pastikan file db.php terhubung dengan database

// Tambah Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Proses file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/"; // Folder tempat menyimpan file
        $fileName = basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . uniqid() . "_" . $fileName; // Tambahkan uniqid untuk menghindari duplikasi nama

        // Periksa ekstensi file
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            // Pindahkan file ke folder uploads
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                // Simpan data produk ke database
                $query = $conn->prepare("INSERT INTO products (name, price, description, image_url) VALUES (?, ?, ?, ?)");
                $query->bind_param("sdss", $name, $price, $description, $targetFilePath);
                $query->execute();

                header("Location: admin.php");
                exit;
            } else {
                echo "Gagal mengunggah file.";
            }
        } else {
            echo "Format file tidak didukung.";
        }
    } else {
        echo "Harap pilih gambar untuk diunggah.";
    }
}

// Hapus Produk
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $query = $conn->prepare("DELETE FROM products WHERE id = ?");
    $query->bind_param("i", $delete_id);
    $query->execute();
    header("Location: admin.php");
}

// Ambil semua produk
$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <h3 class="navbar-brand">Hallo <?= htmlspecialchars($_SESSION['session_username']) ?></h3>
            <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h1 class="text-center">Kelola Produk</h1>

        <!-- Form Tambah Produk -->
        <div class="card my-4">
            <div class="card-header bg-primary text-white">Tambah Produk</div>
            <div class="card-body">
                <form method="POST" action="admin.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga Produk</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Produk</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Gambar</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-primary" name="add_product">Tambah Produk</button>
                </form>
            </div>
        </div>

        <!-- Daftar Produk -->
        <div class="card my-4">
            <div class="card-header bg-primary text-white">Daftar Produk</div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $products->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td>Rp<?= number_format($row['price'], 0, ',', '.') ?></td>
                            <td><?= $row['description'] ?></td>
                            <td><img src="<?= $row['image_url'] ?>" alt="<?= $row['name'] ?>" width="50"></td>
                            <td>
                                <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="admin.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="container mt-5">
        
        
    </div>
</body>
</html>
