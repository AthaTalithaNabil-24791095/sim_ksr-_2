<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alat = trim($_POST['nama_alat']);
    $kategori  = trim($_POST['kategori']);
    $jumlah    = (int)$_POST['jumlah'];
    $kondisi   = $_POST['kondisi'];
    $status    = $_POST['status'];
    $id_pemegang = !empty($_POST['id_anggota_pemegang']) ? (int)$_POST['id_anggota_pemegang'] : null;

    if (empty($nama_alat)) {
        $error = 'Nama alat wajib diisi!';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO alat (nama_alat, kategori, jumlah, kondisi, status, id_anggota_pemegang) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssissi", $nama_alat, $kategori, $jumlah, $kondisi, $status, $id_pemegang);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menyimpan data.';
        }
    }
}

$anggota_list = $koneksi->query("SELECT id_anggota, nama FROM anggota WHERE status_keanggotaan='Aktif' ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Alat — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">➕ Tambah Alat Baru</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Alat <span class="text-danger">*</span></label>
          <input type="text" name="nama_alat" class="form-control" placeholder="Contoh: Tandu Lipat" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Kategori</label>
          <input type="text" name="kategori" class="form-control" placeholder="Contoh: P3K, Evakuasi, Logistik">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" value="1" min="1">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Kondisi</label>
          <select name="kondisi" class="form-select">
            <option value="Baik">Baik</option>
            <option value="Rusak">Rusak</option>
            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select" id="statusSelect" onchange="togglePemegang()">
            <option value="Tersedia">Tersedia</option>
            <option value="Dipinjam">Dipinjam</option>
          </select>
        </div>
        <div class="mb-4" id="pemegangField" style="display:none;">
          <label class="form-label fw-semibold">Dipinjam Oleh</label>
          <select name="id_anggota_pemegang" class="form-select">
            <option value="">-- Pilih Anggota --</option>
            <?php while ($a = $anggota_list->fetch_assoc()): ?>
              <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama']) ?></option>
            <?php endwhile; ?>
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
<script>
function togglePemegang() {
  const status = document.getElementById('statusSelect').value;
  document.getElementById('pemegangField').style.display = status === 'Dipinjam' ? 'block' : 'none';
}
</script>
</body>
</html>