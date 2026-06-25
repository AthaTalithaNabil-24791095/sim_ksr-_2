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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota  = (int)$_POST['id_anggota'];
    $id_kegiatan = (int)$_POST['id_kegiatan'];
    $peran       = $_POST['peran'];
    $status_hadir = $_POST['status_hadir'];
    $catatan     = trim($_POST['catatan']);

    if ($id_anggota === 0 || $id_kegiatan === 0) {
        $error = 'Anggota dan kegiatan wajib dipilih!';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO partisipasi (id_anggota, id_kegiatan, peran, status_hadir, catatan) VALUES (?,?,?,?,?)");
        $stmt->bind_param("iisss", $id_anggota, $id_kegiatan, $peran, $status_hadir, $catatan);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
}

$anggota_list  = $koneksi->query("SELECT id_anggota, nama FROM anggota WHERE status_keanggotaan='Aktif' ORDER BY nama");
$kegiatan_list = $koneksi->query("SELECT id_kegiatan, nama_kegiatan, tanggal FROM kegiatan ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Partisipasi — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">➕ Tambah Partisipasi / Absensi</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

      <?php if ($anggota_list->num_rows === 0 || $kegiatan_list->num_rows === 0): ?>
        <div class="alert alert-warning">
          ⚠️ Pastikan sudah ada data <strong>Anggota</strong> dan <strong>Kegiatan</strong> terlebih dahulu sebelum menambah partisipasi.
        </div>
        <a href="index.php" class="btn btn-outline-secondary w-100">Kembali</a>
      <?php else: ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Anggota <span class="text-danger">*</span></label>
          <select name="id_anggota" class="form-select" required>
            <option value="">-- Pilih Anggota --</option>
            <?php while ($a = $anggota_list->fetch_assoc()): ?>
              <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Kegiatan <span class="text-danger">*</span></label>
          <select name="id_kegiatan" class="form-select" required>
            <option value="">-- Pilih Kegiatan --</option>
            <?php while ($k = $kegiatan_list->fetch_assoc()): ?>
              <option value="<?= $k['id_kegiatan'] ?>"><?= htmlspecialchars($k['nama_kegiatan']) ?> (<?= date('d/m/Y', strtotime($k['tanggal'])) ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Peran</label>
          <select name="peran" class="form-select">
            <option value="Panitia">Panitia</option>
            <option value="Peserta">Peserta</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Status Hadir</label>
          <select name="status_hadir" class="form-select">
            <option value="Hadir">Hadir</option>
            <option value="Tidak Hadir">Tidak Hadir</option>
            <option value="Izin">Izin</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Catatan</label>
          <input type="text" name="catatan" class="form-control" placeholder="Catatan tambahan (opsional)">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-danger flex-fill">Simpan</button>
          <a href="index.php" class="btn btn-outline-secondary flex-fill">Batal</a>
        </div>
      </form>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>