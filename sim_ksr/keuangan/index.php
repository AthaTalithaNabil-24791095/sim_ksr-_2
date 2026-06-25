<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$role      = $_SESSION['role'] ?? 'anggota';
$nama_user = $_SESSION['username'] ?? '';

$total_masuk  = $koneksi->query("SELECT SUM(jumlah) as total FROM keuangan WHERE jenis='Pemasukan'")->fetch_assoc()['total'] ?? 0;
$total_keluar = $koneksi->query("SELECT SUM(jumlah) as total FROM keuangan WHERE jenis='Pengeluaran'")->fetch_assoc()['total'] ?? 0;
$saldo        = $total_masuk - $total_keluar;

$data = $koneksi->query("
    SELECT k.*, u.username AS dicatat_oleh_nama, kg.nama_kegiatan
    FROM keuangan k
    JOIN users u ON k.dicatat_oleh = u.id_user
    LEFT JOIN kegiatan kg ON k.id_kegiatan = kg.id_kegiatan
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
<title>Keuangan — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; }
  .navbar { background: #c0392b; }
  .navbar-brand, .nav-link { color: #fff !important; }
  .card-saldo { border-radius: 12px; border: none; }
  .saldo-masuk  { background: linear-gradient(135deg,#27ae60,#1e8449); color:#fff; }
  .saldo-keluar { background: linear-gradient(135deg,#e74c3c,#c0392b); color:#fff; }
  .saldo-total  { background: linear-gradient(135deg,#2980b9,#1a5276); color:#fff; }
  .badge-masuk   { background:#d4edda; color:#155724; }
  .badge-keluar  { background:#f8d7da; color:#721c24; }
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
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-white-50 small">Hai, <strong class="text-white"><?= htmlspecialchars($nama_user) ?></strong></span>
      <a href="../logout.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">Keuangan KSR</h4>
      <small class="text-muted"><i class="bi bi-lock-fill me-1"></i>Hanya dapat diakses oleh anggota yang login</small>
    </div>
    <?php if ($role === 'admin'): ?>
      <a href="tambah.php" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah Transaksi</a>
    <?php endif; ?>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card card-saldo saldo-masuk p-3">
        <div class="small opacity-75 mb-1"><i class="bi bi-arrow-down-circle me-1"></i>Total Pemasukan</div>
        <div class="fs-4 fw-bold">Rp <?= number_format($total_masuk, 0, ',', '.') ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-saldo saldo-keluar p-3">
        <div class="small opacity-75 mb-1"><i class="bi bi-arrow-up-circle me-1"></i>Total Pengeluaran</div>
        <div class="fs-4 fw-bold">Rp <?= number_format($total_keluar, 0, ',', '.') ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-saldo saldo-total p-3">
        <div class="small opacity-75 mb-1"><i class="bi bi-wallet2 me-1"></i>Saldo Sekarang</div>
        <div class="fs-4 fw-bold">Rp <?= number_format($saldo, 0, ',', '.') ?></div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Kegiatan</th>
            <th>Dicatat Oleh</th>
            <?php if ($role === 'admin'): ?>
              <th>Aksi</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if ($data->num_rows === 0): ?>
            <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada catatan keuangan.</td></tr>
          <?php else: ?>
            <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
              <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
              <td>
                <span class="badge <?= $row['jenis'] === 'Pemasukan' ? 'badge-masuk' : 'badge-keluar' ?>">
                  <?= $row['jenis'] ?>
                </span>
              </td>
              <td class="fw-bold <?= $row['jenis'] === 'Pemasukan' ? 'text-success' : 'text-danger' ?>">
                <?= $row['jenis'] === 'Pengeluaran' ? '-' : '+' ?> Rp <?= number_format($row['jumlah'], 0, ',', '.') ?>
              </td>
              <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['nama_kegiatan'] ?? '-') ?></td>
              <td><?= htmlspecialchars($row['dicatat_oleh_nama']) ?></td>
              <?php if ($role === 'admin'): ?>
              <td>
                <a href="hapus.php?id=<?= $row['id_keuangan'] ?>" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Hapus transaksi ini?')">
                  <i class="bi bi-trash"></i>
                </a>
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