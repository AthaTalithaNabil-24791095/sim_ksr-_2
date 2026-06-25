<?php
session_start();
$sudah_login = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Info Ambulance — KSR Polinela</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{ --bg:#EEF0EA; --ink:#1C2024; --ink-soft:#4B5258; --crimson:#B5242B; --crimson-soft:#E7C6C5; --line:#D6D2C2; --card:#FFFFFF; --oxygen:#2C5E72; }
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

  .info-card{ background:var(--card); border:1px solid var(--line); border-radius:10px; padding:28px; margin-bottom:16px; }
  .info-card h3{ font-family:'Big Shoulders Display',sans-serif; font-size:22px; margin:0 0 16px; }
  .info-row{ display:flex; gap:12px; align-items:flex-start; padding:10px 0; border-bottom:1px solid var(--line); font-size:14px; }
  .info-row:last-child{ border-bottom:none; }
  .info-label{ color:var(--ink-soft); width:140px; flex-shrink:0; }
  .info-val{ font-weight:500; }

  .placeholder-card{ background:var(--card); border:1.5px dashed var(--oxygen); border-radius:10px; padding:32px 28px; text-align:center; }
  .placeholder-icon{ font-size:3rem; margin-bottom:16px; }
  .badge-progress{ display:inline-block; font-size:11px; text-transform:uppercase; color:var(--oxygen); border:1px solid var(--oxygen); border-radius:100px; padding:4px 10px; margin-bottom:14px; }
  .placeholder-card p{ margin:0; color:var(--ink-soft); font-size:15px; line-height:1.7; max-width:48ch; margin:0 auto; }

  .darurat-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; margin-top:24px; }
  .darurat-card{ background:var(--crimson); color:#fff; border-radius:10px; padding:20px; }
  .darurat-card .label{ font-size:11px; opacity:0.8; margin-bottom:8px; text-transform:uppercase; }
  .darurat-card .nomor{ font-family:'Big Shoulders Display',sans-serif; font-size:28px; font-weight:800; margin-bottom:4px; }
  .darurat-card .desc{ font-size:12px; opacity:0.8; }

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
    <a href="alat_publik.php">Status Alat</a>
    <a href="ambulance.php" class="active">Ambulance</a>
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
  <span class="eyebrow mono">KONTAK DARURAT</span>
  <h1>Armada &amp;<br>Ambulance KSR</h1>
  <p style="color:var(--ink-soft); font-size:15px; margin:0;">Informasi kontak darurat dan armada Korps Sukarela Politeknik Negeri Lampung.</p>
</header>

<div class="content">

  <div class="info-card">
    <h3>🚑 Ambulance KSR Polinela</h3>
    <div class="placeholder-card">
      <div class="placeholder-icon">🚑</div>
      <span class="badge-progress mono">Nomor belum tersedia</span>
      <p>Informasi nomor kontak dan detail armada ambulance KSR Polinela akan segera dilengkapi oleh pengurus. Silakan hubungi pengurus KSR secara langsung untuk kebutuhan mendesak.hubungi instagram resmi kami "ksrunitpolinela".</p>
    </div>
  </div>

  <div class="info-card">
    <h3>📞 Nomor Darurat Nasional</h3>
    <p style="font-size:14px; color:var(--ink-soft); margin:0 0 16px;">Sementara nomor KSR belum tersedia, gunakan nomor darurat berikut:</p>
    <div class="darurat-grid">
      <div class="darurat-card">
        <div class="label">Ambulance / Gawat Darurat</div>
        <div class="nomor">119</div>
        <div class="desc">Layanan Kesehatan Darurat Nasional</div>
      </div>
      <div class="darurat-card">
        <div class="label">Pemadam Kebakaran</div>
        <div class="nomor">113</div>
        <div class="desc">Dinas Pemadam Kebakaran</div>
      </div>
      <div class="darurat-card">
        <div class="label">Polisi</div>
        <div class="nomor">110</div>
        <div class="desc">Kepolisian Republik Indonesia</div>
      </div>
      <div class="darurat-card">
        <div class="label">SAR / Bencana</div>
        <div class="nomor">115</div>
        <div class="desc">Basarnas — Search and Rescue</div>
      </div>
    </div>
  </div>

  <div class="info-card">
    <h3>🏫 Kontak Polinela</h3>
    <div class="info-row">
      <span class="info-label">Institusi</span>
      <span class="info-val">Politeknik Negeri Lampung</span>
    </div>
    <div class="info-row">
      <span class="info-label">Alamat</span>
      <span class="info-val">Jl. Soekarno-Hatta No.10, Rajabasa, Bandar Lampung</span>
    </div>
    <div class="info-row">
      <span class="info-label">Website</span>
      <span class="info-val"><a href="https://polinela.ac.id" target="_blank" style="color:var(--crimson);">polinela.ac.id</a></span>
    </div>
  </div>

</div>

<footer>
  <span>KSR Polinela — Kontak Darurat</span>
  <span class="mono">Halaman publik · Tanpa login</span>
</footer>

</body>
</html>