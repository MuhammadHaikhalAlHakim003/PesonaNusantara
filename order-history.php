<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/Database.php';
require_once 'includes/Order.php';

requireLogin();

$orderModel = new Order();
$orders = $orderModel->getByUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .section {
            flex: 1;
        }

        .order-history-container {
            max-width: 1000px;
            margin: 0 auto;
            min-height: 400px;
            display: flex;
            flex-direction: column;
        }

        .order-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            transition: box-shadow 0.3s ease;
        }

        .order-card:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            flex-wrap: wrap;
            gap: 10px;
        }

        .order-id {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .order-date {
            color: #666;
            font-size: 14px;
        }

        .order-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-processing {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-shipped {
            background-color: #cce5ff;
            color: #004085;
        }

        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .order-body {
            margin-bottom: 15px;
        }

        .order-items {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-name {
            flex: 1;
            color: #333;
        }

        .item-qty {
            color: #666;
            margin: 0 20px;
            min-width: 50px;
            text-align: center;
        }

        .item-price {
            font-weight: bold;
            color: #333;
            min-width: 120px;
            text-align: right;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #f0f0f0;
            flex-wrap: wrap;
            gap: 10px;
        }

        .order-total {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .order-total-label {
            color: #666;
            font-size: 14px;
            margin-right: 5px;
        }

        .order-total-amount {
            color: #00a86b;
            font-size: 20px;
        }

        .order-actions {
            display: flex;
            gap: 10px;
        }

        .btn-view-detail {
            display: inline-block;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-view-detail:hover {
            background-color: #0056b3;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #666;
        }

        .empty-state-text {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .btn-start-shopping {
            display: inline-block;
            padding: 12px 24px;
            background-color: #00a86b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .btn-start-shopping:hover {
            background-color: #008c5c;
        }

        @media (max-width: 768px) {
            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .item-qty,
            .item-price {
                margin: 5px 0;
                text-align: left;
                min-width: auto;
            }

            .order-footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-actions {
                width: 100%;
                flex-direction: column;
            }

            .btn-view-detail {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Riwayat Pesanan</h1>
            <p>Lihat semua pesanan yang telah Anda lakukan</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="order-history-container">
                <?php if (empty($orders)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📦</div>
                        <div class="empty-state-title">Belum Ada Pesanan</div>
                        <div class="empty-state-text">Anda belum melakukan pembelian. Mulai berbelanja sekarang dan temukan produk favorit Anda!</div>
                        <a href="<?php echo BASE_URL; ?>products.php" class="btn-start-shopping">Lihat Produk</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <!-- Order Header -->
                            <div class="order-header">
                                <div>
                                    <div class="order-id">Pesanan #<?php echo $order['id']; ?></div>
                                    <div class="order-date"><?php echo formatDate($order['created_at']); ?></div>
                                </div>
                                <span class="order-status status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>

                            <!-- Order Body - Items -->
                            <div class="order-body">
                                <div class="order-items">
                                    <?php 
                                    $items = $orderModel->getItems($order['id']);
                                    foreach ($items as $item): 
                                    ?>
                                        <div class="order-item">
                                            <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                            <div class="item-qty"><?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?></div>
                                            <div class="item-price"><?php echo formatPrice($item['quantity'] * $item['price']); ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Order Footer -->
                            <div class="order-footer">
                                <div class="order-total">
                                    <span class="order-total-label">Total Pesanan:</span>
                                    <span class="order-total-amount"><?php echo formatPrice($order['total_amount']); ?></span>
                                </div>
                                <div class="order-actions">
                                    <a href="order-detail-customer.php?id=<?php echo $order['id']; ?>" class="btn-view-detail">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
