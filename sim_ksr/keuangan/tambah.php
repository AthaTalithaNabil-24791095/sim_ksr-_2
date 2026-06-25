<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal     = $_POST['tanggal'] ?? '';
    $jenis       = $_POST['jenis'] ?? '';
    $jumlah      = $_POST['jumlah'] ?? 0;
    $keterangan  = $_POST['keterangan'] ?? '';
    $id_kegiatan = !empty($_POST['id_kegiatan']) ? (int)$_POST['id_kegiatan'] : null;
    $dicatat_oleh = (int)$_SESSION['id_user'];

    if (empty($tanggal) || empty($jenis) || empty($jumlah)) {
        $error = 'Tanggal, jenis, dan jumlah wajib diisi!';
    } else {
        $stmt = $koneksi->prepare(
            "INSERT INTO keuangan (tanggal, jenis, jumlah, keterangan, id_kegiatan, dicatat_oleh)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssdsii", $tanggal, $jenis, $jumlah, $keterangan, $id_kegiatan, $dicatat_oleh);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
}

$kegiatan_list = $koneksi->query("SELECT id_kegiatan, nama_kegiatan FROM kegiatan ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Transaksi — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>body { background:#f4f6f9; } .navbar{background:#c0392b;} .navbar-brand,.nav-link{color:#fff!important;}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" style="padding-top:20px; padding-bottom:20px; min-height:140px;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.php"><i class="bi bi-heart-pulse me-2"></i>SIM KSR</a>
    <div class="ms-auto">
      <a href="../logout.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4"><i class="bi bi-plus-circle me-2 text-danger"></i>Tambah Transaksi Keuangan</h5>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
          <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
          <select name="jenis" class="form-select" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="Pemasukan">Pemasukan</option>
            <option value="Pengeluaran">Pengeluaran</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jumlah (Rp) <span class="text-danger">*</span></label>
          <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 150000" min="0" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Keterangan</label>
          <input type="text" name="keterangan" class="form-control" placeholder="Keterangan transaksi">
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Kegiatan Terkait <span class="text-muted">(opsional)</span></label>
          <select name="id_kegiatan" class="form-select">
            <option value="">-- Tidak ada --</option>
            <?php while ($kg = $kegiatan_list->fetch_assoc()): ?>
              <option value="<?= $kg['id_kegiatan'] ?>"><?= htmlspecialchars($kg['nama_kegiatan']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-danger flex-fill"><i class="bi bi-save me-1"></i>Simpan</button>
          <a href="index.php" class="btn btn-outline-secondary flex-fill">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>