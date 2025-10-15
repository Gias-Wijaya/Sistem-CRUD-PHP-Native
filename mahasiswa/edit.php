<?php
include '../config/database.php';
include '../includes/header.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM mahasiswa WHERE id=$id")->fetch_assoc();
$jurusan = $conn->query("SELECT * FROM jurusan WHERE deleted_at IS NULL");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $jurusan_id = $_POST['jurusan_id'];
  $umur = $_POST['umur'];
  $updated_at = date('Y-m-d H:i:s');

  $conn->query("UPDATE mahasiswa SET 
    nama='$nama', 
    jurusan_id='$jurusan_id', 
    umur='$umur',
    updated_at='$updated_at'
    WHERE id=$id");

  header('Location: index.php');
}
?>

<div class="card shadow-sm">
  <div class="card-body">
    <h3 class="mb-4 text-center">Edit Data Mahasiswa</h3>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Mahasiswa</label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Jurusan</label>
        <select name="jurusan_id" class="form-select" required>
          <option value="">-- Pilih Jurusan --</option>
          <?php while ($j = $jurusan->fetch_assoc()): ?>
            <option value="<?= $j['id'] ?>" <?= $j['id'] == $data['jurusan_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($j['nama']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Umur</label>
        <input type="number" name="umur" class="form-control" value="<?= htmlspecialchars($data['umur']) ?>" required>
      </div>

      <div class="d-flex justify-content-end">
        <a href="index.php" class="btn btn-secondary me-2"><i class="bi bi-arrow-left"></i> Kembali</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
