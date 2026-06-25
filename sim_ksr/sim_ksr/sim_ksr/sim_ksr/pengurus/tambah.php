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
    $id_anggota = (int)$_POST['id_anggota'];
    $jabatan    = $_POST['jabatan'];
    $divisi_dipimpin = ($jabatan === 'Ketua Divisi') ? trim($_POST['divisi_dipimpin']) : null;
    $periode    = trim($_POST['periode']);

    if ($id_anggota === 0) {
        $error = 'Anggota wajib dipilih!';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO pengurus (id_anggota, jabatan, divisi_dipimpin, periode) VALUES (?,?,?,?)");
        $stmt->bind_param("isss", $id_anggota, $jabatan, $divisi_dipimpin, $periode);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
}

$anggota_list = $koneksi->query("SELECT id_anggota, nama, nim FROM anggota WHERE status_keanggotaan='Aktif' ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Pengurus — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">➕ Tambah Pengurus</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

      <?php if ($anggota_list->num_rows === 0): ?>
        <div class="alert alert-warning">⚠️ Belum ada data anggota. Tambah anggota dulu sebelum menetapkan pengurus.</div>
        <a href="index.php" class="btn btn-outline-secondary w-100">Kembali</a>
      <?php else: ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Anggota <span class="text-danger">*</span></label>
          <select name="id_anggota" class="form-select" required>
            <option value="">-- Pilih Anggota --</option>
            <?php while ($a = $anggota_list->fetch_assoc()): ?>
              <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama']) ?> (<?= htmlspecialchars($a['nim']) ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
          <select name="jabatan" class="form-select" id="jabatanSelect" onchange="toggleDivisi()" required>
            <option value="Ketua Umum">Ketua Umum</option>
            <option value="Wakil Ketua">Wakil Ketua</option>
            <option value="Sekretaris">Sekretaris</option>
            <option value="Bendahara">Bendahara</option>
            <option value="Ketua Divisi">Ketua Divisi</option>
          </select>
        </div>
        <div class="mb-3" id="divisiField" style="display:none;">
          <label class="form-label fw-semibold">Divisi yang Dipimpin</label>
          <select name="divisi_dipimpin" class="form-select">
            <option value="Internal">Internal</option>
            <option value="Eksternal">Eksternal</option>
            <option value="Penanggulangan Bencana">Penanggulangan Bencana</option>
            <option value="Pengabdian Masyarakat">Pengabdian Masyarakat</option>
            <option value="PDD">PDD</option>
            <option value="PSDM">PSDM</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Periode</label>
          <input type="text" name="periode" class="form-control" value="2025-2026" placeholder="Contoh: 2025-2026">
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
<script>
function toggleDivisi() {
  const jabatan = document.getElementById('jabatanSelect').value;
  document.getElementById('divisiField').style.display = jabatan === 'Ketua Divisi' ? 'block' : 'none';
}
</script>
</body>
</html>