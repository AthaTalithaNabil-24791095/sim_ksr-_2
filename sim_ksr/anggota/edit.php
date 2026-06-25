<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$anggota = $koneksi->query("SELECT * FROM anggota WHERE id_anggota=$id")->fetch_assoc();

if (!$anggota) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama']);
    $nim    = trim($_POST['nim']);
    $no_hp  = trim($_POST['no_hp']);
    $divisi = trim($_POST['divisi']);
    $status = $_POST['status_keanggotaan'];
    $tgl    = $_POST['tanggal_gabung'];

    $stmt = $koneksi->prepare("UPDATE anggota SET nama=?, nim=?, no_hp=?, divisi=?, status_keanggotaan=?, tanggal_gabung=? WHERE id_anggota=?");
    $stmt->bind_param("ssssssi", $nama, $nim, $no_hp, $divisi, $status, $tgl, $id);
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
<title>Edit Anggota — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">✏️ Edit Data Anggota</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($anggota['nama']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">NIM</label>
          <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($anggota['nim']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">No HP</label>
          <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($anggota['no_hp'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Divisi</label>
          <select name="divisi" class="form-select">
<option value="">-- Tidak Ada / Kosongkan --</option>
            <?php foreach (['Internal','Eksternal','Penanggulangan Bencana','Pengabdian Masyarakat','PDD','PSDM'] as $d): ?>
              <option value="<?= $d ?>" <?= $anggota['divisi']===$d?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Status Keanggotaan</label>
          <select name="status_keanggotaan" class="form-select">
            <option value="Aktif" <?= $anggota['status_keanggotaan']==='Aktif'?'selected':'' ?>>Aktif</option>
            <option value="Tidak Aktif" <?= $anggota['status_keanggotaan']==='Tidak Aktif'?'selected':'' ?>>Tidak Aktif</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Tanggal Gabung</label>
          <input type="date" name="tanggal_gabung" class="form-control" value="<?= $anggota['tanggal_gabung'] ?>">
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