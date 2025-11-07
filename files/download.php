<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM documents WHERE id=?'); $stmt->execute([$id]); $d = $stmt->fetch();
if(!$d) die('Dokumen tidak ditemukan.');
$filepath = UPLOAD_DIR . '/' . $d['filename'];
if(!file_exists($filepath)) die('File tidak ditemukan di server.');

log_action($pdo, $_SESSION['user']['id'], 'download dokumen: ' . $d['title']);

header('Content-Description: File Transfer');
header('Content-Type: ' . $d['mime']);
header('Content-Disposition: attachment; filename="' . basename($d['original_name']) . '"');
header('Content-Length: ' . $d['size']);
readfile($filepath);
exit;
