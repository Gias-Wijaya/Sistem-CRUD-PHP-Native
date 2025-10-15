<?php
include 'config/database.php';
include 'includes/header.php';

// Hitung jumlah mahasiswa
$mhs = $conn->query("SELECT COUNT(*) as total FROM mahasiswa WHERE deleted_at IS NULL");
$total_mhs = $mhs->fetch_assoc()['total'];

// Hitung jumlah jurusan
$jur = $conn->query("SELECT COUNT(*) as total FROM jurusan WHERE deleted_at IS NULL");
$total_jur = $jur->fetch_assoc()['total'];
?>

<div class="container py-5">
  <h2 class="text-center mb-4 fw-bold">Dashboard</h2>
  <p class="text-center text-muted mb-5">Selamat datang di Sistem CRUD Mahasiswa & Jurusan (Bootstrap 5)</p>

  <div class="row justify-content-center">
    <div class="col-md-4 mb-3">
      <div class="card shadow-sm border-0 text-center bg-primary text-white">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-people-fill fs-3"></i></h5>
          <h3 class="fw-bold"><?= $total_mhs ?></h3>
          <p class="mb-0">Jumlah Mahasiswa</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card shadow-sm border-0 text-center bg-success text-white">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-book-half fs-3"></i></h5>
          <h3 class="fw-bold"><?= $total_jur ?></h3>
          <p class="mb-0">Jumlah Jurusan</p>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <a href="mahasiswa/index.php" class="btn btn-outline-primary me-2"><i class="bi bi-person-lines-fill"></i> Kelola Mahasiswa</a>
    <a href="jurusan/index.php" class="btn btn-outline-success"><i class="bi bi-journal-text"></i> Kelola Jurusan</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
