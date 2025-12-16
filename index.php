<?php
require_once 'config.php';
require_once 'includes/Database.php';
require_once 'includes/functions.php';
require_once 'includes/Category.php';
require_once 'includes/Product.php';

$categoryModel = new Category();
$productModel = new Product();

$categories = $categoryModel->getAll();
$products = $productModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesona Nusantara - Beranda</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang di Pesona Nusantara</h1>
            <p class="hero-subtitle">Jelajahi kekayaan budaya dan produk tradisional Indonesia</p>
            <a href="products.php" class="btn btn-primary">Lihat Produk</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="section">
        <div class="container">
            <div class="about-content">
                <h2 class="section-title">Tentang Pesona Nusantara</h2>
                <p>Pesona Nusantara adalah platform e-commerce terpercaya yang berkomitmen untuk melestarikan dan mempromosikan kekayaan budaya tradisional Indonesia ke seluruh dunia. Kami menyediakan koleksi lengkap produk-produk autentik dari berbagai daerah di Indonesia, mulai dari batik, kerajinan tangan, makanan khas daerah, pakaian adat, hingga aksesoris tradisional yang memiliki nilai seni dan budaya tinggi.</p>
                
                <p>Dengan visi untuk menjadi jembatan antara pengrajin lokal dan konsumen global, Pesona Nusantara menghadirkan pengalaman berbelanja yang autentik dan bermakna. Setiap produk yang kami tawarkan telah melalui proses kurasi ketat untuk memastikan kualitas terbaik dan keaslian budaya. Kami percaya bahwa melalui perdagangan yang adil dan berkelanjutan, kita dapat memberdayakan pengrajin lokal sambil memperkenalkan kekayaan warisan budaya Nusantara kepada pasar global.</p>
                
                <p>Pesona Nusantara tidak hanya sekadar platform belanja, tetapi juga menjadi wadah edukasi tentang kekayaan budaya Indonesia. Setiap pembelian Anda berkontribusi langsung dalam melestarikan tradisi, mendukung komunitas lokal, dan menjaga kelestarian seni dan kerajinan tradisional untuk generasi mendatang. Kami mengundang Anda untuk menjadi bagian dari gerakan global dalam menghargai dan merayakan keindahan Pesona Nusantara.</p>
                
                <div class="about-button-container">
                    <a href="about.php" class="btn btn-secondary">Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section bg-light">
        <div class="container">
            <h2 class="section-title">Kategori Produk</h2>
            <div class="category-grid" id="categoryGrid">
                <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                    <a href="products.php?category=<?php echo $category['id']; ?>" class="btn btn-secondary">Lihat Produk</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Produk Unggulan</h2>
            <div class="product-grid" id="productGrid">
                <?php 
                $featuredProducts = array_slice($products, 0, 6);
                foreach ($featuredProducts as $product): 
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($product['image']): ?>
                            <img src="<?php echo UPLOAD_URL . $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <img src="assets/img/no-image.jpg" alt="No Image">
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
