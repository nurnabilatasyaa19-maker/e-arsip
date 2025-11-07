<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  verify_csrf();

  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password'])) {

    secure_regenerate_session();

    $_SESSION['user'] = [
      'id' => $user['id'],
      'username' => $user['username'],
      'full_name' => $user['full_name'],
      'role_id' => $user['role_id']
    ];

    if (!empty($_POST['remember'])) {
      remember_me_create($pdo, $user['id']);
    }

    header('Location: ../dashboard.php');
    exit;
  }

  $error = 'Login gagal — username atau password salah.';
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="../assets/css/form.css">
</head>

<body class="form-bg">
<div class="form-card">

  <h2><?= h(APP_NAME) ?></h2>
  <p>Silakan login untuk melanjutkan</p>

  <?php if(!empty($error)): ?>
    <div class="error"><?= h($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="username" placeholder="Username" required autofocus>
    <input type="password" name="password" placeholder="Password" required>
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <label class="remember-box">
      <input type="checkbox" name="remember"> Remember Me
    </label>

    <button type="submit">Masuk</button>
  </form>

  <a href="./register.php" class="link-center">Belum punya akun? Daftar</a>

</div>
</body>
</html>
