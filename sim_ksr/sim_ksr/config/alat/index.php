<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';
$role = $_SESSION['role'] ?? 'anggota';

$data = $koneksi->query("
    SELECT a.*, ag.nama AS nama_peminjam
    FROM alat a
    LEFT JOIN anggota ag ON a.id_anggota_pemegang = ag.id_anggota
    ORDER BY a.nama_alat ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Alat — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; }
  .navbar { background: #c0392b; }
  .navbar-brand, .nav-link { color: #fff !important; }
  .badge-tersedia { background: #d4edda; color: #155724; }
  .badge-dipinjam { background: #f8d7da; color: #721c24; }
  .badge-baik { background: #d1ecf1; color: #0c5460; }
  .badge-rusak { background: #f8d7da; color: #721c24; }
  .badge-perbaikan { background: #fff3cd; color: #856404; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" style="padding-top:20px; padding-bottom:20px; min-height:140px;">
  <div class="container">
   <a class="navbar-brand fw-bold d-flex align-items-center" href="../index.php">
  <img src="../assets/img/logo-ksr.png" alt="Logo KSR" style="height:220px; width:auto; max-width:700px; object-fit:contain; margin-right:14px;">
  Sistem Informasi Manajemen KSR Polinela
</a>
    <a href="../logout.php" class="btn btn-sm btn-outline-light ms-auto">Logout</a>
  </div>
</nav>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-tools me-2 text-danger"></i>Data Alat KSR</h4>
    <?php if ($role === 'admin'): ?>
      <a href="tambah.php" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah Alat</a>
    <?php endif; ?>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama Alat</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th>Pemegang</th>
            <?php if ($role === 'admin'): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if ($data->num_rows === 0): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data alat.</td></tr>
          <?php else: ?>
            <?php while ($row = $data->fetch_assoc()):
              $kondisi_class = $row['kondisi'] === 'Baik' ? 'badge-baik' : ($row['kondisi'] === 'Rusak' ? 'badge-rusak' : 'badge-perbaikan');
            ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($row['nama_alat']) ?></td>
              <td><?= htmlspecialchars($row['kategori'] ?? '-') ?></td>
              <td><?= $row['jumlah'] ?></td>
              <td><span class="badge <?= $kondisi_class ?>"><?= $row['kondisi'] ?></span></td>
              <td>
                <span class="badge <?= $row['status']==='Tersedia' ? 'badge-tersedia' : 'badge-dipinjam' ?>">
                  <?= $row['status'] ?>
                </span>
              </td>
              <td><?= htmlspecialchars($row['nama_peminjam'] ?? '-') ?></td>
              <?php if ($role === 'admin'): ?>
              <td>
                <a href="edit.php?id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <a href="hapus.php?id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus alat ini?')"><i class="bi bi-trash"></i></a>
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