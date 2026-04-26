<?php
// dashboard.php - Halaman utama (semua user bisa akses)
session_start();
include 'koneksi.php';

// Cek session - kalau belum login, redirect ke login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];

// Ambil semua data ekstrakurikuler
$data = mysqli_query($koneksi, "SELECT * FROM tb_ekskul ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - Ekstrakurikuler</title>
<style>
  body { font-family: Arial, sans-serif; margin: 0; background: #f0f0f0; }
  .navbar { background: #4a90d9; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
  .navbar a { color: yellow; text-decoration: none; margin-left: 10px; font-size: 14px; }
  .navbar a:hover { text-decoration: underline; }
  .container { padding: 20px; }
  .menu { margin-bottom: 15px; }
  .menu a { display: inline-block; padding: 7px 15px; background: #4a90d9; color: white; text-decoration: none; margin-right: 5px; font-size: 14px; }
  .menu a:hover { background: #357abd; }
  .menu a.aktif { background: #2c5f8a; }
  h3 { margin-bottom: 10px; }
  table { width: 100%; border-collapse: collapse; background: white; }
  th { background: #4a90d9; color: white; padding: 9px; border: 1px solid #ccc; text-align: left; }
  td { padding: 9px; border: 1px solid #ccc; }
  tr:nth-child(even) { background: #f9f9f9; }
  .badge { padding: 2px 8px; border-radius: 3px; font-size: 12px; }
  .aktif-badge { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
  .nonaktif-badge { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
  .info { background: #d1ecf1; border: 1px solid #bee5eb; padding: 10px; margin-bottom: 15px; font-size: 14px; }
</style>
</head>
<body>

<div class="navbar">
  <span><b>Sistem Pendaftaran Ekstrakurikuler</b></span>
  <span>
    Halo, <b><?= htmlspecialchars($nama) ?></b>
    [<b><?= $role ?></b>]
    <a href="logout.php">| Logout</a>
  </span>
</div>

<div class="container">

  <!-- Menu navigasi -->
  <div class="menu">
    <a href="dashboard.php" class="aktif">Lihat Data</a>
    <?php if ($role == 'admin'): ?>
      <a href="insert.php">Tambah Data</a>
      <a href="update.php">Update Data</a>
      <a href="delete.php">Hapus Data</a>
    <?php endif; ?>
  </div>

  <?php if ($role == 'user'): ?>
    <div class="info">ℹ️ Anda login sebagai <b>User</b>. Anda hanya dapat melihat data pendaftaran.</div>
  <?php endif; ?>

  <h3>Data Pendaftaran Ekstrakurikuler</h3>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Ekstrakurikuler</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      if (mysqli_num_rows($data) == 0) {
          echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data.</td></tr>";
      }
      while ($row = mysqli_fetch_assoc($data)):
        $badge = $row['status'] == 'Aktif' ? 'aktif-badge' : 'nonaktif-badge';
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= $row['kelas'] ?></td>
        <td><?= $row['ekskul'] ?></td>
        <td><span class="badge <?= $badge ?>"><?= $row['status'] ?></span></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</div>
</body>
</html>