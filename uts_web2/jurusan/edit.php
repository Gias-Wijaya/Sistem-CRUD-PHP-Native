<?php
include '../config/database.php';
include '../includes/header.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM jurusan WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $updated_at = date('Y-m-d H:i:s');
  $conn->query("UPDATE jurusan SET nama='$nama', updated_at='$updated_at' WHERE id=$id");
  header('Location: index.php');
}
?>

<div class="card shadow-sm">
  <div class="card-body">
    <h3 class="mb-4">Edit Data Jurusan</h3>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nama Jurusan</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
      </div>

      <button type="submit" class="btn btn-primary">Update</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
