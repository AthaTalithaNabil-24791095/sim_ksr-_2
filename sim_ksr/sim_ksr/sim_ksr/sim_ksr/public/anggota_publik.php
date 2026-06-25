<?php
session_start();
$sudah_login = isset($_SESSION['username']);
$nama_user   = $_SESSION['username'] ?? '';
require '../config/koneksi.php';

$data = $koneksi->query("
    SELECT nama, nim, divisi, status_keanggotaan, tanggal_gabung
    FROM anggota
    WHERE status_keanggotaan = 'Aktif'
    ORDER BY divisi, nama ASC
");
$total = $data->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Anggota — KSR Polinela</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{ --bg:#EEF0EA; --ink:#1C2024; --ink-soft:#4B5258; --crimson:#B5242B; --crimson-soft:#E7C6C5; --line:#D6D2C2; --card:#FFFFFF; }
  *{ box-sizing:border-box; }
  body{ margin:0; background:var(--bg); color:var(--ink); font-family:'IBM Plex Sans',sans-serif; }
  .mono{ font-family:'IBM Plex Mono',monospace; }
  nav{ position:sticky; top:0; z-index:50; display:flex; align-items:center; justify-content:space-between; padding:18px clamp(20px,6vw,64px); background:rgba(238,240,234,0.92); backdrop-filter:blur(6px); border-bottom:1px solid var(--line); gap:16px; }
  .brand{ font-family:'Big Shoulders Display',sans-serif; font-weight:800; font-size:18px; text-decoration:none; display:flex; align-items:center; gap:10px; color:var(--ink); }
  .brand img{ height:48px; width:auto; max-width:160px; object-fit:contain; }
  .navlinks{ display:flex; gap:24px; font-size:13px; align-items:center; }
  .navlinks a{ text-decoration:none; color:var(--ink-soft); }
  .navlinks a:hover,.navlinks a.active{ color:var(--crimson); }
  .btn-nav{ font-size:12px; font-family:'IBM Plex Mono',monospace; padding:6px 14px; border-radius:4px; text-decoration:none; border:1px solid var(--crimson); color:var(--crimson); background:transparent; transition:background 0.15s,color 0.15s; }
  .btn-nav:hover,.btn-nav.solid{ background:var(--crimson); color:#fff; }
  @media(max-width:640px){ .navlinks{ display:none; } }

  .hero{ padding:clamp(40px,7vw,72px) clamp(20px,6vw,64px) 32px; max-width:1080px; margin:0 auto; }
  .eyebrow{ display:inline-flex; align-items:center; gap:8px; font-size:12px; color:var(--crimson); border:1px solid var(--crimson-soft); background:#FBF3F2; padding:6px 12px; border-radius:100px; margin-bottom:18px; }
  .eyebrow::before{ content:"+"; font-weight:700; }
  h1{ font-family:'Big Shoulders Display',sans-serif; font-weight:800; font-size:clamp(36px,7vw,64px); line-height:1; margin:0 0 12px; }
  .subtitle{ color:var(--ink-soft); font-size:15px; margin:0; }

  .content{ max-width:1080px; margin:0 auto; padding:0 clamp(20px,6vw,64px) 60px; }
  .search-bar{ margin:28px 0 20px; }
  .search-bar input{ width:100%; padding:10px 16px; border:1px solid var(--line); border-radius:6px; font-size:14px; background:var(--card); font-family:'IBM Plex Sans',sans-serif; outline:none; }
  .search-bar input:focus{ border-color:var(--crimson); }

  .anggota-grid{ display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:14px; }
  .anggota-card{ background:var(--card); border:1px solid var(--line); border-radius:8px; padding:18px; transition:border-color 0.15s,transform 0.15s; }
  .anggota-card:hover{ border-color:var(--crimson); transform:translateY(-2px); }
  .avatar{ width:44px; height:44px; border-radius:50%; background:var(--crimson-soft); display:flex; align-items:center; justify-content:center; font-family:'Big Shoulders Display',sans-serif; font-weight:700; font-size:18px; color:var(--crimson); margin-bottom:12px; }
  .anggota-nama{ font-weight:600; font-size:14px; margin:0 0 4px; }
  .anggota-nim{ font-size:12px; color:var(--ink-soft); margin:0 0 8px; }
  .anggota-divisi{ font-size:11px; background:#f0f0ee; color:var(--ink-soft); padding:3px 8px; border-radius:100px; display:inline-block; }

  .stat-bar{ display:flex; gap:32px; flex-wrap:wrap; margin-bottom:24px; padding:16px 20px; background:var(--card); border:1px solid var(--line); border-radius:8px; }
  .stat-item dt{ font-size:11px; text-transform:uppercase; color:var(--ink-soft); margin-bottom:4px; }
  .stat-item dd{ margin:0; font-family:'Big Shoulders Display',sans-serif; font-weight:700; font-size:20px; }

  .empty{ text-align:center; padding:48px; color:var(--ink-soft); }
  footer{ max-width:1080px; margin:0 auto; padding:24px clamp(20px,6vw,64px); border-top:1px solid var(--line); display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:12px; color:var(--ink-soft); }
</style>
</head>
<body>

<nav>
  <a href="profil.php" class="brand">
    <img src="../assets/img/logo-ksr.png" alt="Logo KSR">
    Sistem Informasi Manajemen KSR Polinela
  </a>
  <div class="navlinks">
    <a href="profil.php">Profil</a>
    <a href="anggota_publik.php" class="active">Anggota</a>
    <a href="alat_publik.php">Status Alat</a>
    <a href="ambulance.php">Ambulance</a>
  </div>
  <div>
    <?php if ($sudah_login): ?>
      <a href="../index.php" class="btn-nav solid">Dashboard</a>
    <?php else: ?>
      <a href="../login.php" class="btn-nav solid">Login</a>
    <?php endif; ?>
  </div>
</nav>

<header class="hero">
  <span class="eyebrow mono">DATA PUBLIK</span>
  <h1>Daftar Anggota<br>Aktif KSR</h1>
  <p class="subtitle">Menampilkan <?= $total ?> anggota aktif Korps Sukarela Politeknik Negeri Lampung.</p>
</header>

<div class="content">
  <div class="stat-bar">
    <div class="stat-item"><dt>Total Anggota Aktif</dt><dd><?= $total ?></dd></div>
    <div class="stat-item"><dt>Divisi</dt><dd>6</dd></div>
    <div class="stat-item"><dt>Status</dt><dd>Aktif</dd></div>
  </div>

  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Cari nama, NIM, atau divisi..." oninput="filterAnggota()">
  </div>

  <div class="anggota-grid" id="anggotaGrid">
    <?php if ($total === 0): ?>
      <div class="empty" style="grid-column:1/-1;">
        <p>Belum ada data anggota aktif.</p>
      </div>
    <?php else: ?>
      <?php
      $data->data_seek(0);
      while ($row = $data->fetch_assoc()):
        $inisial = strtoupper(substr($row['nama'], 0, 1));
      ?>
      <div class="anggota-card" data-nama="<?= strtolower($row['nama']) ?>" data-nim="<?= strtolower($row['nim']) ?>" data-divisi="<?= strtolower($row['divisi']) ?>">
        <div class="avatar"><?= $inisial ?></div>
        <p class="anggota-nama"><?= htmlspecialchars($row['nama']) ?></p>
        <p class="anggota-nim mono"><?= htmlspecialchars($row['nim']) ?></p>
        <span class="anggota-divisi"><?= htmlspecialchars($row['divisi'] ?? 'Umum') ?></span>
      </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</div>

<footer>
  <span>KSR Polinela — Informasi Publik</span>
  <span class="mono">Data diperbarui secara real-time</span>
</footer>

<script>
function filterAnggota() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  document.querySelectorAll('.anggota-card').forEach(card => {
    const match = card.dataset.nama.includes(q) || card.dataset.nim.includes(q) || card.dataset.divisi.includes(q);
    card.style.display = match ? '' : 'none';
  });
}
</script>
</body>
</html>