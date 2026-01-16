<!DOCTYPE html>
<html>
<head>
    <title>Tambah produk </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Produk</h2>

<form action="simpan_produk.php" method="post" enctype="multipart/form-data">
    Nama Produk <br>
    <input type="text" name="nama_produk" required><br><br>

    Harga <br>
    <input type="number" name="harga" required><br><br>

    Stok <br>
    <input type="number" name="stok" required><br><br>

    Gambar <br>
    <input type="file" name="gambar" required><br><br>

    <button type="submit">Simpan Produk</button>
</form>

</body>
</html>
