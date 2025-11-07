<?php
if (session_status() === PHP_SESSION_NONE) {
    $secure = defined('USE_HTTPS') && USE_HTTPS === true;
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'] ?? '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => (defined('COOKIE_SAMESITE') ? COOKIE_SAMESITE : 'Lax')
    ]);
    session_start();
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /auth/login.php');
        exit;
    }
}

function require_role($roles = []) {
    if (!is_logged_in() || !in_array($_SESSION['user']['role_id'], (array)$roles, true)) {
        http_response_code(403);
        echo "Akses ditolak.";
        exit;
    }
}

function user_role() {
    return $_SESSION['user']['role_id'] ?? null;
}

function can_manage() {
    return in_array(user_role(), [1,2], true);
}

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function secure_regenerate_session() {
    session_regenerate_id(true);
    $_SESSION['__created'] = time();
}

function enforce_session_timeout($seconds = 1800) {
    if (!isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = time();
        return;
    }
    if (time() - $_SESSION['last_activity'] > $seconds) {
        session_unset();
        session_destroy();
        header('Location: /auth/login.php?timeout=1');
        exit;
    }
    $_SESSION['last_activity'] = time();
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    $t = csrf_token();
    return '<input type="hidden" name="csrf_token" value="'.h($t).'">';
}
function verify_csrf() {
    $post = $_POST['csrf_token'] ?? '';
    if (!$post || !hash_equals($_SESSION['csrf_token'] ?? '', $post)) {
        http_response_code(400);
        die('CSRF token invalid');
    }
}

function remember_me_create($pdo, $user_id) {
    $token = bin2hex(random_bytes(32));
    $token_hash = hash('sha256', $token);
    $expiry = time() + (30 * 24 * 3600); // 30 days

    $stmt = $pdo->prepare("INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, FROM_UNIXTIME(?))");
    $stmt->execute([$user_id, $token_hash, $expiry]);

    setcookie('remember', $user_id . '|' . $token, $expiry, '/', $_SERVER['HTTP_HOST'] ?? '', defined('USE_HTTPS') && USE_HTTPS, true);
}

function remember_me_check($pdo) {
    if (is_logged_in()) return;
    if (!empty($_COOKIE['remember'])) {
        list($user_id, $token) = explode('|', $_COOKIE['remember'], 2) + [null,null];
        if (!$user_id || !$token) return;
        $token_hash = hash('sha256', $token);
        $stmt = $pdo->prepare("SELECT * FROM remember_tokens WHERE user_id = ? AND token_hash = ? AND expires_at > NOW() LIMIT 1");
        $stmt->execute([$user_id, $token_hash]);
        $row = $stmt->fetch();
        if ($row) {
            // login user
            $u = $pdo->prepare('SELECT id, username, full_name, role_id FROM users WHERE id = ? LIMIT 1');
            $u->execute([$user_id]);
            $user = $u->fetch();
            if ($user) {
                $_SESSION['user'] = $user;
                secure_regenerate_session();
                return;
            }
        }
    }
}

function remember_me_forget($pdo, $user_id = null) {
    if (!empty($_COOKIE['remember'])) {
        setcookie('remember', '', time()-3600, '/', $_SERVER['HTTP_HOST'] ?? '', defined('USE_HTTPS') && USE_HTTPS, true);
    }
    if ($user_id) {
        $pdo->prepare("DELETE FROM remember_tokens WHERE user_id = ?")->execute([$user_id]);
    }
}

function log_action($pdo, $user_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt = $pdo->prepare('INSERT INTO logs (user_id, action, ip) VALUES (?, ?, ?)');
    $stmt->execute([$user_id, $action, $ip]);
}
