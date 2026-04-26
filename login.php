<?php
// login.php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);

    $sql  = "SELECT * FROM tb_user WHERE username='$username' AND password='$password'";
    $hasil = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($hasil) == 1) {
        $data = mysqli_fetch_assoc($hasil);
        $_SESSION['user']  = $data['username'];
        $_SESSION['nama']  = $data['nama'];
        $_SESSION['role']  = $data['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $pesan = "<p style='color:red;'>Username atau password salah!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Ekstrakurikuler</title>
<style>
  body { font-family: Arial, sans-serif; background: #f0f0f0; margin: 0; padding: 20px; }
  .box { background: white; padding: 25px; max-width: 360px; margin: 80px auto; border: 1px solid #ccc; }
  h2 { background: #4a90d9; color: white; padding: 10px; margin: -25px -25px 20px -25px; }
  label { display: block; margin-top: 10px; font-size: 14px; }
  input { width: 100%; padding: 7px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; }
  button { margin-top: 15px; width: 100%; padding: 9px; background: #4a90d9; color: white; border: none; cursor: pointer; font-size: 15px; }
  button:hover { background: #357abd; }
  .link { text-align: center; margin-top: 12px; font-size: 13px; }
</style>
</head>
<body>
<div class="box">
  <h2>Login Ekstrakurikuler</h2>
  <?= $pesan ?>
  <form method="POST">
    <label>Username</label>
    <input type="text" name="username" placeholder="Masukkan username">

    <label>Password</label>
    <input type="password" name="password" placeholder="Masukkan password">

    <button type="submit">Login</button>
  </form>
  <div class="link">Belum punya akun? <a href="register.php">Daftar di sini</a></div>
</div>
</body>
</html>