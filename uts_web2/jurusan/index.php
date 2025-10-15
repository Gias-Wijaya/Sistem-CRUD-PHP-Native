<?php
include '../config/database.php';
include '../includes/header.php';

$result = $conn->query("SELECT * FROM jurusan WHERE deleted_at IS NULL ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Data Jurusan</h2>
  <a href="create.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Jurusan</a>
</div>

<table class="table table-hover table-bordered align-middle">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Nama Jurusan</th>
      <th>Dibuat</th>
      <th>Terakhir Diperbarui</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['nama'] ?></td>
      <td><?= $row['created_at'] ?></td>
      <td><?= $row['updated_at'] ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
          <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jurusan ini?')">
          <i class="bi bi-trash"></i> Hapus
        </a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php include '../includes/footer.php'; ?>
