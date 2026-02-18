<?php
require_once __DIR__ . '/functions.php';
if (current_user()) {
    header('Location: dashboard.php');
    exit;
}
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Login aplikasi CRUD buah">
  <title>Login | CRUD Buah</title>
  <link rel="stylesheet" href="app.css">
</head>
<body>
  <main style="min-height:100vh;display:grid;place-items:center;">
    <section class="card" style="max-width:420px;width:100%" aria-labelledby="judul-login">
      <h1 id="judul-login">Login</h1>
      <p class="small">Admin: <b>admin/admin123</b> | User: <b>siswa/siswa123</b></p>
      <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form action="auth.php" method="post">
        <label for="username">Username</label>
        <input id="username" name="username" required pattern="[A-Za-z0-9_]{3,20}" aria-label="Masukkan username">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required minlength="6" aria-label="Masukkan password">
        <button style="margin-top:12px" type="submit">Masuk</button>
      </form>
    </section>
  </main>
</body>
</html>
