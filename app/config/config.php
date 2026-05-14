<?php

/**
 * ============================================================
 *  File    : app/config/config.php
 *  Fungsi  : Konfigurasi global aplikasi
 * ============================================================
 */

// ------------------------------------------------------------
// Identitas Aplikasi
// ------------------------------------------------------------
define('APP_NAME', 'Absensi 10 PPLG 1');
define('SCHOOL_NAME', 'Kelas 10 PPLG 1');
define('APP_VERSION', '1.0.0');

// ------------------------------------------------------------
// URL & Path
// ------------------------------------------------------------
define('BASE_URL', 'http://localhost/absensi_sekolah');
define('BASE_PATH', __DIR__ . '/../../');
define('VIEW_PATH', BASE_PATH . 'views/');
define('UPLOAD_PATH', BASE_PATH . 'public/uploads/');

// ------------------------------------------------------------
// Timezone
// ------------------------------------------------------------
date_default_timezone_set('Asia/Jakarta');

// ------------------------------------------------------------
// Keamanan Session
// Catatan: ini_set session HARUS dipanggil sebelum session_start()
// Gunakan session_set_cookie_params() yang aman dipanggil kapanpun
// ------------------------------------------------------------
define('SESSION_LIFETIME', 3600 * 8);

if (session_status() === PHP_SESSION_NONE) {
    // Set parameter cookie session (boleh sebelum session_start)
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ------------------------------------------------------------
// Environment
// ------------------------------------------------------------
define('APP_ENV', 'development');

if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ------------------------------------------------------------
// Upload
// ------------------------------------------------------------
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2 MB

define('ALLOWED_IMG_TYPES', [
    'image/jpeg',
    'image/png',
    'image/webp'
]);

?>