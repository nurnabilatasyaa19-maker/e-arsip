<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

remember_me_check($pdo);
require_login();

if(!can_manage()){ die('Akses ditolak.'); }

$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $category_id = $_POST['category'] ?: null;
  $tags_input = trim($_POST['tags'] ?? '');
  $file = $_FILES['file'] ?? null;

  if (!$title || !$file) { $err = 'Judul dan file wajib diisi.'; }
  else {
    global $ALLOWED_MIME;
    if ($file['error'] !== UPLOAD_ERR_OK) { $err = 'Upload gagal.'; }
    elseif ($file['size'] > MAX_FILE_SIZE) { $err = 'File melebihi batas ukuran.'; }
    else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);
      if (!in_array($mime, $ALLOWED_MIME)) { $err = 'Tipe file tidak diperbolehkan.'; }
      else {
        $pdo->beginTransaction();
        try {
          $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
          $uniq = bin2hex(random_bytes(8));
          $stored = $uniq . '.' . $ext;
          move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $stored);

          $stmt = $pdo->prepare('SELECT id, version FROM documents WHERE title = ? ORDER BY version DESC LIMIT 1');
          $stmt->execute([$title]);
          $prev = $stmt->fetch();
          $parent_id = $prev ? $prev['id'] : null;
          $version = $prev ? $prev['version'] + 1 : 1;

          $ins = $pdo->prepare('INSERT INTO documents (title, filename, original_name, mime, size, category_id, uploaded_by, parent_id, version) VALUES (?,?,?,?,?,?,?,?,?)');
          $ins->execute([$title, $stored, $file['name'], $mime, $file['size'], $category_id, $_SESSION['user']['id'], $parent_id, $version]);
          $doc_id = $pdo->lastInsertId();

          if ($tags_input) {
            $tags = array_filter(array_map('trim', explode(',', $tags_input)));
            foreach($tags as $t){
              $s = $pdo->prepare('SELECT id FROM tags WHERE name = ? LIMIT 1'); $s->execute([$t]); $tg = $s->fetch();
              if(!$tg){ $p = $pdo->prepare('INSERT INTO tags (name) VALUES (?)'); $p->execute([$t]); $tag_id = $pdo->lastInsertId(); }
              else $tag_id = $tg['id'];

              $p2 = $pdo->prepare('INSERT IGNORE INTO document_tags (document_id, tag_id) VALUES (?,?)');
              $p2->execute([$doc_id, $tag_id]);
            }
          }

          log_action($pdo, $_SESSION['user']['id'], 'upload dokumen: ' . $title);
          $pdo->commit();
          $success = 'File berhasil diupload.';
        } catch (Exception $e) {
          $pdo->rollBack();
          $err = 'Gagal menyimpan file: ' . $e->getMessage();
        }
      }
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Upload - <?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body class="app-bg">
<?php include 'includes/header.php'; ?>
<main class="container">
  <h2>Upload Dokumen</h2>
  <section class="card">
    <?php if(!empty($err)): ?><div class="error"><?= h($err) ?></div><?php endif; ?>
    <?php if(!empty($success)): ?><div class="success"><?= h($success) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
      <label>Judul<input name="title" required></label>
      <label>File<input type="file" name="file" accept=".pdf,.doc,.docx" required></label>
      <label>Kategori
        <select name="category">
          <option value="">-- pilih --</option>
          <?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>"><?= h($c['name']) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Tags (pisah dengan koma)<input name="tags" placeholder="misal: BA, Rapat"></label>
      <div class="actions"><button class="btn">Upload</button> <a href="./dashboard.php" class="btn ghost">Batal</a></div>
    </form>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
