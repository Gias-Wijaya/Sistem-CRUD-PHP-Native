<?php
include '../config/database.php';
include '../includes/header.php';

$jurusan = $conn->query("SELECT * FROM jurusan WHERE deleted_at IS NULL");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $jurusan_id = $_POST['jurusan_id'];
  $umur = $_POST['umur'];
  $conn->query("INSERT INTO mahasiswa (nama, jurusan_id, umur) VALUES ('$nama','$jurusan_id','$umur')");
  header('Location: index.php');
}
?>

<div class="card">
  <div class="card-body">
    <h3 class="mb-3">Tambah Mahasiswa</h3>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan_id" class="form-select">
          <?php while ($j = $jurusan->fetch_assoc()): ?>
            <option value="<?= $j['id'] ?>"><?= $j['nama'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Umur</label>
        <input type="number" name="umur" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
