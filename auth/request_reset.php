<?php
require_once '../config.php';
verify_csrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $token = generate_token(32);

    $stmt = $pdo->prepare("UPDATE users SET reset_token=?, reset_expires=DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE email=?");
    $stmt->execute([$token, $email]);

    echo "Link reset: https://yourdomain.com/auth/reset.php?token=$token";
}
?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<label>Email<input name="email" required></label>
<button>Kirim Link Reset</button>
</form>
