<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
?>
<header class="topbar">
  <div class="container">
    <div class="left">
      <a class="logo" href="./dashboard.php">E-Arsip</a>
    </div>
    <nav class="right">
      <?php if(is_logged_in()): ?>
        <span class="user">Halo, <?= h($_SESSION['user']['full_name'] ?? $_SESSION['user']['username']) ?></span>
        <a href="./auth/logout.php" class="btn small ghost">Logout</a>
      <?php else: ?>
        <a href="./auth/login.php" class="btn small">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
