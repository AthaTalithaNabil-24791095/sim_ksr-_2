<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
require 'config/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username']   = $user['username'];
        $_SESSION['role']       = $user['role'];
        $_SESSION['id_user']    = $user['id_user'];
        $_SESSION['id_anggota'] = $user['id_anggota'];
        header("Location: index.php");
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — SIM KSR</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
  .card { border: none; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
  .btn-login { background: #c0392b; border: none; }
  .btn-login:hover { background: #a93226; }
  .brand { color: #c0392b; font-weight: 800; font-size: 1.5rem; }
</style>
</head>
<body>
<div class="card p-4">
  <div class="text-center mb-4">
    <div class="brand"> SIM KSR</div>
    <p class="text-muted small">Sistem Informasi Manajemen KSR Polinela</p>
  </div>
  <?php if ($error): ?>
    <div class="alert alert-danger py-2 small"><?= $error ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label fw-semibold">Username</label>
      <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold">Password</label>
      <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
    </div>
    <button type="submit" class="btn btn-login text-white w-100 fw-semibold">Login</button>
  </form>
  <div class="text-center mt-3">
  <a href="registrasi.php" class="text-decoration-none small fw-semibold" style="color:#c0392b;">Belum punya akun? Daftar di sini</a>
<div class="text-center mt-2">
  <a href="public/profil.php" class="text-muted small">← Kembali ke Halaman Publik</a>
</div>
</div>
</body>
</html>