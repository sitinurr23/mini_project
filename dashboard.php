<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// query default
$sql = "SELECT * FROM products";

// cek kalau ada pencarian
if (isset($_GET['search']) && $_GET['search'] != '') {
    $keyword = $_GET['search'];
    $sql = "SELECT * FROM products 
            WHERE nama_produk LIKE '%$keyword%' 
               OR kategori LIKE '%$keyword%'";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <h1>Dashboard</h1>
    <div>
        <span>👋 Halo, <?= $_SESSION['username']; ?></span>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Wrapper Dashboard -->
<div class="dashboard">
    <h2>Kelola Produk</h2>

    <!-- 🔍 Form Search -->
    <form method="GET" action="">
        <input type="text" name="search" class="input-box" placeholder="Cari produk..." 
               value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
        <button type="submit" class="btn">Search</button>
        <a href="products/create.php" class="btn">Tambah Produk</a>
    </form>
    <br>

    <!-- Table Produk -->
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['stok']; ?></td>
                <td>
                    <?php if($row['image']) : ?>
                        <img src="images/<?= $row['image']; ?>" width="80">
                    <?php else : ?>
                        (Tidak ada gambar)
                    <?php endif; ?>
                </td>
               <td>
  <div class="action-buttons">
      <a href="products/update.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
      <a href="products/delete.php?id=<?= $row['id']; ?>" 
         onclick="return confirm('Yakin hapus?')" 
         class="btn btn-danger">Hapus</a>
      <a href="products/read.php?id=<?= $row['id']; ?>" class="btn">Read</a>
  </div>
</td>


            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Footer -->
<div class="footer">
    &copy; <?= date("Y"); ?> Adidas Management System
</div>

</body>
</html>
