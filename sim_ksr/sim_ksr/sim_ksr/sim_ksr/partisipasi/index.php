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

$data = $koneksi->query("
    SELECT p.id_partisipasi, a.nama AS nama_anggota, k.nama_kegiatan, k.tanggal,
           p.peran, p.status_hadir, p.catatan
    FROM partisipasi p
    JOIN anggota a ON p.id_anggota = a.id_anggota
    JOIN kegiatan k ON p.id_kegiatan = k.id_kegiatan
    ORDER BY k.tanggal DESC
");
if (!$data) {
    die("Query Error: " . $koneksi->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Partisipasi — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; }
  .navbar { background: #c0392b; }
  .navbar-brand, .nav-link { color: #fff !important; }
  .badge-hadir { background: #d4edda; color: #155724; }
  .badge-tidak { background: #f8d7da; color: #721c24; }
  .badge-izin { background: #fff3cd; color: #856404; }
  .badge-panitia { background: #cfe2ff; color: #084298; }
  .badge-peserta { background: #e9ecef; color: #495057; }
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
    <h4 class="fw-bold mb-0"><i class="bi bi-person-check me-2 text-danger"></i>Partisipasi & Absensi</h4>
    <?php if ($role === 'admin'): ?>
      <a href="tambah.php" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah Partisipasi</a>
    <?php endif; ?>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama Anggota</th>
            <th>Kegiatan</th>
            <th>Tanggal</th>
            <th>Peran</th>
            <th>Status Hadir</th>
            <th>Catatan</th>
            <?php if ($role === 'admin'): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if ($data->num_rows === 0): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data partisipasi. Pastikan data anggota & kegiatan sudah diisi dulu.</td></tr>
          <?php else: ?>
            <?php while ($row = $data->fetch_assoc()):
              $hadir_class = $row['status_hadir']==='Hadir' ? 'badge-hadir' : ($row['status_hadir']==='Izin' ? 'badge-izin' : 'badge-tidak');
              $peran_class = $row['peran']==='Panitia' ? 'badge-panitia' : 'badge-peserta';
            ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($row['nama_anggota']) ?></td>
              <td><?= htmlspecialchars($row['nama_kegiatan']) ?></td>
              <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
              <td><span class="badge <?= $peran_class ?>"><?= $row['peran'] ?></span></td>
              <td><span class="badge <?= $hadir_class ?>"><?= $row['status_hadir'] ?></span></td>
              <td class="text-muted small"><?= htmlspecialchars($row['catatan'] ?? '-') ?></td>
              <?php if ($role === 'admin'): ?>
              <td>
                <a href="edit.php?id=<?= $row['id_partisipasi'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <a href="hapus.php?id=<?= $row['id_partisipasi'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')"><i class="bi bi-trash"></i></a>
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