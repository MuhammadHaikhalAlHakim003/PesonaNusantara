<?php
// AJAX Handler untuk operasi keranjang belanja
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Pastikan user sudah login
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Anda harus login terlebih dahulu']);
    exit;
}

// Initialize cart session if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        addToCart();
        break;
    
    case 'remove':
        removeFromCart();
        break;
    
    case 'update':
        updateCart();
        break;
    
    case 'get':
        getCart();
        break;
    
    case 'count':
        getCartCount();
        break;
    
    case 'clear':
        clearCart();
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function addToCart() {
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);
    
    if ($productId <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
        return;
    }
    
    // Check if product exists and has enough stock
    require_once '../includes/Product.php';
    $productModel = new Product();
    $product = $productModel->getById($productId);
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        return;
    }
    
    // Check current cart quantity
    $currentQuantity = $_SESSION['cart'][$productId] ?? 0;
    $newQuantity = $currentQuantity + $quantity;
    
    if ($newQuantity > $product['stock']) {
        echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi']);
        return;
    }
    
    $_SESSION['cart'][$productId] = $newQuantity;
    
    echo json_encode([
        'success' => true,
        'message' => 'Produk berhasil ditambahkan ke keranjang',
        'cart_count' => array_sum($_SESSION['cart'])
    ]);
}

function removeFromCart() {
    $productId = (int)($_POST['product_id'] ?? 0);
    
    if ($productId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
        return;
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Produk berhasil dihapus dari keranjang',
        'cart_count' => array_sum($_SESSION['cart'])
    ]);
}

function updateCart() {
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    
    if ($productId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
        return;
    }
    
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        // Check stock
        require_once '../includes/Product.php';
        $productModel = new Product();
        $product = $productModel->getById($productId);
        
        if ($quantity > $product['stock']) {
            echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi']);
            return;
        }
        
        $_SESSION['cart'][$productId] = $quantity;
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Keranjang berhasil diupdate',
        'cart_count' => array_sum($_SESSION['cart'])
    ]);
}

function getCart() {
    if (empty($_SESSION['cart'])) {
        echo json_encode(['success' => true, 'cart' => [], 'total' => 0]);
        return;
    }
    
    require_once '../includes/Product.php';
    $productModel = new Product();
    
    $cartItems = [];
    $total = 0;
    
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $product = $productModel->getById($productId);
        if ($product) {
            $subtotal = $product['price'] * $quantity;
            $cartItems[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'image' => $product['image']
            ];
            $total += $subtotal;
        }
    }
    
    echo json_encode([
        'success' => true,
        'cart' => $cartItems,
        'total' => $total
    ]);
}

function getCartCount() {
    $count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
    echo json_encode(['success' => true, 'count' => $count]);
}

function clearCart() {
    $_SESSION['cart'] = [];
    echo json_encode(['success' => true, 'message' => 'Keranjang berhasil dikosongkan']);
}
