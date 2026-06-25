<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require 'config/koneksi.php';

$role      = $_SESSION['role'] ?? 'anggota';
$nama_user = $_SESSION['username'] ?? '';

// Hitung statistik
$total_anggota  = $koneksi->query("SELECT COUNT(*) as c FROM anggota WHERE status_keanggotaan='Aktif'")->fetch_assoc()['c'];
$total_kegiatan = $koneksi->query("SELECT COUNT(*) as c FROM kegiatan")->fetch_assoc()['c'];
$total_alat     = $koneksi->query("SELECT COUNT(*) as c FROM alat WHERE status='Tersedia'")->fetch_assoc()['c'];
$notif_belum    = $koneksi->query("SELECT COUNT(*) as c FROM notifikasi WHERE sudah_dibaca=0")->fetch_assoc()['c'];

$kegiatan_soon = $koneksi->query("
    SELECT nama_kegiatan, tanggal, lokasi, status,
           DATEDIFF(tanggal, CURDATE()) AS sisa_hari
    FROM kegiatan
    WHERE tanggal >= CURDATE()
    ORDER BY tanggal ASC LIMIT 5
");

$saldo_masuk  = $koneksi->query("SELECT SUM(jumlah) as t FROM keuangan WHERE jenis='Pemasukan'")->fetch_assoc()['t'] ?? 0;
$saldo_keluar = $koneksi->query("SELECT SUM(jumlah) as t FROM keuangan WHERE jenis='Pengeluaran'")->fetch_assoc()['t'] ?? 0;
$saldo        = $saldo_masuk - $saldo_keluar;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; }
  .navbar { background: #c0392b; }
  .navbar-brand, .nav-link { color: #fff !important; }
  .nav-link:hover { color: #ffe0e0 !important; }
  .stat-card { border: none; border-radius: 12px; }
  .stat-card .icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
  .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
  .badge-soon { background: #fff3cd; color: #856404; font-size: 11px; }
  .badge-hari-ini { background: #f8d7da; color: #842029; font-size: 11px; }
  .menu-item { text-decoration: none; color: inherit; display: block; padding: 14px; border: 1px solid #e9ecef; border-radius: 10px; text-align: center; transition: all 0.2s; }
  .menu-item:hover { border-color: #c0392b; color: #c0392b; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
  .menu-item i { font-size: 1.6rem; display: block; margin-bottom: 6px; }
  .menu-item span { font-size: 12px; font-weight: 500; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" style="padding-top:20px; padding-bottom:20px; min-height:140px;">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
      <img src="assets/img/logo-ksr.png" alt="Logo KSR" style="height:220px; width:auto; max-width:700px; object-fit:contain; margin-right:14px;">
      Sistem Informasi Manajemen KSR Polinela
    </a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <?php if ($notif_belum > 0): ?>
        <a href="notifikasi/index.php" class="text-white position-relative">
          <i class="bi bi-bell-fill"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size:10px;"><?= $notif_belum ?></span>
        </a>
      <?php endif; ?>
      <span class="text-white-50 small">Hai, <strong class="text-white"><?= htmlspecialchars($nama_user) ?></strong>
        <span class="badge bg-light text-danger ms-1"><?= $role ?></span>
      </span>
      <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card stat-card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="icon" style="background:#fdecea;"><i class="bi bi-people-fill text-danger"></i></div>
          <div><div class="small text-muted">Anggota Aktif</div><div class="fs-4 fw-bold"><?= $total_anggota ?></div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="icon" style="background:#e8f4fd;"><i class="bi bi-calendar-event text-primary"></i></div>
          <div><div class="small text-muted">Total Kegiatan</div><div class="fs-4 fw-bold"><?= $total_kegiatan ?></div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="icon" style="background:#e8f8f0;"><i class="bi bi-tools text-success"></i></div>
          <div><div class="small text-muted">Alat Tersedia</div><div class="fs-4 fw-bold"><?= $total_alat ?></div></div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stat-card p-3">
        <div class="d-flex align-items-center gap-3">
          <div class="icon" style="background:#e8f4fd;"><i class="bi bi-wallet2 text-primary"></i></div>
          <div><div class="small text-muted">Saldo KSR</div><div class="fs-5 fw-bold">Rp <?= number_format($saldo,0,',','.') ?></div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card p-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-grid me-2 text-danger"></i>Menu</h6>
        <div class="row g-2">
          <div class="col-4">
            <a href="anggota/index.php" class="menu-item">
              <i class="bi bi-people text-danger"></i>
              <span>Anggota</span>
            </a>
          </div>
          <div class="col-4">
            <a href="kegiatan/index.php" class="menu-item">
              <i class="bi bi-calendar-event text-primary"></i>
              <span>Kegiatan</span>
            </a>
          </div>
          <div class="col-4">
            <a href="partisipasi/index.php" class="menu-item">
              <i class="bi bi-person-check text-success"></i>
              <span>Absensi</span>
            </a>
          </div>
          <div class="col-4">
            <a href="alat/index.php" class="menu-item">
              <i class="bi bi-tools text-warning"></i>
              <span>Alat</span>
            </a>
          </div>
          <div class="col-4">
            <a href="keuangan/index.php" class="menu-item">
              <i class="bi bi-wallet2 text-info"></i>
              <span>Keuangan</span>
            </a>
          </div>
          <div class="col-4">
            <a href="notifikasi/index.php" class="menu-item position-relative">
              <i class="bi bi-bell text-danger"></i>
              <?php if ($notif_belum > 0): ?>
                <span class="position-absolute top-0 end-0 badge bg-danger" style="font-size:9px;"><?= $notif_belum ?></span>
              <?php endif; ?>
              <span>Notifikasi</span>
            </a>
          </div>
        </div>
        <hr>
        <div class="row g-2">
          <div class="col-6">
            <a href="pengurus/index.php" class="menu-item">
              <i class="bi bi-person-badge text-danger"></i>
              <span>Pengurus</span>
            </a>
          </div>
          <div class="col-6">
            <a href="public/profil.php" class="menu-item">
              <i class="bi bi-globe2 text-secondary"></i>
              <span>Halaman Publik</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card p-3">
        <h6 class="fw-bold mb-3"><i class="bi bi-calendar-check me-2 text-danger"></i>Kegiatan Akan Datang</h6>
        <?php if ($kegiatan_soon->num_rows === 0): ?>
          <p class="text-muted small text-center py-3">Belum ada kegiatan terjadwal.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
              <thead class="table-light">
                <tr><th>Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Countdown</th></tr>
              </thead>
              <tbody>
                <?php while ($kg = $kegiatan_soon->fetch_assoc()):
                  $sisa = (int)$kg['sisa_hari'];
                  $badge = $sisa === 0 ? '<span class="badge badge-hari-ini">Hari Ini!</span>' : "<span class='badge badge-soon'>H-{$sisa}</span>";
                ?>
                <tr>
                  <td class="fw-semibold"><?= htmlspecialchars($kg['nama_kegiatan']) ?></td>
                  <td><?= date('d/m/Y', strtotime($kg['tanggal'])) ?></td>
                  <td class="text-muted small"><?= htmlspecialchars($kg['lokasi'] ?? '-') ?></td>
                  <td><?= $badge ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
        <div class="mt-2 text-end">
          <a href="kegiatan/index.php" class="btn btn-sm btn-outline-danger">Lihat Semua →</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>