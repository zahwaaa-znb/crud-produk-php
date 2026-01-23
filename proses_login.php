<?php
session_start();
include 'koneksi.php';

$user = $_POST['username'];
$pass = md5($_POST['password']);

$query = mysqli_query($koneksi,
"SELECT * FROM user WHERE username='$user' AND password='$pass'");

$cek = mysqli_num_rows($query);

if ($cek > 0) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $user;
    header("location:index.php");
} else {
    echo "<script>alert('Login gagal');location='login.php';</script>";
}
?>
