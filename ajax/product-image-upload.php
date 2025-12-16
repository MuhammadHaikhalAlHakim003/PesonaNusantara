<?php
/**
 * AJAX endpoint untuk handle product image upload
 * Gambar di-upload langsung dan nama file di-return ke client
 * Tidak bersandar pada session yang bisa hilang
 */

require_once '../config.php';
require_once '../includes/functions.php';

// Only accept AJAX POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!isset($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No image file provided']);
    exit;
}

// Upload image
$result = uploadFile($_FILES['image']);

if ($result['success']) {
    echo json_encode([
        'success' => true,
        'message' => 'Image uploaded successfully',
        'filename' => $result['filename'],
        'url' => UPLOAD_URL . $result['filename']
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $result['message']
    ]);
}
?>
