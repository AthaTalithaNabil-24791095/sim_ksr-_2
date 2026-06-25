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

// Auto-generate notifikasi untuk kegiatan yang mendekati deadline
// Trigger: H-60 (2 bulan), H-30 (1 bulan), H-10, H-7 (seminggu), H-3, H-2, H-1
$hari_ini = date('Y-m-d');
$trigger_hari = [60, 30, 10, 7, 3, 2, 1];

$kegiatan_deadline = $koneksi->query("
    SELECT id_kegiatan, nama_kegiatan, tanggal,
           DATEDIFF(tanggal, CURDATE()) AS sisa_hari
    FROM kegiatan
    WHERE status = 'Akan Datang'
    AND tanggal >= CURDATE()
    AND DATEDIFF(tanggal, CURDATE()) <= 60
");

function labelSisaHari($sisa) {
    if ($sisa >= 60) return "2 bulan";
    if ($sisa >= 30) return "1 bulan";
    if ($sisa >= 10) return "10 hari";
    if ($sisa >= 7)  return "1 minggu";
    return "{$sisa} hari";
}

while ($kg = $kegiatan_deadline->fetch_assoc()) {
    $sisa = (int)$kg['sisa_hari'];
    if (in_array($sisa, $trigger_hari)) {
        $label = labelSisaHari($sisa);
        $pesan = "Kegiatan \"{$kg['nama_kegiatan']}\" tinggal {$label} lagi! ({$kg['tanggal']})";

        $cek = $koneksi->prepare("SELECT id_notif FROM notifikasi WHERE id_kegiatan=? AND tanggal_notif=?");
        $cek->bind_param("is", $kg['id_kegiatan'], $hari_ini);
        $cek->execute();
        if ($cek->get_result()->num_rows === 0) {
            $ins = $koneksi->prepare("INSERT INTO notifikasi (id_kegiatan, pesan, tanggal_notif) VALUES (?,?,?)");
            $ins->bind_param("iss", $kg['id_kegiatan'], $pesan, $hari_ini);
            $ins->execute();
        }
    }
}

if (isset($_GET['baca_semua'])) {
    $koneksi->query("UPDATE notifikasi SET sudah_dibaca=1");
    header("Location: index.php");
    exit;
}

if (isset($_GET['baca'])) {
    $id = (int)$_GET['baca'];
    $stmt = $koneksi->prepare("UPDATE notifikasi SET sudah_dibaca=1 WHERE id_notif=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus']) && $role === 'admin') {
    $id = (int)$_GET['hapus'];
    $stmt = $koneksi->prepare("DELETE FROM notifikasi WHERE id_notif=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

$notif_list = $koneksi->query("
    SELECT n.*, k.nama_kegiatan, k.tanggal AS tgl_kegiatan
    FROM notifikasi n
    JOIN kegiatan k ON n.id_kegiatan = k.id_kegiatan
    ORDER BY n.sudah_dibaca ASC, n.tanggal_notif DESC
");

$belum_baca = $koneksi->query("SELECT COUNT(*) as total FROM notifikasi WHERE sudah_dibaca=0")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifikasi — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body{background:#f4f6f9;}
  .navbar{background:#c0392b;}
  .navbar-brand,.nav-link{color:#fff!important;}
  .notif-card{ border-radius:10px; border:none; margin-bottom:12px; transition: box-shadow 0.2s; }
  .notif-card:hover{ box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
  .notif-unread{ border-left: 4px solid #c0392b !important; background:#fff; }
  .notif-read{ border-left: 4px solid #dee2e6 !important; background:#f8f9fa; opacity:0.85; }
  .badge-urgent{ background:#f8d7da; color:#842029; }
  .badge-soon{ background:#fff3cd; color:#664d03; }
  .badge-far{ background:#d1ecf1; color:#0c5460; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" style="padding-top:20px; padding-bottom:20px; min-height:140px;">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="../index.php">
      <img src="../assets/img/logo-ksr.png" alt="Logo KSR" style="height:220px; width:auto; max-width:700px; object-fit:contain; margin-right:14px;">
      Sistem Informasi Manajemen KSR Polinela
    </a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-white-50 small">Hai, <strong class="text-white"><?= htmlspecialchars($nama_user) ?></strong></span>
      <a href="../logout.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4" style="max-width:720px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1">
        <i class="bi bi-bell me-2 text-danger"></i>Notifikasi
        <?php if ($belum_baca > 0): ?>
          <span class="badge bg-danger ms-1"><?= $belum_baca ?></span>
        <?php endif; ?>
      </h4>
      <small class="text-muted">Notifikasi deadline program kerja & kegiatan KSR</small>
    </div>
    <?php if ($belum_baca > 0): ?>
      <a href="?baca_semua=1" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-check-all me-1"></i>Tandai Semua Dibaca
      </a>
    <?php endif; ?>
  </div>

  <?php if ($notif_list->num_rows === 0): ?>
    <div class="card border-0 shadow-sm text-center py-5">
      <i class="bi bi-bell-slash text-muted" style="font-size:2.5rem;"></i>
      <p class="text-muted mt-3 mb-0">Tidak ada notifikasi saat ini.</p>
      <small class="text-muted">Notifikasi akan muncul otomatis H-2 bulan, H-1 bulan, H-10, H-7, H-3, H-2, dan H-1 sebelum kegiatan.</small>
    </div>
  <?php else: ?>
    <?php while ($n = $notif_list->fetch_assoc()):
      $sisa = (int)floor((strtotime($n['tgl_kegiatan']) - time()) / 86400);
      if ($sisa <= 3) {
        $badge_class = 'badge-urgent';
      } elseif ($sisa <= 10) {
        $badge_class = 'badge-soon';
      } else {
        $badge_class = 'badge-far';
      }
      $badge_text = $sisa <= 0 ? 'Hari Ini!' : (
        $sisa >= 60 ? '2 Bulan Lagi' : (
          $sisa >= 30 ? '1 Bulan Lagi' : "H-{$sisa}"
        )
      );
    ?>
    <div class="card notif-card <?= $n['sudah_dibaca'] ? 'notif-read' : 'notif-unread' ?> shadow-sm">
      <div class="card-body d-flex justify-content-between align-items-start gap-3">
        <div>
          <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-bell<?= $n['sudah_dibaca'] ? '' : '-fill' ?> text-danger"></i>
            <span class="fw-semibold"><?= htmlspecialchars($n['pesan']) ?></span>
          </div>
          <div class="d-flex gap-2 align-items-center">
            <span class="badge <?= $badge_class ?>"><?= $badge_text ?></span>
            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($n['tgl_kegiatan'])) ?></small>
            <small class="text-muted">· Dikirim: <?= date('d/m/Y', strtotime($n['tanggal_notif'])) ?></small>
          </div>
        </div>
        <div class="d-flex gap-1 flex-shrink-0">
          <?php if (!$n['sudah_dibaca']): ?>
            <a href="?baca=<?= $n['id_notif'] ?>" class="btn btn-sm btn-outline-success" title="Tandai dibaca">
              <i class="bi bi-check"></i>
            </a>
          <?php endif; ?>
          <?php if ($role === 'admin'): ?>
            <a href="?hapus=<?= $n['id_notif'] ?>" class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Hapus notifikasi ini?')" title="Hapus">
              <i class="bi bi-trash"></i>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  <?php endif; ?>

  <div class="mt-3">
    <a href="../index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard</a>
  </div>
</div>
</body>
</html>