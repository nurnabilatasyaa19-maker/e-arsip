<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

remember_me_check($pdo);
require_login();

$q = $_GET['q'] ?? '';
$cat = $_GET['category'] ?? '';
$tag = $_GET['tag'] ?? '';

$sql = 'SELECT d.*, c.name AS category_name, u.full_name FROM documents d
LEFT JOIN categories c ON d.category_id = c.id
LEFT JOIN users u ON d.uploaded_by = u.id
WHERE 1=1';
$params = [];
if ($q) { $sql .= ' AND (d.title LIKE ? OR d.original_name LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($cat) { $sql .= ' AND d.category_id = ?'; $params[] = $cat; }
$sql .= ' ORDER BY d.created_at DESC LIMIT 100';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$docs = $stmt->fetchAll();

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body class="app-bg">
<?php include 'includes/header.php'; ?>
<main class="container">
  <h2>Dashboard</h2>
  <section class="card">
    <form method="get" class="flex">
      <input name="q" placeholder="Cari judul atau nama file" value="<?= h($q) ?>">
      <select name="category">
        <option value="">-- Semua Kategori --</option>
        <?php foreach($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $cat==$c['id']? 'selected':'' ?>><?= h($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn">Cari</button>
      <?php if(can_manage()): ?><a href="./upload.php" class="btn">Upload</a><?php endif; ?>
    </form>
  </section>

  <section class="list">
    <?php if(empty($docs)): ?>
      <div class="empty">Tidak ada dokumen.</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Judul</th><th>File</th><th>Kategori</th><th>Uploader</th><th>Tgl</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach($docs as $d): ?>
          <tr>
            <td><?= h($d['title']) ?></td>
            <td><?= h($d['original_name']) ?></td>
            <td><?= h($d['category_name']) ?></td>
            <td><?= h($d['full_name']) ?></td>
            <td><?= h($d['created_at']) ?></td>
            <td>
                <a href="./files/view.php?id=<?= $d['id'] ?>" class="link">Lihat</a>
                <a href="./files/download.php?id=<?= $d['id'] ?>" class="link">Unduh</a>

                <?php if(can_manage()): ?>
                    <a href="./files/edit.php?id=<?= $d['id'] ?>" class="link">Edit</a>
                    <button type="button" class="link delete-btn" data-id="<?= $d['id'] ?>">Hapus</button>
                <?php endif; ?>
            </td>

          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
<!-- Modal Konfirmasi Delete -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h3>Konfirmasi Penghapusan</h3>
    <p>Apakah Anda yakin ingin menghapus dokumen ini? Tindakan ini tidak dapat dibatalkan.</p>
    <div class="modal-btns">
      <button id="cancelDelete" class="btn-cancel">Batal</button>
      <a id="confirmDelete" href="#" class="btn-confirm">Ya, Hapus</a>
    </div>
  </div>
</div>

<script src="./assets/js/script.js"></script>
</body>
</html>
