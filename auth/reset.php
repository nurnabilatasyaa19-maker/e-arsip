<?php
require_once '../config.php';
verify_csrf();

$token = $_GET['token'] ?? '';
$stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token=? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) die("Token tidak valid atau kadaluarsa.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password=?, reset_token=NULL WHERE id=?");
    $stmt->execute([$new, $user['id']]);
    echo "Password berhasil diperbarui.";
    exit;
}
?>

<form method="post">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<label>Password baru <input type="password" name="password" required></label>
<button>Reset</button>
</form>
