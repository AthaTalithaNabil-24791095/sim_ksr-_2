<?php
// profil.php — Halaman Publik Profil KSR Polinela
// Letakkan file ini di: C:\xampp\htdocs\sim_ksr\sim_ksr\public\profil.php
// Akses via: localhost/sim_ksr/sim_ksr/public/profil.php

session_start();
$sudah_login = isset($_SESSION['username']);
$role        = $_SESSION['role'] ?? '';
$nama_user   = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil — KSR Polinela</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --bg: #EEF0EA;
    --ink: #1C2024;
    --ink-soft: #4B5258;
    --crimson: #B5242B;
    --crimson-soft: #E7C6C5;
    --oxygen: #2C5E72;
    --line: #D6D2C2;
    --card: #FFFFFF;
  }
  *{ box-sizing: border-box; }
  html{ scroll-behavior: smooth; }
  body{
    margin:0;
    background: var(--bg);
    color: var(--ink);
    font-family: 'IBM Plex Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
  }
  .mono{ font-family: 'IBM Plex Mono', monospace; letter-spacing: 0.04em; }
  a{ color: inherit; }
  a:focus-visible, button:focus-visible{
    outline: 2px solid var(--crimson);
    outline-offset: 3px;
  }

  /* NAV */
  nav{
    position: sticky; top:0; z-index: 50;
    display:flex; align-items:center; justify-content:space-between;
    padding: 18px clamp(20px,6vw,64px);
    background: rgba(238,240,234,0.92);
    backdrop-filter: blur(6px);
    border-bottom: 1px solid var(--line);
    gap: 16px;
  }
  .brand{
    font-family:'Big Shoulders Display', sans-serif;
    font-weight:800; font-size: 22px; letter-spacing: 0.02em;
    text-decoration: none; flex-shrink: 0;
  }
  .brand span{ color: var(--crimson); }
  .navlinks{ display:flex; gap: clamp(14px,3vw,28px); font-size: 13px; align-items:center; flex-wrap:wrap; }
  .navlinks a{ text-decoration:none; color: var(--ink-soft); }
  .navlinks a:hover{ color: var(--crimson); }
  .navlinks a.active{ color: var(--crimson); font-weight:600; border-bottom: 1.5px solid var(--crimson); padding-bottom:2px; }
  .nav-divider{ width:1px; height:16px; background: var(--line); }
  .nav-user{ display:flex; align-items:center; gap:10px; font-size:13px; flex-shrink:0; }
  .nav-user .user-name{ color: var(--ink-soft); }
  .nav-user .user-name strong{ color: var(--ink); }
  .btn-nav{
    font-size:12px; font-family:'IBM Plex Mono',monospace;
    padding:6px 14px; border-radius:4px; cursor:pointer;
    text-decoration:none; border:1px solid var(--crimson);
    color: var(--crimson); background:transparent;
    transition: background 0.15s, color 0.15s;
  }
  .btn-nav:hover{ background: var(--crimson); color:#fff; }
  .btn-nav.solid{ background: var(--crimson); color:#fff; }
  .btn-nav.solid:hover{ background:#8e1a20; }
  @media(max-width:640px){ .navlinks{ display:none; } .nav-user .user-name{ display:none; } }

  /* HERO */
  .hero{
    padding: clamp(48px,9vw,96px) clamp(20px,6vw,64px) clamp(32px,6vw,56px);
    max-width:1080px; margin:0 auto;
  }
  .eyebrow{
    display:inline-flex; align-items:center; gap:8px;
    font-size:12px; color: var(--crimson);
    border:1px solid var(--crimson-soft); background:#FBF3F2;
    padding:6px 12px; border-radius:100px; margin-bottom:22px;
  }
  .eyebrow::before{ content:"+"; font-weight:700; }
  h1{
    font-family:'Big Shoulders Display',sans-serif;
    font-weight:800; font-size:clamp(54px,11vw,108px);
    line-height:0.95; margin:0 0 18px; letter-spacing:-0.01em;
  }
  .tagline{ font-size:clamp(16px,2.2vw,19px); color:var(--ink-soft); max-width:56ch; margin:0 0 40px; }
  .stats{ display:flex; flex-wrap:wrap; gap:28px 48px; padding-top:28px; border-top:1px solid var(--line); }
  .stat dt{ font-size:11px; text-transform:uppercase; color:var(--ink-soft); margin-bottom:6px; }
  .stat dd{ margin:0; font-family:'Big Shoulders Display',sans-serif; font-weight:700; font-size:22px; }

  /* PULSE */
  .pulse-wrap{ max-width:1080px; margin:8px auto 0; padding:0 clamp(20px,6vw,64px); }
  .pulse-wrap svg{ width:100%; height:auto; display:block; }
  .pulse-line{ stroke:var(--crimson); stroke-width:2.5; fill:none; stroke-dasharray:100; stroke-dashoffset:100; animation:draw 1.6s ease-out 0.2s forwards; }
  @keyframes draw{ to{ stroke-dashoffset:0; } }
  @media(prefers-reduced-motion:reduce){ .pulse-line{ animation:none; stroke-dashoffset:0; } }

  /* SECTIONS */
  section{ max-width:1080px; margin:0 auto; padding:clamp(40px,7vw,72px) clamp(20px,6vw,64px); border-bottom:1px solid var(--line); }
  section:last-of-type{ border-bottom:none; }
  .section-head{ display:flex; align-items:baseline; gap:14px; margin-bottom:28px; }
  .section-num{ color:var(--crimson); font-size:13px; }
  h2{ font-family:'Big Shoulders Display',sans-serif; font-weight:800; font-size:clamp(28px,4vw,38px); margin:0; }

  /* SEJARAH */
  .sejarah-grid{ display:grid; grid-template-columns:1.3fr 1fr; gap:36px; }
  .sejarah-grid p{ font-size:16px; line-height:1.7; color:var(--ink-soft); margin:0; }
  .log-card{ background:var(--card); border:1px solid var(--line); border-radius:4px; padding:20px; align-self:start; }
  .log-card .log-id{ font-size:11px; color:var(--crimson); margin-bottom:10px; }
  .log-card .log-name{ font-weight:600; font-size:15px; margin-bottom:4px; }
  .log-card .log-meta{ font-size:12px; color:var(--ink-soft); }
  @media(max-width:760px){ .sejarah-grid{ grid-template-columns:1fr; } }

  /* PLACEHOLDER */
  .placeholder-card{ background:var(--card); border:1.5px dashed var(--oxygen); border-radius:6px; padding:28px clamp(20px,4vw,32px); }
  .badge-progress{ display:inline-block; font-size:11px; text-transform:uppercase; color:var(--oxygen); border:1px solid var(--oxygen); border-radius:100px; padding:4px 10px; margin-bottom:14px; }
  .placeholder-card p{ margin:0; color:var(--ink-soft); font-size:15px; line-height:1.6; max-width:64ch; }

  /* DIVISI */
  .divisi-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:16px; }
  .divisi-card{ background:var(--card); border:1px solid var(--line); border-radius:6px; padding:22px; transition:border-color 0.15s ease,transform 0.15s ease; }
  .divisi-card:hover{ border-color:var(--crimson); transform:translateY(-2px); }
  .divisi-code{ font-size:12px; color:var(--crimson); border-bottom:1px solid var(--crimson-soft); display:inline-block; padding-bottom:4px; margin-bottom:14px; }
  .divisi-card h3{ font-size:16px; margin:0 0 8px; font-weight:600; }
  .divisi-card p{ font-size:13.5px; color:var(--ink-soft); margin:0; line-height:1.55; }

  /* NAV PUBLIK */
  .nav-publik{ display:flex; flex-wrap:wrap; gap:12px; margin-top:8px; }
  .nav-publik a{ font-size:13px; text-decoration:none; font-family:'IBM Plex Mono',monospace; color:var(--ink-soft); border:1px solid var(--line); border-radius:4px; padding:8px 16px; background:var(--card); transition:border-color 0.15s,color 0.15s; }
  .nav-publik a:hover{ border-color:var(--crimson); color:var(--crimson); }

  /* DASH BANNER */
  .dash-banner{ max-width:1080px; margin:0 auto; padding:0 clamp(20px,6vw,64px); }
  .dash-banner-inner{ background:var(--crimson); color:#fff; border-radius:6px; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:13px; margin-top:24px; }
  .dash-banner-inner a{ font-family:'IBM Plex Mono',monospace; font-size:12px; color:#fff; border:1px solid rgba(255,255,255,0.5); border-radius:4px; padding:6px 14px; text-decoration:none; transition:background 0.15s; }
  .dash-banner-inner a:hover{ background:rgba(255,255,255,0.15); }

  footer{ padding:32px clamp(20px,6vw,64px) 48px; max-width:1080px; margin:0 auto; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:12px; color:var(--ink-soft); border-top:1px solid var(--line); }
</style>
</head>
<body>

<nav>
  <a href="profil.php" class="brand">KSR <span>POLINELA</span></a>
  <div class="navlinks">
    <a href="profil.php" class="active">Profil</a>
    <a href="#sejarah">Sejarah</a>
    <a href="#visi-misi">Visi &amp; Misi</a>
    <a href="#divisi">Divisi</a>
    <a href="#armada">Armada</a>
    <div class="nav-divider"></div>
    <a href="anggota_publik.php">Anggota</a>
    <a href="alat_publik.php">Status Alat</a>
  </div>
  <div class="nav-user">
    <?php if ($sudah_login): ?>
      <span class="user-name">Hai, <strong><?= htmlspecialchars($nama_user) ?></strong></span>
      <a href="../index.php" class="btn-nav solid">Dashboard</a>
      <a href="../logout.php" class="btn-nav">Logout</a>
    <?php else: ?>
      <a href="../login.php" class="btn-nav solid">Login Anggota</a>
    <?php endif; ?>
  </div>
</nav>

<?php if ($sudah_login): ?>
<div class="dash-banner">
  <div class="dash-banner-inner">
    <span>Kamu login sebagai <strong><?= htmlspecialchars($nama_user) ?></strong> (<?= $role === 'admin' ? 'Admin' : 'Anggota' ?>)</span>
    <div style="display:flex;gap:8px;">
      <a href="../index.php">→ Dashboard</a>
      <?php if ($role === 'admin'): ?>
        <a href="../anggota/index.php">Kelola Anggota</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<header class="hero">
  <span class="eyebrow mono">CATATAN UNIT — AKTIF SEJAK 30.06.2025</span>
  <h1>KSR Polinela</h1>
  <p class="tagline">Korps Sukarela Politeknik Negeri Lampung — unit kerelawanan kemahasiswaan yang siaga untuk kegiatan kemanusiaan, donor darah, dan tanggap bencana di lingkungan kampus.</p>
  <dl class="stats">
    <div class="stat"><dt>Berdiri</dt><dd>30 Juni 2025</dd></div>
    <div class="stat"><dt>Pendiri</dt><dd>Atha Talitha N. &amp; Tim</dd></div>
    <div class="stat"><dt>Divisi Aktif</dt><dd>6 Divisi</dd></div>
  </dl>
</header>

<div class="pulse-wrap" aria-hidden="true">
  <svg viewBox="0 0 1200 80" xmlns="http://www.w3.org/2000/svg">
    <path class="pulse-line" pathLength="100" d="M0,40 L420,40 L450,40 L470,8 L495,72 L515,20 L535,40 L1200,40"/>
  </svg>
</div>

<section id="sejarah">
  <div class="section-head"><span class="section-num mono">01</span><h2>Sejarah Singkat</h2></div>
  <div class="sejarah-grid">
    <p>KSR Polinela resmi dibentuk pada 30 Juni 2025, diinisiasi oleh Atha Talitha N. bersama rekan-rekan pendiri di lingkungan Politeknik Negeri Lampung. Sejak awal berdiri, unit ini disusun ke dalam enam divisi kerja agar setiap lini kegiatan kerelawanan — dari hubungan internal hingga tanggap bencana — memiliki penanggung jawab yang jelas.</p>
    <div class="log-card">
      <div class="log-id mono">LOG #001</div>
      <div class="log-name">Atha Talitha N. &amp; Tim Pendiri</div>
      <div class="log-meta mono">30.06.2025 — Pembentukan Unit</div>
    </div>
  </div>
</section>

<section id="visi-misi">
  <div class="section-head"><span class="section-num mono">02</span><h2>Visi &amp; Misi</h2></div>
  <div class="placeholder-card">
    <span class="badge-progress mono">Menunggu input</span>
    <p>Bagian ini belum diisi. Begitu visi dan misi resmi KSR Polinela ditetapkan, tambahkan teksnya di sini agar pengunjung memahami arah dan tujuan organisasi.</p>
  </div>
</section>

<section id="divisi">
  <div class="section-head"><span class="section-num mono">03</span><h2>Struktur Divisi</h2></div>
  <div class="divisi-grid">
    <div class="divisi-card"><span class="divisi-code mono">INT</span><h3>Divisi Internal</h3><p>Menjaga komunikasi, hubungan, dan kekompakan antaranggota di dalam organisasi.</p></div>
    <div class="divisi-card"><span class="divisi-code mono">EKS</span><h3>Divisi Eksternal</h3><p>Membangun relasi dan kerja sama dengan pihak atau organisasi di luar KSR Polinela.</p></div>
    <div class="divisi-card"><span class="divisi-code mono">PB</span><h3>Divisi Penanggulangan Bencana</h3><p>Menyiapkan kesiapsiagaan dan respons cepat saat terjadi situasi kebencanaan.</p></div>
    <div class="divisi-card"><span class="divisi-code mono">PM</span><h3>Divisi Pengabdian Masyarakat</h3><p>Menjalankan kegiatan bakti sosial dan pengabdian untuk masyarakat sekitar kampus.</p></div>
    <div class="divisi-card"><span class="divisi-code mono">PDD</span><h3>Divisi PDD</h3><p>Mengelola publikasi, dokumentasi, dan promosi setiap kegiatan KSR Polinela.</p></div>
    <div class="divisi-card"><span class="divisi-code mono">PSDM</span><h3>Divisi PSDM</h3><p>Mengembangkan kapasitas dan kompetensi anggota lewat pelatihan dan pembinaan.</p></div>
  </div>
</section>

<section id="armada">
  <div class="section-head"><span class="section-num mono">04</span><h2>Armada &amp; Kontak Darurat</h2></div>
  <div class="placeholder-card">
    <span class="badge-progress mono">Nomor belum tersedia</span>
    <p>Informasi nomor kontak dan jenis ambulans KSR Polinela akan segera dilengkapi. Tambahkan detail armada di sini begitu data tersedia.</p>
  </div>
</section>

<section>
  <div class="section-head"><span class="section-num mono">05</span><h2>Informasi Lainnya</h2></div>
  <div class="nav-publik">
    <a href="anggota_publik.php">→ Daftar Anggota Aktif</a>
    <a href="alat_publik.php">→ Status Ketersediaan Alat</a>
    <a href="ambulance.php">→ Info Ambulance</a>
    <?php if (!$sudah_login): ?>
      <a href="../login.php">→ Login sebagai Anggota</a>
    <?php else: ?>
      <a href="../index.php">→ Masuk ke Dashboard</a>
    <?php endif; ?>
  </div>
</section>

<footer>
  <span>Sistem Informasi KSR Polinela</span>
  <span class="mono">&copy; <?= date('Y') ?> — Politeknik Negeri Lampung</span>
</footer>

</body>
</html>