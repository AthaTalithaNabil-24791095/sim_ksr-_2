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
$p = $koneksi->query("SELECT * FROM partisipasi WHERE id_partisipasi=$id")->fetch_assoc();

if (!$p) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota  = (int)$_POST['id_anggota'];
    $id_kegiatan = (int)$_POST['id_kegiatan'];
    $peran       = $_POST['peran'];
    $status_hadir = $_POST['status_hadir'];
    $catatan     = trim($_POST['catatan']);

    $stmt = $koneksi->prepare("UPDATE partisipasi SET id_anggota=?, id_kegiatan=?, peran=?, status_hadir=?, catatan=? WHERE id_partisipasi=?");
    $stmt->bind_param("iisssi", $id_anggota, $id_kegiatan, $peran, $status_hadir, $catatan, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = 'Gagal menyimpan perubahan.';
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
<title>Edit Partisipasi — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;}</style>
</head>
<body>
<div class="container py-4" style="max-width:560px;">
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-4">✏️ Edit Partisipasi</h5>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label fw-semibold">Anggota</label>
          <select name="id_anggota" class="form-select" required>
            <?php $anggota_list->data_seek(0); while ($a = $anggota_list->fetch_assoc()): ?>
              <option value="<?= $a['id_anggota'] ?>" <?= $p['id_anggota']==$a['id_anggota']?'selected':'' ?>><?= htmlspecialchars($a['nama']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Kegiatan</label>
          <select name="id_kegiatan" class="form-select" required>
            <?php $kegiatan_list->data_seek(0); while ($k = $kegiatan_list->fetch_assoc()): ?>
              <option value="<?= $k['id_kegiatan'] ?>" <?= $p['id_kegiatan']==$k['id_kegiatan']?'selected':'' ?>>
                <?= htmlspecialchars($k['nama_kegiatan']) ?> (<?= date('d/m/Y', strtotime($k['tanggal'])) ?>)
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Peran</label>
          <select name="peran" class="form-select">
            <option value="Panitia" <?= $p['peran']==='Panitia'?'selected':'' ?>>Panitia</option>
            <option value="Peserta" <?= $p['peran']==='Peserta'?'selected':'' ?>>Peserta</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Status Hadir</label>
          <select name="status_hadir" class="form-select">
            <option value="Hadir" <?= $p['status_hadir']==='Hadir'?'selected':'' ?>>Hadir</option>
            <option value="Tidak Hadir" <?= $p['status_hadir']==='Tidak Hadir'?'selected':'' ?>>Tidak Hadir</option>
            <option value="Izin" <?= $p['status_hadir']==='Izin'?'selected':'' ?>>Izin</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Catatan</label>
          <input type="text" name="catatan" class="form-control" value="<?= htmlspecialchars($p['catatan'] ?? '') ?>">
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