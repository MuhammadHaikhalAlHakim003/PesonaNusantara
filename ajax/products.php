<?php
// AJAX Handler untuk operasi produk
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/Product.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$productModel = new Product();

switch ($action) {
    case 'related':
        getRelatedProducts();
        break;
    
    case 'search':
        searchProducts();
        break;
    
    case 'delete':
        deleteProduct();
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getRelatedProducts() {
    global $productModel;
    
    $categoryId = (int)($_GET['category'] ?? 0);
    $excludeId = (int)($_GET['exclude'] ?? 0);
    
    if ($categoryId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid category']);
        return;
    }
    
    $products = $productModel->getByCategory($categoryId);
    
    // Filter out the current product and limit to 4
    $relatedProducts = array_filter($products, function($product) use ($excludeId) {
        return $product['id'] != $excludeId;
    });
    
    $relatedProducts = array_slice($relatedProducts, 0, 4);
    
    // Format products for JSON response
    $formattedProducts = array_map(function($product) {
        return [
            'id' => $product['id'],
            'name' => htmlspecialchars($product['name']),
            'price' => $product['price'],
            'price_formatted' => formatPrice($product['price']),
            'category_name' => htmlspecialchars($product['category_name']),
            'image' => $product['image'] ? UPLOAD_URL . $product['image'] : 'assets/img/no-image.jpg'
        ];
    }, $relatedProducts);
    
    echo json_encode([
        'success' => true,
        'products' => array_values($formattedProducts)
    ]);
}

function searchProducts() {
    global $productModel;
    
    $keyword = $_GET['q'] ?? '';
    
    if (empty($keyword)) {
        echo json_encode(['success' => false, 'message' => 'Keyword required']);
        return;
    }
    
    $products = $productModel->search($keyword);
    
    $formattedProducts = array_map(function($product) {
        return [
            'id' => $product['id'],
            'name' => htmlspecialchars($product['name']),
            'price' => $product['price'],
            'price_formatted' => formatPrice($product['price']),
            'category_name' => htmlspecialchars($product['category_name']),
            'description' => htmlspecialchars(substr($product['description'], 0, 100)) . '...',
            'image' => $product['image'] ? UPLOAD_URL . $product['image'] : 'assets/img/no-image.jpg'
        ];
    }, $products);
    
    echo json_encode([
        'success' => true,
        'products' => $formattedProducts
    ]);
}

function deleteProduct() {
    // Require admin access
    requireAdmin();
    
    global $productModel;
    
    $productId = (int)($_POST['product_id'] ?? 0);
    
    if ($productId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        return;
    }
    
    $result = $productModel->delete($productId);
    echo json_encode($result);
}
