<?php
// HALAMAN LOGIN
session_start();
error_reporting(0);
require_once 'config.php';

// kalau sudah login, langsung ke dashboard
if (isset($_SESSION['login'])) {
  header("location: admin/dashboard.php");
  exit;
}

$error = "";
if (isset($_POST['clogin'])) {
  $db = new Database();
  $user = esc($_POST['tuser']);
  $pass = md5($_POST['tpass']);

  // cek username + password di tabel users (pakai class Database)
  if ($db->countWhere("users", ['username' => $user, 'password' => $pass]) > 0) {
    $data = $db->get("users", ['username' => $user]);

    // simpan data login ke session
    $_SESSION['login'] = true;
    $_SESSION['nama'] = $data['nama'];
    header("location: admin/dashboard.php");
    exit;
  }
  $error = "Username atau password salah.";
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | Donasi Panti Asuhan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="assets/css/adminlte.min.css" />
  </head>
  <body class="login-page bg-body-secondary">
    <div class="login-box">
      <div class="login-logo">
        <a href="index.php"><b>Donasi</b> Panti Asuhan</a>
      </div>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Silakan login untuk memulai</p>

          <?php if ($error != "") { ?>
            <div class="alert alert-danger py-2"><?= h($error) ?></div>
          <?php } ?>

          <form action="" method="post">
            <div class="input-group mb-3">
              <input type="text" name="tuser" class="form-control" placeholder="Username" required autofocus />
              <div class="input-group-text"><span class="bi bi-person-fill"></span></div>
            </div>
            <div class="input-group mb-3">
              <input type="password" name="tpass" class="form-control" placeholder="Password" required />
              <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            </div>
            <div class="d-grid">
              <input type="submit" name="clogin" value="Login" class="btn btn-primary" />
            </div>
          </form>
        </div>
      </div>
    </div>
  </body>
</html>
