<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = '';

if (isset($_POST['login'])) {
    include 'koneksi.php';
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = MD5($_POST['password']);

    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($cek) == 1) {
        $data = mysqli_fetch_array($cek);
        $_SESSION['username'] = $data['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $pesan = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - CatatUang</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { background: #f0f2f5; }
    .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .login-box { background: white; padding: 36px 32px; border-radius: 6px; width: 380px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .login-box h4 { margin-bottom: 4px; }
    .login-box .sub { color: #6c757d; font-size: 13px; margin-bottom: 24px; }
  </style>
</head>
<body>
<div class="login-wrap">
  <div class="login-box">
    <h4 class="fw-bold text-primary">CatatUang</h4>
    <p class="sub">Aplikasi Pencatatan Pengeluaran</p>

    <?php if ($pesan): ?>
      <div class="alert alert-danger py-2" style="font-size:13px;"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold" style="font-size:13px;">Username</label>
        <input type="text" name="username" class="form-control form-control-sm" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold" style="font-size:13px;">Password</label>
        <input type="password" name="password" class="form-control form-control-sm" required>
      </div>
      <button type="submit" name="login" class="btn btn-primary btn-sm w-100 mt-1">Masuk</button>
    </form>

    <p class="text-center text-muted mt-3" style="font-size:12px;">
      Default login: <strong>admin</strong> / <strong>admin123</strong>
    </p>
  </div>
</div>
</body>
</html>
