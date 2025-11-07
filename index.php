<?php
require_once 'config.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
  header('Location: ./dashboard.php'); 
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= h(APP_NAME) ?> - Home</title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body class="bg">
  <header class="topbar">
    <div class="container">
      <h1 class="logo">E-Arsip</h1>
      <nav><a href="./auth/login.php" class="btn small">Login</a></nav>
    </div>
  </header>
  <section class="hero">
    <div class="container">
      <h2>Pengelolaan Arsip Dokumen</h2>
      <p>Upload, cari, dan kelola arsip PDF/DOC dengan kontrol akses dan kategori.</p>
      <a href="./auth/login.php" class="btn">Masuk / Kelola Arsip</a>
    </div>
  </section>
  <footer class="footer">&copy; <?= date('Y') ?> <?= h(APP_NAME) ?></footer>
</body>
</html>
