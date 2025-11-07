<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

remember_me_check($pdo);
require_login();

if(!can_manage()){ die("Akses ditolak"); }

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT filename FROM documents WHERE id=?");
$stmt->execute([$id]);
$doc = $stmt->fetch();

if($doc){
  $file = __DIR__ . '/../uploads/' . $doc['filename'];
  if (file_exists($file)) {
    unlink($file);
  }

  $del = $pdo->prepare("DELETE FROM documents WHERE id=?");
  $del->execute([$id]);
}

header("Location: ../dashboard.php?deleted=1");
exit;
