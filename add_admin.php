<?php
require_once 'db.php'; // Pastikan file koneksi database Anda benar

// Tentukan username dan password untuk admin baru
$username = 'admin'; // Ganti sesuai kebutuhan
$password = 'admin123'; // Ganti sesuai kebutuhan

// Hash password sebelum menyimpannya
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Periksa apakah username sudah ada
    $checkSql = "SELECT * FROM admins WHERE username = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param('s', $username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        echo "Username sudah ada. Pilih username lain.";
    } else {
        // Tambahkan admin baru
        $sql = "INSERT INTO admins (username, password) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $username, $hashedPassword);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "Admin berhasil ditambahkan dengan username: {$username}";
        } else {
            echo "Gagal menambahkan admin. Coba lagi.";
        }
    }
} catch (Exception $e) {
    echo "Terjadi kesalahan: " . $e->getMessage();
}
?>
