<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/functions.php';
require_once 'includes/Product.php';
require_once 'includes/Category.php';

$productModel = new Product();
$categoryModel = new Category();

$categories = $categoryModel->getAll();

// Get filter parameters
$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : null;
$searchQuery = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Get products based on filters
if ($searchQuery) {
    $products = $productModel->search($searchQuery);
} elseif ($categoryFilter) {
    $products = $productModel->getByCategory($categoryFilter);
} else {
    $products = $productModel->getAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Produk Kami</h1>
            <p>Jelajahi koleksi produk tradisional Indonesia</p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="section">
        <div class="container">
            <div class="products-layout">
                <!-- Left Sidebar -->
                <aside class="products-sidebar">
                    <div class="sidebar-content">
                        <!-- Categories Section -->
                        <div class="filter-section">
                            <h3 class="filter-title">Kategori Produk</h3>
                            <div class="category-filter-vertical">
                                <a href="products.php" class="filter-item <?php echo !$categoryFilter ? 'active' : ''; ?>">
                                    <span class="filter-dot"></span>
                                    Semua
                                </a>
                                <?php foreach ($categories as $category): ?>
                                    <a href="products.php?category=<?php echo $category['id']; ?>" 
                                       class="filter-item <?php echo $categoryFilter == $category['id'] ? 'active' : ''; ?>">
                                        <span class="filter-dot"></span>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Search Section -->
                        <div class="filter-section">
                            <h3 class="filter-title">Pencarian</h3>
                            <form method="GET" action="" class="sidebar-search-form">
                                <input type="text" name="search" class="sidebar-search-input" placeholder="Cari produk..." 
                                       value="<?php echo htmlspecialchars($searchQuery); ?>">
                                <button type="submit" class="sidebar-search-btn">
                                    🔍
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <!-- Main Content -->
                <div class="products-content">
                    <!-- Search Result Info -->
                    <?php if ($searchQuery): ?>
                        <div class="search-result-info">
                            Hasil pencarian untuk: <strong><?php echo htmlspecialchars($searchQuery); ?></strong>
                        </div>
                    <?php endif; ?>

                    <!-- Products Grid -->
                    <div class="products-main">
                <?php if (empty($products)): ?>
                    <div class="no-products">
                        <div class="no-products-icon">📦</div>
                        <p>Tidak ada produk yang ditemukan.</p>
                        <a href="products.php" class="btn btn-secondary">Lihat Semua Produk</a>
                    </div>
                <?php else: ?>
                    <div class="product-grid" id="productGrid">
                        <?php foreach ($products as $product): ?>
                        <div class="product-card" data-product-id="<?php echo $product['id']; ?>">
                            <div class="product-image">
                                <?php if ($product['image']): ?>
                                    <img src="<?php echo UPLOAD_URL . $product['image']; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <img src="assets/img/no-image.jpg" alt="No Image">
                                <?php endif; ?>
                                
                                <?php if ($product['stock'] < 10): ?>
                                    <span class="product-badge">Stok Terbatas</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...</p>
                                <div class="product-footer">
                                    <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
