<?php
include '../config/database.php';
include '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $created_at = date('Y-m-d H:i:s');
  $conn->query("INSERT INTO jurusan (nama, created_at) VALUES ('$nama', '$created_at')");
  header('Location: index.php');
}
?>

<div class="card shadow-sm">
  <div class="card-body">
    <h3 class="mb-4">Tambah Jurusan</h3>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama Jurusan</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama jurusan..." required>
      </div>

      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
