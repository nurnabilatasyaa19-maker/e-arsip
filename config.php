<?php
session_start();

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'e_arsip');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'E-Arsip');
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB

define('USE_HTTPS', false);
define('COOKIE_SAMESITE', 'Lax'); // <-- ini yang wajib ada

$ALLOWED_MIME = [
  'application/pdf',
  'application/msword',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

if (!is_dir(UPLOAD_DIR)) {
  mkdir(UPLOAD_DIR, 0755, true);
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

remember_me_check($pdo);
