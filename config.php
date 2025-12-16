<?php
// Configuration file untuk koneksi database dan konstanta aplikasi

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'pesonanusantara');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Configuration
define('BASE_URL', 'http://localhost/PesonaNusantara/');
define('UPLOAD_DIR', __DIR__ . '/assets/uploads/');
define('UPLOAD_URL', BASE_URL . 'assets/uploads/');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Jakarta');
