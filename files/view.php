<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

remember_me_check($pdo);
require_login();

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT d.*, u.full_name FROM documents d LEFT JOIN users u ON d.uploaded_by=u.id WHERE d.id=?');
$stmt->execute([$id]); $d = $stmt->fetch();
if(!$d) die('Dokumen tidak ditemukan.');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= h($d['title']) ?> - <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="app-bg">
<?php include __DIR__ . '/../includes/header.php'; ?>
<main class="container">
  <h2><?= h($d['title']) ?></h2>
  <div class="card">
    <p><strong>Nama file:</strong> <?= h($d['original_name']) ?></p>
    <p><strong>Tipe:</strong> <?= h($d['mime']) ?> — <strong>Ukuran:</strong> <?= number_format($d['size']) ?> bytes</p>
    <p><strong>Uploader:</strong> <?= h($d['full_name']) ?></p>
    <p><strong>Versi:</strong> <?= h($d['version']) ?></p>

    <div class="actions">
      <a href="./download.php?id=<?= $d['id'] ?>" class="btn">Unduh</a>
      <a href="../dashboard.php" class="btn ghost">Kembali</a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
