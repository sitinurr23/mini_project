<?php
include '../db.php';

if (isset($_POST['submit'])) {
    $nama_produk = $_POST['nama_produk'];
    $kategori    = $_POST['kategori'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi']; 
    $image       = $_FILES['image']['name'];

    if ($image) {
        $target = "../images/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    
    $sql = "INSERT INTO products (nama_produk, kategori, harga, stok, deskripsi, image) 
            VALUES ('$nama_produk', '$kategori', '$harga', '$stok', '$deskripsi', '$image')";
    mysqli_query($conn, $sql);


    header("Location: ../dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="dashboard">
    <h2>Tambah Produk</h2>
    <form method="POST" action="" enctype="multipart/form-data" class="form-container">
        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" class="input-box" required><br><br>

        <label>Kategori:</label><br>
        <input type="text" name="kategori" class="input-box" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" class="input-box" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stok" class="input-box" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" rows="4" class="input-box" required></textarea><br><br>

        <label>Gambar:</label><br>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit" name="submit" class="btn">Simpan</button>
        <a href="../index.php" class="btn">Kembali</a>
    </form>
</div>

</body>
</html>
