<?php
// insert.php - Tambah data pendaftaran (khusus admin)
session_start();
include 'koneksi.php';

// Cek session
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Cek role - hanya admin yang boleh akses
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = trim($_POST['nama']);
    $kelas  = $_POST['kelas'];
    $ekskul = $_POST['ekskul'];
    $status = $_POST['status'];

    if (empty($nama) || empty($kelas) || empty($ekskul)) {
        $pesan = "<p style='color:red;'>Semua field harus diisi!</p>";
    } else {
        $sql = "INSERT INTO tb_ekskul (nama, kelas, ekskul, status)
                VALUES ('$nama', '$kelas', '$ekskul', '$status')";
        mysqli_query($koneksi, $sql);
        $pesan = "<p style='color:green;'>Data berhasil ditambahkan! <a href='dashboard.php'>Lihat data</a></p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Data - Ekstrakurikuler</title>
<style>
  body { font-family: Arial, sans-serif; margin: 0; background: #f0f0f0; }
  .navbar { background: #4a90d9; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
  .navbar a { color: yellow; text-decoration: none; margin-left: 10px; font-size: 14px; }
  .container { padding: 20px; }
  .menu { margin-bottom: 15px; }
  .menu a { display: inline-block; padding: 7px 15px; background: #4a90d9; color: white; text-decoration: none; margin-right: 5px; font-size: 14px; }
  .menu a:hover { background: #357abd; }
  .menu a.aktif { background: #2c5f8a; }
  .box { background: white; padding: 20px; max-width: 450px; border: 1px solid #ccc; }
  h3 { margin-top: 0; }
  label { display: block; margin-top: 12px; font-size: 14px; }
  input, select { width: 100%; padding: 7px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; }
  button { margin-top: 15px; padding: 8px 20px; background: #4a90d9; color: white; border: none; cursor: pointer; font-size: 14px; }
  button:hover { background: #357abd; }
</style>
</head>
<body>

<div class="navbar">
  <span><b>Sistem Pendaftaran Ekstrakurikuler</b></span>
  <span>Halo, <b><?= htmlspecialchars($_SESSION['nama']) ?></b> [admin]
    <a href="logout.php">| Logout</a>
  </span>
</div>

<div class="container">
  <div class="menu">
    <a href="dashboard.php">Lihat Data</a>
    <a href="insert.php" class="aktif">Tambah Data</a>
    <a href="update.php">Update Data</a>
    <a href="delete.php">Hapus Data</a>
  </div>

  <div class="box">
    <h3>Tambah Data Pendaftaran</h3>
    <?= $pesan ?>
    <form method="POST">
      <label>Nama Siswa</label>
      <input type="text" name="nama" placeholder="Nama lengkap siswa">

      <label>Kelas</label>
      <select name="kelas">
        <option value="">-- Pilih Kelas --</option>
        <option>X-A</option><option>X-B</option>
        <option>XI-A</option><option>XI-B</option>
        <option>XII-A</option><option>XII-B</option>
      </select>

      <label>Ekstrakurikuler</label>
      <select name="ekskul">
        <option value="">-- Pilih Ekskul --</option>
        <option>Paskibra</option>
        <option>Basket</option>
        <option>Paduan Suara</option>
        <option>Robotik</option>
        <option>PMR</option>
      </select>

      <label>Status</label>
      <select name="status">
        <option>Aktif</option>
        <option>Nonaktif</option>
      </select>

      <button type="submit">Simpan Data</button>
    </form>
  </div>
</div>
</body>
</html>