<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require '../config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$p = $koneksi->query("SELECT * FROM pengurus WHERE id_pengurus=$id")->fetch_assoc();

if (!$p) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota = (int)$_POST['id_anggota'];
    $jabatan    = $_POST['jabatan'];
    $divisi_dipimpin = ($jabatan === 'Ketua Divisi') ? trim($_POST['divisi_dipimpin']) : null;
    $periode    = trim($_POST['periode']);

    $stmt = $koneksi->prepare("UPDATE pengurus SET id_anggota=?, jabatan=?, divisi_dipimpin=?, periode=? WHERE id_pengurus=?");
    $stmt->bind_param("isssi", $id_anggota, $jabatan, $divisi_dipimpin, $periode, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = 'Gagal menyimpan perubahan.';
    }
}

$anggota_list = $koneksi->query("SELECT id_anggota, nama, nim FROM anggota WHERE status_keanggotaan='Aktif' ORDER BY nama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pengurus — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">✏️ Edit Data Pengurus</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Anggota</label>
          <select name="id_anggota" class="form-select" required>
            <?php while ($a = $anggota_list->fetch_assoc()): ?>
              <option value="<?= $a['id_anggota'] ?>" <?= $p['id_anggota']==$a['id_anggota']?'selected':'' ?>>
                <?= htmlspecialchars($a['nama']) ?> (<?= htmlspecialchars($a['nim']) ?>)
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Jabatan</label>
          <select name="jabatan" class="form-select" id="jabatanSelect" onchange="toggleDivisi()" required>
            <?php foreach (['Ketua Umum','Wakil Ketua','Sekretaris','Bendahara','Ketua Divisi'] as $j): ?>
              <option value="<?= $j ?>" <?= $p['jabatan']===$j?'selected':'' ?>><?= $j ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3" id="divisiField" style="<?= $p['jabatan']==='Ketua Divisi' ? '' : 'display:none;' ?>">
          <label class="form-label fw-semibold">Divisi yang Dipimpin</label>
          <select name="divisi_dipimpin" class="form-select">
            <?php foreach (['Internal','Eksternal','Penanggulangan Bencana','Pengabdian Masyarakat','PDD','PSDM'] as $d): ?>
              <option value="<?= $d ?>" <?= $p['divisi_dipimpin']===$d?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Periode</label>
          <input type="text" name="periode" class="form-control" value="<?= htmlspecialchars($p['periode']) ?>">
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
function toggleDivisi() {
  const jabatan = document.getElementById('jabatanSelect').value;
  document.getElementById('divisiField').style.display = jabatan === 'Ketua Divisi' ? 'block' : 'none';
}
</script>
</body>
</html>