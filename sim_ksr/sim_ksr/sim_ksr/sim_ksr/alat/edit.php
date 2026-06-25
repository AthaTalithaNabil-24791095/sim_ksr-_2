<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$alat = $koneksi->query("SELECT * FROM alat WHERE id_alat=$id")->fetch_assoc();

if (!$alat) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alat = trim($_POST['nama_alat']);
    $kategori  = trim($_POST['kategori']);
    $jumlah    = (int)$_POST['jumlah'];
    $kondisi   = $_POST['kondisi'];
    $status    = $_POST['status'];
    $id_pemegang = !empty($_POST['id_anggota_pemegang']) ? (int)$_POST['id_anggota_pemegang'] : null;

    $stmt = $koneksi->prepare("UPDATE alat SET nama_alat=?, kategori=?, jumlah=?, kondisi=?, status=?, id_anggota_pemegang=? WHERE id_alat=?");
    $stmt->bind_param("ssisssi", $nama_alat, $kategori, $jumlah, $kondisi, $status, $id_pemegang, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = 'Gagal menyimpan perubahan.';
    }
}

$anggota_list = $koneksi->query("SELECT id_anggota, nama FROM anggota WHERE status_keanggotaan='Aktif' ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Alat — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">✏️ Edit Data Alat</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Nama Alat</label>
          <input type="text" name="nama_alat" class="form-control" value="<?= htmlspecialchars($alat['nama_alat']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Kategori</label>
          <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($alat['kategori'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" value="<?= $alat['jumlah'] ?>" min="1">
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Kondisi</label>
          <select name="kondisi" class="form-select">
            <?php foreach (['Baik','Rusak','Perlu Perbaikan'] as $k): ?>
              <option value="<?= $k ?>" <?= $alat['kondisi']===$k?'selected':'' ?>><?= $k ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select" id="statusSelect" onchange="togglePemegang()">
            <option value="Tersedia" <?= $alat['status']==='Tersedia'?'selected':'' ?>>Tersedia</option>
            <option value="Dipinjam" <?= $alat['status']==='Dipinjam'?'selected':'' ?>>Dipinjam</option>
          </select>
        </div>
        <div class="mb-4" id="pemegangField" style="<?= $alat['status']==='Dipinjam' ? '' : 'display:none;' ?>">
          <label class="form-label fw-semibold">Dipinjam Oleh</label>
          <select name="id_anggota_pemegang" class="form-select">
            <option value="">-- Pilih Anggota --</option>
            <?php while ($a = $anggota_list->fetch_assoc()): ?>
              <option value="<?= $a['id_anggota'] ?>" <?= $alat['id_anggota_pemegang']==$a['id_anggota']?'selected':'' ?>>
                <?= htmlspecialchars($a['nama']) ?>
              </option>
            <?php endwhile; ?>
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
<script>
function togglePemegang() {
  const status = document.getElementById('statusSelect').value;
  document.getElementById('pemegangField').style.display = status === 'Dipinjam' ? 'block' : 'none';
}
</script>
</body>
</html>