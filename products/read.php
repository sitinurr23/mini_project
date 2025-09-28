<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
include '../db.php';

if (!isset($_GET['id'])) {
    echo "Produk tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Produk tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .detail-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 500px;
            margin: 40px auto;
            text-align: center;
        }
        .detail-card img {
            width: 220px;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .detail-card p {
            margin: 10px 0;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="detail-card">
        <h2>Detail Produk</h2>
        <img src="../images/<?= htmlspecialchars($row['image']); ?>" 
             alt="<?= htmlspecialchars($row['nama_produk']); ?>">
        
        <p><strong>Nama:</strong> <?= htmlspecialchars($row['nama_produk']); ?></p>
        <p><strong>Kategori:</strong> <?= htmlspecialchars($row['kategori']); ?></p>
        <p><strong>Harga:</strong> Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
        <p><strong>Stok:</strong> <?= $row['stok']; ?></p>
        <p><strong>Deskripsi:</strong><br> <?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>

        <a href="../dashboard.php" class="btn">⬅ Kembali</a>
    </div>
</body>
</html>
