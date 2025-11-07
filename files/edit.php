<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

remember_me_check($pdo);
require_login();

if(!can_manage()){ die("Akses ditolak"); }

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if (!$doc) { die("Dokumen tidak ditemukan."); }

$categories = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $category_id = $_POST['category_id'] ?: null;

  $update = $pdo->prepare("UPDATE documents SET title=?, category_id=? WHERE id=?");
  $update->execute([$title, $category_id, $id]);

  header("Location: ../dashboard.php?updated=1");
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Dokumen - <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="../assets/css/form.css">
</head>
<body class="form-bg">

<div class="form-card">
  <h2>Edit Dokumen</h2>

  <form method="post">
    <label>Judul Dokumen</label>
    <input type="text" name="title" value="<?= h($doc['title']) ?>" required>

    <label>Kategori</label>
    <select name="category_id">
      <option value="">(Tanpa Kategori)</option>
      <?php foreach($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id']==$doc['category_id'] ? 'selected':'' ?>>
          <?= h($c['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <button type="submit">Simpan Perubahan</button>
  </form>

  <a href="../dashboard.php" class="link-center">Kembali ke Dashboard</a>
</div>

</body>
</html>
