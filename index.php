<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Produk</h2>
<a href="tambah_produk.php">+ Tambah Produk</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; while ($d = mysqli_fetch_array($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d['nama_produk'] ?></td>
        <td>Rp <?= number_format($d['harga']) ?></td>
        <td><?= $d['stok'] ?></td>
        <td>
            <img src="upload/<?= $d['gambar'] ?>" width="80">
        </td>
        <td>
            <a href="edit_produk.php?id=<?= $d['id'] ?>">Edit</a>
            <a href="hapus_produk.php?id=<?= $d['id'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
