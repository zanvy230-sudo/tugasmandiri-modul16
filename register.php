<?php
// register.php
include 'koneksi.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $kelas    = $_POST['kelas'];

    if (empty($nama) || empty($username) || empty($password) || empty($kelas)) {
        $pesan = "<p style='color:red;'>Semua field harus diisi!</p>";
    } else {
        // Cek username sudah ada
        $cek = mysqli_query($koneksi, "SELECT id FROM tb_user WHERE username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            $pesan = "<p style='color:red;'>Username sudah digunakan!</p>";
        } else {
            $pass_md5 = md5($password);
            $sql = "INSERT INTO tb_user (nama, username, password, kelas, role)
                    VALUES ('$nama', '$username', '$pass_md5', '$kelas', 'user')";
            mysqli_query($koneksi, $sql);
            $pesan = "<p style='color:green;'>Registrasi berhasil! Silakan <a href='login.php'>login</a>.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register - Ekstrakurikuler</title>
<style>
  body { font-family: Arial, sans-serif; background: #f0f0f0; margin: 0; padding: 20px; }
  .box { background: white; padding: 25px; max-width: 380px; margin: 60px auto; border: 1px solid #ccc; }
  h2 { background: #4a90d9; color: white; padding: 10px; margin: -25px -25px 20px -25px; }
  label { display: block; margin-top: 10px; font-size: 14px; }
  input, select { width: 100%; padding: 7px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; }
  button { margin-top: 15px; width: 100%; padding: 9px; background: #4a90d9; color: white; border: none; cursor: pointer; font-size: 15px; }
  button:hover { background: #357abd; }
  .link { text-align: center; margin-top: 12px; font-size: 13px; }
</style>
</head>
<body>
<div class="box">
  <h2>Register Akun</h2>
  <?= $pesan ?>
  <form method="POST">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" placeholder="Nama lengkap">

    <label>Username</label>
    <input type="text" name="username" placeholder="Buat username">

    <label>Password</label>
    <input type="password" name="password" placeholder="Password">

    <label>Kelas</label>
    <select name="kelas">
      <option value="">-- Pilih Kelas --</option>
      <option>X-A</option><option>X-B</option>
      <option>XI-A</option><option>XI-B</option>
      <option>XII-A</option><option>XII-B</option>
    </select>

    <button type="submit">Daftar</button>
  </form>
  <div class="link">Sudah punya akun? <a href="login.php">Login di sini</a></div>
</div>
</body>
</html>