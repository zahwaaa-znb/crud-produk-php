<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['login'])) {
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="col-md-4 mx-auto">
    <div class="card shadow">
      <div class="card-body">
        <h4 class="text-center">Login</h4>

        <form method="POST" action="proses_login.php">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>

          <label>Password</label>
          <input type="password" name="password" class="form-control" required>

          <button class="btn btn-primary w-100 mt-3">Login</button>
        </form>

      </div>
    </div>
  </div>
</div>

</body>
</html>

