<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama']);
    $nim    = trim($_POST['nim']);
    $no_hp  = trim($_POST['no_hp']);
    $divisi = trim($_POST['divisi']);
    $status = $_POST['status_keanggotaan'];
    $tgl    = $_POST['tanggal_gabung'];

    if (empty($nama) || empty($nim)) {
        $error = 'Nama dan NIM wajib diisi!';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO anggota (nama, nim, no_hp, divisi, status_keanggotaan, tanggal_gabung) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $nama, $nim, $no_hp, $divisi, $status, $tgl);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'NIM sudah terdaftar atau terjadi kesalahan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Anggota — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">➕ Tambah Anggota Baru</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
          <input type="text" name="nim" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">No HP</label>
          <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Divisi</label>
          <select name="divisi" class="form-select">
<option value="">-- Tidak Ada / Kosongkan --</option>
            <option value="Internal">Internal</option>
            <option value="Eksternal">Eksternal</option>
            <option value="Penanggulangan Bencana">Penanggulangan Bencana</option>
            <option value="Pengabdian Masyarakat">Pengabdian Masyarakat</option>
            <option value="PDD">PDD</option>
            <option value="PSDM">PSDM</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Status Keanggotaan</label>
          <select name="status_keanggotaan" class="form-select">
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Tanggal Gabung</label>
          <input type="date" name="tanggal_gabung" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-danger flex-fill">Simpan</button>
          <a href="index.php" class="btn btn-outline-secondary flex-fill">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>