<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
require 'config/koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $konfirmasi = trim($_POST['konfirmasi'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek apakah username sudah dipakai
        $cek = $koneksi->prepare("SELECT id_user FROM users WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = 'Username sudah digunakan, pilih username lain!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare("INSERT INTO users (username, password, role, id_anggota) VALUES (?, ?, 'anggota', NULL)");
            $stmt->bind_param("ss", $username, $hash);
            if ($stmt->execute()) {
                $success = 'Akun berhasil dibuat! Silakan login.';
            } else {
                $error = 'Gagal membuat akun: ' . $koneksi->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
  .card { border: none; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
  .btn-register { background: #c0392b; border: none; }
  .btn-register:hover { background: #a93226; }
  .brand { color: #c0392b; font-weight: 800; font-size: 1.5rem; }
</style>
</head>
<body>
<div class="card p-4">
  <div class="text-center mb-4">
    <div class="brand">Daftar Akun</div>
    <p class="text-muted small">Sistem Informasi Manajemen KSR Polinela</p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger py-2 small"><?= $error ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success py-2 small"><?= $success ?></div>
    <a href="login.php" class="btn btn-register text-white w-100 fw-semibold">Login Sekarang</a>
  <?php else: ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Pilih username" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Konfirmasi Password</label>
        <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
      </div>
      <button type="submit" class="btn btn-register text-white w-100 fw-semibold">Daftar</button>
    </form>
    <div class="text-center mt-3">
      <a href="login.php" class="text-muted small">Sudah punya akun? Login di sini</a>
    </div>
  <?php endif; ?>
</div>
</body>
</html>