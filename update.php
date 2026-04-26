<?php
// update.php - Update data pendaftaran (khusus admin)
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
if ($_SESSION['role'] != 'admin') { header("Location: dashboard.php"); exit; }

$pesan = "";
$edit  = null;

// Jika tombol Update diklik
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id     = $_POST['id'];
    $nama   = trim($_POST['nama']);
    $kelas  = $_POST['kelas'];
    $ekskul = $_POST['ekskul'];
    $status = $_POST['status'];

    if (empty($nama) || empty($kelas) || empty($ekskul)) {
        $pesan = "<p style='color:red;'>Semua field harus diisi!</p>";
    } else {
        $sql = "UPDATE tb_ekskul SET nama='$nama', kelas='$kelas', ekskul='$ekskul', status='$status'
                WHERE id=$id";
        mysqli_query($koneksi, $sql);
        $pesan = "<p style='color:green;'>Data berhasil diupdate!</p>";
    }
}

// Jika tombol Edit diklik (tampilkan form isi data)
if (isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $res  = mysqli_query($koneksi, "SELECT * FROM tb_ekskul WHERE id=$id");
    $edit = mysqli_fetch_assoc($res);
}

// Ambil semua data untuk tabel
$semua = mysqli_query($koneksi, "SELECT * FROM tb_ekskul ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Update Data - Ekstrakurikuler</title>
<style>
  body { font-family: Arial, sans-serif; margin: 0; background: #f0f0f0; }
  .navbar { background: #4a90d9; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
  .navbar a { color: yellow; text-decoration: none; margin-left: 10px; font-size: 14px; }
  .container { padding: 20px; }
  .menu { margin-bottom: 15px; }
  .menu a { display: inline-block; padding: 7px 15px; background: #4a90d9; color: white; text-decoration: none; margin-right: 5px; font-size: 14px; }
  .menu a:hover { background: #357abd; }
  .menu a.aktif { background: #2c5f8a; }
  .box { background: white; padding: 20px; max-width: 450px; border: 1px solid #ccc; margin-bottom: 20px; }
  h3 { margin-top: 0; }
  label { display: block; margin-top: 12px; font-size: 14px; }
  input, select { width: 100%; padding: 7px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; }
  button { margin-top: 15px; padding: 8px 20px; background: #f0ad4e; color: white; border: none; cursor: pointer; font-size: 14px; }
  button:hover { background: #d9931a; }
  table { width: 100%; border-collapse: collapse; background: white; }
  th { background: #4a90d9; color: white; padding: 9px; border: 1px solid #ccc; text-align: left; }
  td { padding: 9px; border: 1px solid #ccc; }
  tr:nth-child(even) { background: #f9f9f9; }
  .btn-edit { padding: 4px 12px; background: #f0ad4e; color: white; text-decoration: none; font-size: 13px; }
  .btn-edit:hover { background: #d9931a; }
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
    <a href="update.php" class="aktif">Update Data</a>
    <a href="delete.php">Hapus Data</a>
  </div>

  <?= $pesan ?>

  <!-- Form update (muncul jika klik Edit) -->
  <?php if ($edit): ?>
  <div class="box">
    <h3>Edit Data: <?= htmlspecialchars($edit['nama']) ?></h3>
    <form method="POST">
      <input type="hidden" name="id" value="<?= $edit['id'] ?>">

      <label>Nama Siswa</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($edit['nama']) ?>">

      <label>Kelas</label>
      <select name="kelas">
        <?php
        $kelas_list = ['X-A','X-B','XI-A','XI-B','XII-A','XII-B'];
        foreach ($kelas_list as $k):
        ?>
          <option <?= $edit['kelas']==$k ? 'selected' : '' ?>><?= $k ?></option>
        <?php endforeach; ?>
      </select>

      <label>Ekstrakurikuler</label>
      <select name="ekskul">
        <?php
        $ekskul_list = ['Paskibra','Basket','Paduan Suara','Robotik','PMR'];
        foreach ($ekskul_list as $e):
        ?>
          <option <?= $edit['ekskul']==$e ? 'selected' : '' ?>><?= $e ?></option>
        <?php endforeach; ?>
      </select>

      <label>Status</label>
      <select name="status">
        <option <?= $edit['status']=='Aktif' ? 'selected' : '' ?>>Aktif</option>
        <option <?= $edit['status']=='Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
      </select>

      <button type="submit" name="update">Update Data</button>
    </form>
  </div>
  <?php endif; ?>

  <!-- Tabel semua data dengan tombol Edit -->
  <h3>Pilih Data yang Akan Diupdate</h3>
  <table>
    <thead>
      <tr><th>No</th><th>Nama</th><th>Kelas</th><th>Ekskul</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = mysqli_fetch_assoc($semua)):
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= $row['kelas'] ?></td>
        <td><?= $row['ekskul'] ?></td>
        <td><?= $row['status'] ?></td>
        <td><a href="update.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
