<?php
require_once '../config.php';
require_once '../includes/Database.php';
require_once '../includes/functions.php';
require_once '../includes/Product.php';
require_once '../includes/Order.php';
require_once '../includes/Contact.php';

requireAdmin();

$productModel = new Product();
$orderModel = new Order();
$contactModel = new Contact();

// Get statistics
$products = $productModel->getAll();
$orders = $orderModel->getAll();
$contacts = $contactModel->getAll();
$orderStats = $orderModel->getStatistics();

$totalProducts = count($products);
$totalOrders = $orderStats['total_orders'];
$totalRevenue = $orderStats['total_revenue'];
$pendingOrders = $orderStats['pending_orders'];
$unreadContacts = count(array_filter($contacts, function($c) { return $c['is_read'] == 0; }));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pesona Nusantara</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-layout">
        <?php include '../includes/admin-sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Produk</h3>
                    <div class="stat-value"><?php echo $totalProducts; ?></div>
                    <a href="products.php" class="stat-link">Lihat Produk →</a>
                </div>

                <div class="stat-card">
                    <h3>Total Pesanan</h3>
                    <div class="stat-value"><?php echo $totalOrders; ?></div>
                    <a href="orders.php" class="stat-link">Lihat Pesanan →</a>
                </div>

                <div class="stat-card">
                    <h3>Total Pendapatan</h3>
                    <div class="stat-value"><?php echo formatPrice($totalRevenue); ?></div>
                </div>

                <div class="stat-card">
                    <h3>Pesanan Pending</h3>
                    <div class="stat-value"><?php echo $pendingOrders; ?></div>
                    <a href="orders.php?status=pending" class="stat-link">Lihat →</a>
                </div>

                <div class="stat-card">
                    <h3>Pesan Belum Dibaca</h3>
                    <div class="stat-value"><?php echo $unreadContacts; ?></div>
                    <a href="contacts.php" class="stat-link">Lihat Pesan →</a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="table-container">
                <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <h2>Pesanan Terbaru</h2>
                    <a href="orders.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $recentOrders = array_slice($orders, 0, 5);
                        foreach ($recentOrders as $order): 
                        ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                            <td><?php echo formatPrice($order['total_amount']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?php echo formatDate($order['created_at']); ?></td>
                            <td>
                                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Low Stock Products -->
            <div class="table-container" style="margin-top: 30px;">
                <div style="padding: 20px;">
                    <h2>Produk Stok Menipis</h2>
                </div>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $lowStockProducts = array_filter($products, function($p) { return $p['stock'] < 10; });
                        $lowStockProducts = array_slice($lowStockProducts, 0, 5);
                        
                        if (empty($lowStockProducts)): 
                        ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">Tidak ada produk dengan stok menipis</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($lowStockProducts as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                <td>
                                    <span class="badge badge-warning"><?php echo $product['stock']; ?></span>
                                </td>
                                <td><?php echo formatPrice($product['price']); ?></td>
                                <td>
                                    <a href="product-edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-secondary">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
