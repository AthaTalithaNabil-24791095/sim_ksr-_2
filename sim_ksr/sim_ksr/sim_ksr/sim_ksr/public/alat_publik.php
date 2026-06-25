<?php
session_start();
$sudah_login = isset($_SESSION['username']);
require '../config/koneksi.php';

$data = $koneksi->query("
    SELECT a.*, ag.nama AS nama_peminjam
    FROM alat a
    LEFT JOIN anggota ag ON a.id_anggota_pemegang = ag.id_anggota
    ORDER BY a.status ASC, a.nama_alat ASC
");
$total       = $koneksi->query("SELECT COUNT(*) as c FROM alat")->fetch_assoc()['c'];
$tersedia    = $koneksi->query("SELECT COUNT(*) as c FROM alat WHERE status='Tersedia'")->fetch_assoc()['c'];
$dipinjam    = $koneksi->query("SELECT COUNT(*) as c FROM alat WHERE status='Dipinjam'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Status Alat — KSR Polinela</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{ --bg:#EEF0EA; --ink:#1C2024; --ink-soft:#4B5258; --crimson:#B5242B; --crimson-soft:#E7C6C5; --line:#D6D2C2; --card:#FFFFFF; --green:#1a7c4a; --green-bg:#d4f0e2; }
  *{ box-sizing:border-box; }
  body{ margin:0; background:var(--bg); color:var(--ink); font-family:'IBM Plex Sans',sans-serif; }
  .mono{ font-family:'IBM Plex Mono',monospace; }
  nav{ position:sticky; top:0; z-index:50; display:flex; align-items:center; justify-content:space-between; padding:18px clamp(20px,6vw,64px); background:rgba(238,240,234,0.92); backdrop-filter:blur(6px); border-bottom:1px solid var(--line); gap:16px; }
  .brand{ font-family:'Big Shoulders Display',sans-serif; font-weight:800; font-size:18px; text-decoration:none; display:flex; align-items:center; gap:10px; color:var(--ink); }
  .brand img{ height:48px; width:auto; max-width:160px; object-fit:contain; }
  .navlinks{ display:flex; gap:24px; font-size:13px; align-items:center; }
  .navlinks a{ text-decoration:none; color:var(--ink-soft); }
  .navlinks a:hover,.navlinks a.active{ color:var(--crimson); }
  .btn-nav{ font-size:12px; font-family:'IBM Plex Mono',monospace; padding:6px 14px; border-radius:4px; text-decoration:none; border:1px solid var(--crimson); color:var(--crimson); background:transparent; }
  .btn-nav.solid,.btn-nav:hover{ background:var(--crimson); color:#fff; }
  @media(max-width:640px){ .navlinks{ display:none; } }

  .hero{ padding:clamp(40px,7vw,72px) clamp(20px,6vw,64px) 32px; max-width:1080px; margin:0 auto; }
  .eyebrow{ display:inline-flex; align-items:center; gap:8px; font-size:12px; color:var(--crimson); border:1px solid var(--crimson-soft); background:#FBF3F2; padding:6px 12px; border-radius:100px; margin-bottom:18px; }
  .eyebrow::before{ content:"+"; font-weight:700; }
  h1{ font-family:'Big Shoulders Display',sans-serif; font-weight:800; font-size:clamp(36px,7vw,64px); line-height:1; margin:0 0 12px; }

  .content{ max-width:1080px; margin:0 auto; padding:0 clamp(20px,6vw,64px) 60px; }
  .stat-bar{ display:flex; gap:32px; flex-wrap:wrap; margin-bottom:24px; padding:16px 20px; background:var(--card); border:1px solid var(--line); border-radius:8px; }
  .stat-item dt{ font-size:11px; text-transform:uppercase; color:var(--ink-soft); margin-bottom:4px; }
  .stat-item dd{ margin:0; font-family:'Big Shoulders Display',sans-serif; font-weight:700; font-size:20px; }

  .filter-bar{ display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap; }
  .filter-btn{ font-size:12px; font-family:'IBM Plex Mono',monospace; padding:6px 14px; border-radius:100px; border:1px solid var(--line); background:var(--card); cursor:pointer; color:var(--ink-soft); }
  .filter-btn.active{ border-color:var(--crimson); color:var(--crimson); background:#FBF3F2; }

  .alat-grid{ display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:14px; }
  .alat-card{ background:var(--card); border:1px solid var(--line); border-radius:8px; padding:18px; }
  .alat-status{ display:inline-block; font-size:11px; font-weight:600; padding:4px 10px; border-radius:100px; margin-bottom:12px; }
  .status-tersedia{ background:var(--green-bg); color:var(--green); }
  .status-dipinjam{ background:#f8d7da; color:#842029; }
  .alat-nama{ font-weight:600; font-size:15px; margin:0 0 4px; }
  .alat-meta{ font-size:13px; color:var(--ink-soft); margin:0; }
  .alat-peminjam{ margin-top:10px; padding-top:10px; border-top:1px solid var(--line); font-size:12px; color:var(--ink-soft); }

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
    <a href="anggota_publik.php">Anggota</a>
    <a href="alat_publik.php" class="active">Status Alat</a>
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
  <h1>Status Ketersediaan<br>Alat KSR</h1>
  <p style="color:var(--ink-soft); font-size:15px; margin:0;">Pantau ketersediaan alat KSR Polinela secara real-time.</p>
</header>

<div class="content">
  <div class="stat-bar">
    <div class="stat-item"><dt>Total Alat</dt><dd><?= $total ?></dd></div>
    <div class="stat-item"><dt style="color:var(--green);">Tersedia</dt><dd style="color:var(--green);"><?= $tersedia ?></dd></div>
    <div class="stat-item"><dt style="color:#842029;">Dipinjam</dt><dd style="color:#842029;"><?= $dipinjam ?></dd></div>
  </div>

  <div class="filter-bar">
    <button class="filter-btn active" onclick="filterAlat('semua', this)">Semua</button>
    <button class="filter-btn" onclick="filterAlat('tersedia', this)">Tersedia</button>
    <button class="filter-btn" onclick="filterAlat('dipinjam', this)">Dipinjam</button>
  </div>

  <div class="alat-grid" id="alatGrid">
    <?php if ($data->num_rows === 0): ?>
      <p style="color:var(--ink-soft); grid-column:1/-1;">Belum ada data alat.</p>
    <?php else: ?>
      <?php while ($row = $data->fetch_assoc()):
        $status_lower = strtolower(str_replace(' ', '', $row['status']));
      ?>
      <div class="alat-card" data-status="<?= $status_lower ?>">
        <span class="alat-status <?= $row['status'] === 'Tersedia' ? 'status-tersedia' : 'status-dipinjam' ?>">
          <?= $row['status'] ?>
        </span>
        <p class="alat-nama"><?= htmlspecialchars($row['nama_alat']) ?></p>
        <p class="alat-meta">
          Kategori: <?= htmlspecialchars($row['kategori'] ?? '-') ?> &nbsp;·&nbsp;
          Jumlah: <?= $row['jumlah'] ?> &nbsp;·&nbsp;
          Kondisi: <?= $row['kondisi'] ?>
        </p>
        <?php if ($row['status'] === 'Dipinjam' && $row['nama_peminjam']): ?>
          <div class="alat-peminjam">
            <strong>Pemegang:</strong> <?= htmlspecialchars($row['nama_peminjam']) ?>
          </div>
        <?php endif; ?>
      </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</div>

<footer>
  <span>KSR Polinela — Status Alat</span>
  <span class="mono">Real-time dari database</span>
</footer>

<script>
function filterAlat(status, btn) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.alat-card').forEach(card => {
    card.style.display = (status === 'semua' || card.dataset.status === status) ? '' : 'none';
  });
}
</script>
</body>
</html>