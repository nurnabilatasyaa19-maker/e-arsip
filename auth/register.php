<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

remember_me_check($pdo);

if (is_logged_in()) {
  header('Location: /dashboard.php');
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $full_name = trim($_POST['full_name'] ?? '');
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['password2'] ?? '';

  if ($password !== $password2) {
    $error = 'Password tidak sama.';
  } else {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->fetch()) {
      $error = 'Username sudah terdaftar.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $role_id = 2;

      $insert = $pdo->prepare("INSERT INTO users (username, password, full_name, role_id) VALUES (?, ?, ?, ?)");
      $insert->execute([$username, $hash, $full_name, $role_id]);

      header('Location: ./login.php?registered=1');
      exit;
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar - <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="../assets/css/form.css">
</head>

<body class="form-bg">

<div class="form-card">

  <h2>Buat Akun Baru</h2>
  <p>Silahkan isi data di bawah</p>

  <?php if(!empty($error)): ?>
    <div class="error"><?= h($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="full_name" placeholder="Nama Lengkap" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="password2" placeholder="Ulangi Password" required>

    <button type="submit">Daftar Akun</button>
  </form>

  <a href="./login.php" class="link-center">Sudah punya akun? Login</a>

</div>

</body>
</html>
