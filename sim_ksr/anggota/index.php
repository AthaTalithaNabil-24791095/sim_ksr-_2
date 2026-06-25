<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';
$role = $_SESSION['role'] ?? 'anggota';

$data = $koneksi->query("SELECT * FROM anggota ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Anggota — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; }
  .navbar { background: #c0392b; }
  .navbar-brand, .nav-link { color: #fff !important; }
  .badge-aktif { background: #d4edda; color: #155724; }
  .badge-nonaktif { background: #f8d7da; color: #721c24; }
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
    <h4 class="fw-bold mb-0"><i class="bi bi-people me-2 text-danger"></i>Data Anggota KSR</h4>
    <?php if ($role === 'admin'): ?>
      <a href="tambah.php" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah Anggota</a>
    <?php endif; ?>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama</th>
            <th>NIM</th>
            <th>No HP</th>
            <th>Divisi</th>
            <th>Status</th>
            <th>Tgl Gabung</th>
            <?php if ($role === 'admin'): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if ($data->num_rows === 0): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data anggota.</td></tr>
          <?php else: ?>
            <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['nim']) ?></td>
              <td><?= htmlspecialchars($row['no_hp'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['divisi'] ?? '-') ?></td>
              <td>
                <span class="badge <?= $row['status_keanggotaan']==='Aktif' ? 'badge-aktif' : 'badge-nonaktif' ?>">
                  <?= $row['status_keanggotaan'] ?>
                </span>
              </td>
              <td><?= date('d/m/Y', strtotime($row['tanggal_gabung'])) ?></td>
              <?php if ($role === 'admin'): ?>
              <td>
                <a href="edit.php?id=<?= $row['id_anggota'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <a href="hapus.php?id=<?= $row['id_anggota'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus anggota ini?')"><i class="bi bi-trash"></i></a>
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