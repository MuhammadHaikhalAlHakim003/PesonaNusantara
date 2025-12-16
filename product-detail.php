<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/functions.php';
require_once 'includes/Product.php';

if (!isset($_GET['id'])) {
    redirect('/products.php');
}

$productModel = new Product();
$product = $productModel->getById($_GET['id']);

if (!$product) {
    redirect('/products.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Product Detail Section -->
    <section class="section">
        <div class="container">
            <div class="product-detail">
                <div class="product-detail-image">
                    <?php if ($product['image']): ?>
                        <img src="<?php echo UPLOAD_URL . $product['image']; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php else: ?>
                        <img src="assets/img/no-image.jpg" alt="No Image">
                    <?php endif; ?>
                </div>

                <div class="product-detail-info">
                    <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="product-price-large"><?php echo formatPrice($product['price']); ?></p>
                    
                    <div class="product-stock">
                        <?php if ($product['stock'] > 0): ?>
                            <span class="stock-available">Stok Tersedia (<?php echo $product['stock']; ?> unit)</span>
                        <?php else: ?>
                            <span class="stock-unavailable">Stok Habis</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-description">
                        <h3>Deskripsi Produk</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <?php if ($product['stock'] > 0): ?>
                        <?php if (isLoggedIn()): ?>
                            <div class="product-purchase">
                                <div class="quantity-selector">
                                    <label for="quantity">Jumlah:</label>
                                    <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                </div>
                                <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>)">
                                    Tambah ke Keranjang
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="product-login-required">
                                <p>Silakan <a href="login.php">login</a> untuk membeli produk ini.</p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="section bg-light">
        <div class="container">
            <h2 class="section-title">Produk Terkait</h2>
            <div class="product-grid" id="relatedProducts">
                <!-- Will be loaded via JavaScript/AJAX -->
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
        // Load related products via AJAX
        document.addEventListener('DOMContentLoaded', function() {
            loadRelatedProducts(<?php echo $product['category_id']; ?>, <?php echo $product['id']; ?>);
        });

        function addToCart(productId) {
            const quantity = document.getElementById('quantity').value;
            
            fetch('ajax/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=add&product_id=${productId}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', 'Produk berhasil ditambahkan ke keranjang');
                    updateCartCount();
                } else {
                    showAlert('error', data.message || 'Gagal menambahkan produk');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'Terjadi kesalahan');
            });
        }

        function loadRelatedProducts(categoryId, excludeId) {
            fetch(`ajax/products.php?action=related&category=${categoryId}&exclude=${excludeId}`)
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('relatedProducts');
                    if (data.success && data.products.length > 0) {
                        container.innerHTML = data.products.map(product => `
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="${product.image || 'assets/img/no-image.jpg'}" alt="${product.name}">
                                </div>
                                <div class="product-info">
                                    <span class="product-category">${product.category_name}</span>
                                    <h3 class="product-title">${product.name}</h3>
                                    <p class="product-price">${product.price_formatted}</p>
                                    <a href="product-detail.php?id=${product.id}" class="btn btn-primary btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        `).join('');
                    } else {
                        container.innerHTML = '<p>Tidak ada produk terkait.</p>';
                    }
                });
        }
    </script>
</body>
</html>
