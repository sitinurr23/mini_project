<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
include '../db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama_produk = $_POST['nama_produk'];
    $kategori    = $_POST['kategori'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];

    // jika upload gambar baru
    if ($_FILES['image']['name']) {
        $image = $_FILES['image']['name'];
        $target = "../images/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = $product['image']; // pakai gambar lama
    }

    $sql = "UPDATE products 
            SET nama_produk='$nama_produk', 
                kategori='$kategori', 
                harga='$harga', 
                stok='$stok', 
                deskripsi='$deskripsi', 
                image='$image'
            WHERE id=$id";
    mysqli_query($conn, $sql);

    header("Location: ../dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="navbar">
        <h1>Edit Produk</h1>
        <a href="../dashboard.php">Kembali</a>
    </div>

    <div class="container">
        <h2>Form Edit Produk</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" class="input-box" name="nama_produk" 
                   value="<?= $product['nama_produk']; ?>" required 
                   placeholder="Nama Produk">

            <input type="text" class="input-box" name="kategori" 
                   value="<?= $product['kategori']; ?>" required 
                   placeholder="Kategori">

            <input type="number" class="input-box" name="harga" 
                   value="<?= $product['harga']; ?>" required 
                   placeholder="Harga">

            <input type="number" class="input-box" name="stok" 
                   value="<?= $product['stok']; ?>" required 
                   placeholder="Stok">

            <textarea name="deskripsi" class="input-box" rows="4" 
                      placeholder="Deskripsi"><?= $product['deskripsi']; ?></textarea>

            <label for="image">Gambar Produk:</label><br><br>
            <input type="file" name="image" class="input-box"><br>
            <?php if($product['image']) : ?>
                <img src="../images/<?= $product['image']; ?>" width="120" style="margin-top:10px; border-radius:8px;"><br>
            <?php endif; ?>
            <br>

            <button type="submit" name="update" class="btn">Update</button>
            <a href="../dashboard.php" class="btn btn-danger">Batal</a>
        </form>
    </div>

    <div class="footer">
        &copy; <?= date("Y"); ?> Adidas Management System
    </div>
</body>
</html>
