<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama_kegiatan']);
    $jenis     = $_POST['jenis_kegiatan'];
    $tanggal   = $_POST['tanggal'];
    $lokasi    = trim($_POST['lokasi']);
    $deskripsi = trim($_POST['deskripsi']);
    $status    = $_POST['status'];

    if (empty($nama) || empty($tanggal)) {
        $error = 'Nama kegiatan dan tanggal wajib diisi!';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO kegiatan (nama_kegiatan, jenis_kegiatan, tanggal, lokasi, deskripsi, status) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $nama, $jenis, $tanggal, $lokasi, $deskripsi, $status);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menyimpan data.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kegiatan — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:600px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">➕ Tambah Kegiatan Baru</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
          <input type="text" name="nama_kegiatan" class="form-control" placeholder="Contoh: Donor Darah Semester Ganjil" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jenis Kegiatan</label>
          <select name="jenis_kegiatan" class="form-select">
            <option value="Donor Darah">Donor Darah</option>
            <option value="Pelatihan">Pelatihan</option>
            <option value="Bakti Sosial">Bakti Sosial</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Tanggal Kegiatan <span class="text-danger">*</span></label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Lokasi</label>
          <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Aula Polinela">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi kegiatan (opsional)"></textarea>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select">
            <option value="Akan Datang">Akan Datang</option>
            <option value="Berlangsung">Berlangsung</option>
            <option value="Selesai">Selesai</option>
          </select>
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