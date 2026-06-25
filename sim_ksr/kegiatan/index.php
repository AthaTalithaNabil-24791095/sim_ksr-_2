<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';
$role = $_SESSION['role'] ?? 'anggota';

$data = $koneksi->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
if (!$data) {
    die("Query Error: " . $koneksi->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Kegiatan — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; }
  .navbar { background: #c0392b; }
  .navbar-brand, .nav-link { color: #fff !important; }
  .badge-akan { background: #fff3cd; color: #856404; }
  .badge-berlangsung { background: #d1ecf1; color: #0c5460; }
  .badge-selesai { background: #d4edda; color: #155724; }
  .badge-jenis { background: #e9ecef; color: #495057; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" style="padding-top:20px; padding-bottom:20px; min-height:140px;">
  <div class="container">
  <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
  <img src="../assets/img/logo-ksr.png"
 alt="Logo KSR" style="height:220px; width:auto; max-width:700px; object-fit:contain; margin-right:14px;">
  Sistem Informasi Manajemen KSR Polinela
</a>
    <a href="../logout.php" class="btn btn-sm btn-outline-light ms-auto">Logout</a>
  </div>
</nav>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-calendar-event me-2 text-danger"></i>Data Kegiatan KSR</h4>
    <?php if ($role === 'admin'): ?>
      <a href="tambah.php" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah Kegiatan</a>
    <?php endif; ?>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama Kegiatan</th>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th>Status</th>
            <?php if ($role === 'admin'): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if ($data->num_rows === 0): ?>
            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data kegiatan.</td></tr>
          <?php else: ?>
            <?php while ($row = $data->fetch_assoc()):
              $status_class = $row['status']==='Akan Datang' ? 'badge-akan' : ($row['status']==='Berlangsung' ? 'badge-berlangsung' : 'badge-selesai');
            ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($row['nama_kegiatan']) ?></td>
              <td><span class="badge badge-jenis"><?= htmlspecialchars($row['jenis_kegiatan']) ?></span></td>
              <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
              <td><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
              <td><span class="badge <?= $status_class ?>"><?= $row['status'] ?></span></td>
              <?php if ($role === 'admin'): ?>
              <td>
                <a href="edit.php?id=<?= $row['id_kegiatan'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <a href="hapus.php?id=<?= $row['id_kegiatan'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kegiatan ini?')"><i class="bi bi-trash"></i></a>
              </td>
              <?php endif; ?>
            </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="mt-3">
    <a href="../index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard</a>
  </div>
</div>
</body>
</html>