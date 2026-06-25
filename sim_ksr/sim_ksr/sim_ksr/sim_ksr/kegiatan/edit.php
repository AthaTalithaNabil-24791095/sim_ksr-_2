<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$kegiatan = $koneksi->query("SELECT * FROM kegiatan WHERE id_kegiatan=$id")->fetch_assoc();

if (!$kegiatan) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama_kegiatan']);
    $jenis     = $_POST['jenis_kegiatan'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = trim($_POST['lokasi']);
    $deskripsi = trim($_POST['deskripsi']);
    $status    = $_POST['status'];

    $stmt = $koneksi->prepare("UPDATE kegiatan SET nama_kegiatan=?, jenis_kegiatan=?, tanggal=?, lokasi=?, deskripsi=?, status=? WHERE id_kegiatan=?");
    $stmt->bind_param("ssssssi", $nama, $jenis, $tanggal, $lokasi, $deskripsi, $status, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = 'Gagal menyimpan perubahan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Kegiatan — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:600px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">✏️ Edit Data Kegiatan</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Kegiatan</label>
          <input type="text" name="nama_kegiatan" class="form-control" value="<?= htmlspecialchars($kegiatan['nama_kegiatan']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jenis Kegiatan</label>
          <select name="jenis_kegiatan" class="form-select">
            <?php foreach (['Donor Darah','Pelatihan','Bakti Sosial','Lainnya'] as $j): ?>
              <option value="<?= $j ?>" <?= $kegiatan['jenis_kegiatan']===$j?'selected':'' ?>><?= $j ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Tanggal Kegiatan</label>
          <input type="date" name="tanggal" class="form-control" value="<?= $kegiatan['tanggal'] ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Lokasi</label>
          <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($kegiatan['lokasi'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($kegiatan['deskripsi'] ?? '') ?></textarea>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select">
            <?php foreach (['Akan Datang','Berlangsung','Selesai'] as $s): ?>
              <option value="<?= $s ?>" <?= $kegiatan['status']===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-danger flex-fill">Simpan Perubahan</button>
          <a href="index.php" class="btn btn-outline-secondary flex-fill">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>