<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Produk</h2>

<form action="update_produk.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $d['id'] ?>">

    Nama Produk <br>
    <input type="text" name="nama_produk" value="<?= $d['nama_produk'] ?>"><br><br>

    Harga <br>
    <input type="number" name="harga" value="<?= $d['harga'] ?>"><br><br>

    Stok <br>
    <input type="number" name="stok" value="<?= $d['stok'] ?>"><br><br>

    Gambar Baru <br>
    <input type="file" name="gambar"><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

</body>
</html>
