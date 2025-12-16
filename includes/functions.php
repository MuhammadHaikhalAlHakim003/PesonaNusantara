<?php
// Helper Functions

// Redirect function
function redirect($url) {
    $url = ltrim($url, '/');
    header("Location: " . BASE_URL . $url);
    exit;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
}

// Require admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        redirect('/index.php');
    }
}

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Format price
function formatPrice($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

// Format date
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

// Get current user
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Show alert
function setAlert($type, $message) {
    $_SESSION['alert'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Display and clear alert
function showAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        $class = $alert['type'] === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
        echo '<div class="' . $class . ' px-4 py-3 rounded mb-4">' . $alert['message'] . '</div>';
        unset($_SESSION['alert']);
    }
}

// Generate CSRF Token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF Token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Upload file
function uploadFile($file, $allowedTypes = ['image/jpeg', 'image/png', 'image/gif']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE => 'File terlalu besar (melebihi batas server)',
            UPLOAD_ERR_FORM_SIZE => 'File terlalu besar (melebihi batas form)',
            UPLOAD_ERR_PARTIAL => 'File upload tidak lengkap',
            UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diupload',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder temp tidak ditemukan',
            UPLOAD_ERR_CANT_WRITE => 'Tidak bisa write ke disk',
            UPLOAD_ERR_EXTENSION => 'Ekstensi file tidak diizinkan'
        ];
        return ['success' => false, 'message' => $uploadErrors[$file['error']] ?? 'Upload error'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipe file tidak didukung. Gunakan JPG, PNG, atau GIF'];
    }
    
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File terlalu besar. Maksimal 2MB'];
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (!in_array($extension, $allowedExtensions)) {
        return ['success' => false, 'message' => 'Ekstensi file tidak didukung'];
    }
    
    $filename = uniqid('prod_', true) . '_' . time() . '.' . $extension;
    $destination = UPLOAD_DIR . $filename;
    
    // Ensure upload directory exists and is writable
    if (!is_dir(UPLOAD_DIR)) {
        if (!mkdir(UPLOAD_DIR, 0777, true)) {
            return ['success' => false, 'message' => 'Tidak bisa membuat folder upload'];
        }
    }
    
    if (!is_writable(UPLOAD_DIR)) {
        return ['success' => false, 'message' => 'Folder upload tidak memiliki permission write'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Verify file exists after upload
        if (file_exists($destination)) {
            return ['success' => true, 'filename' => $filename];
        } else {
            return ['success' => false, 'message' => 'File tidak tersimpan dengan benar'];
        }
    }
    
    return ['success' => false, 'message' => 'Gagal memindahkan file. Periksa permission folder'];
}

// Delete file
function deleteFile($filename) {
    if (empty($filename)) {
        return false;
    }
    
    $filepath = UPLOAD_DIR . $filename;
    if (file_exists($filepath)) {
        return @unlink($filepath); // @ untuk suppress warning
    }
    return false;
}
