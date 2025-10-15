<?php
include '../config/database.php';
include '../includes/header.php';

$result = $conn->query("SELECT m.*, j.nama AS jurusan_nama 
    FROM mahasiswa m LEFT JOIN jurusan j ON m.jurusan_id = j.id 
    WHERE m.deleted_at IS NULL ORDER BY m.id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Data Mahasiswa</h2>
  <a href="create.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
</div>

<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th><th>Nama</th><th>Jurusan</th><th>Umur</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['nama'] ?></td>
      <td><?= $row['jurusan_nama'] ?: '-' ?></td>
      <td><?= $row['umur'] ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php include '../includes/footer.php'; ?>
