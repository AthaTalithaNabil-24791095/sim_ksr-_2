<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

require 'config/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($koneksi, "SELECT id_user, username, password, role, id_anggota FROM users WHERE username=?");

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result($stmt, $id_user, $username_db, $password_db, $role, $id_anggota);

    if (mysqli_stmt_fetch($stmt)) {

        if (password_verify($password, $password_db)) {

            $_SESSION['username'] = $username_db;
            $_SESSION['role'] = $role;
            $_SESSION['id_user'] = $id_user;
            $_SESSION['id_anggota'] = $id_anggota;

            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }

    } else {
        $error = "Username atau password salah!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SIM KSR</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
max-width:400px;
width:100%;
border:none;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.btn-login{
background:#c0392b;
color:#fff;
}

.btn-login:hover{
background:#a93226;
color:#fff;
}
</style>

</head>
<body>

<div class="card p-4">

<h3 class="text-center mb-3">SIM KSR</h3>

<?php if($error!=""){ ?>
<div class="alert alert-danger">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="post">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-login w-100">
Login
</button>

</form>

<div class="text-center mt-3">
<a href="registrasi.php">Belum punya akun?</a>
</div>

<div class="text-center mt-2">
<a href="public/profil.php">← Halaman Publik</a>
</div>

</div>

</body>
</html>