<?php
// delete.php - Hapus data pendaftaran (khusus admin)
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
if ($_SESSION['role'] != 'admin') { header("Location: dashboard.php"); exit; }

$pesan = "";

// Proses hapus jika ada id di URL
if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; // cast ke integer untuk keamanan
    mysqli_query($koneksi, "DELETE FROM tb_ekskul WHERE id=$id");
    $pesan = "<p style='color:green;'>Data berhasil dihapus!</p>";
}

// Ambil semua data
$semua = mysqli_query($koneksi, "SELECT * FROM tb_ekskul ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Data - Ekstrakurikuler</title>
<style>
  body { font-family: Arial, sans-serif; margin: 0; background: #f0f0f0; }
  .navbar { background: #4a90d9; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
  .navbar a { color: yellow; text-decoration: none; margin-left: 10px; font-size: 14px; }
  .container { padding: 20px; }
  .menu { margin-bottom: 15px; }
  .menu a { display: inline-block; padding: 7px 15px; background: #4a90d9; color: white; text-decoration: none; margin-right: 5px; font-size: 14px; }
  .menu a:hover { background: #357abd; }
  .menu a.aktif { background: #2c5f8a; }
  h3 { margin-top: 0; }
  table { width: 100%; border-collapse: collapse; background: white; }
  th { background: #4a90d9; color: white; padding: 9px; border: 1px solid #ccc; text-align: left; }
  td { padding: 9px; border: 1px solid #ccc; }
  tr:nth-child(even) { background: #f9f9f9; }
  .btn-hapus { padding: 4px 12px; background: #d9534f; color: white; text-decoration: none; font-size: 13px; }
  .btn-hapus:hover { background: #b52b27; }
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
    <a href="insert.php">Tambah Data</a>
    <a href="update.php">Update Data</a>
    <a href="delete.php" class="aktif">Hapus Data</a>
  </div>

  <?= $pesan ?>

  <h3>Hapus Data Pendaftaran</h3>
  <table>
    <thead>
      <tr><th>No</th><th>Nama</th><th>Kelas</th><th>Ekskul</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      if (mysqli_num_rows($semua) == 0) {
          echo "<tr><td colspan='6' style='text-align:center;'>Tidak ada data.</td></tr>";
      }
      while ($row = mysqli_fetch_assoc($semua)):
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= $row['kelas'] ?></td>
        <td><?= $row['ekskul'] ?></td>
        <td><?= $row['status'] ?></td>
        <td>
          <a href="delete.php?id=<?= $row['id'] ?>"
             class="btn-hapus"
             onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
