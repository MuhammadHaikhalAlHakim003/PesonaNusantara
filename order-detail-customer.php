<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/Database.php';
require_once 'includes/Order.php';

requireLogin();

// Get order ID from URL
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$orderId) {
    redirect('order-history.php');
}

$orderModel = new Order();
$order = $orderModel->getById($orderId);
$orderItems = $orderModel->getItems($orderId);

// Check if order belongs to current user
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    redirect('order-history.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .order-detail-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .detail-title-wrapper h1 {
            margin: 0 0 5px 0;
            font-size: 28px;
        }

        .order-info-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }

        .info-box h3 {
            margin: 0 0 15px 0;
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .info-label {
            color: #666;
            font-weight: 500;
        }

        .info-value {
            color: #333;
            font-weight: bold;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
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

        .items-section {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .items-section h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table thead {
            background-color: #f8f9fa;
        }

        .items-table th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }

        .items-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #dee2e6;
        }

        .items-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .product-image {
            width: 50px;
            height: 50px;
            background-color: #e0e0e0;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #999;
        }

        .product-info h4 {
            margin: 0 0 5px 0;
            font-size: 14px;
        }

        .product-info p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }

        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 16px;
        }

        .total-row td {
            padding: 15px 12px;
            border-top: 2px solid #dee2e6;
        }

        .summary-section {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: #666;
        }

        .summary-value {
            font-weight: bold;
            color: #333;
        }

        .summary-total {
            font-size: 18px;
            color: #00a86b;
            padding-top: 10px;
            border-top: 2px solid #f0f0f0;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }

        .btn-print {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-print:hover {
            background-color: #218838;
        }

        @media print {
            .action-buttons,
            .page-header,
            footer {
                display: none;
            }

            .order-detail-container {
                max-width: 100%;
            }

            .info-box,
            .items-section,
            .summary-section {
                page-break-inside: avoid;
            }
        }

        @media (max-width: 768px) {
            .detail-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .items-table {
                font-size: 13px;
            }

            .items-table th,
            .items-table td {
                padding: 10px;
            }

            .product-cell {
                flex-direction: column;
            }

            .product-image {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Detail Pesanan</h1>
            <p>Informasi lengkap pesanan Anda</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="order-detail-container">
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="order-history.php" class="btn-back">← Kembali</a>
                    <button onclick="window.print()" class="btn-print">🖨 Cetak</button>
                </div>

                <!-- Detail Header -->
                <div class="detail-header">
                    <div class="detail-title-wrapper">
                        <h1>Pesanan #<?php echo $order['id']; ?></h1>
                        <p style="color: #666; margin: 0;">Dibuat pada <?php echo formatDate($order['created_at']); ?></p>
                    </div>
                    <span class="status-badge status-<?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>

                <!-- Order Information -->
                <div class="order-info-row">
                    <div class="info-box">
                        <h3>Informasi Pelanggan</h3>
                        <div class="info-item">
                            <span class="info-label">Nama:</span>
                            <span class="info-value"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                        </div>
                    </div>

                    <div class="info-box">
                        <h3>Informasi Pesanan</h3>
                        <div class="info-item">
                            <span class="info-label">ID Pesanan:</span>
                            <span class="info-value">#<?php echo $order['id']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tanggal:</span>
                            <span class="info-value"><?php echo formatDate($order['created_at']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value" style="color: #666;">
                                <span class="status-badge status-<?php echo $order['status']; ?>" style="padding: 3px 8px; font-size: 12px;">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="items-section">
                    <h2>Item Pesanan</h2>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th style="text-align: center;">Jumlah</th>
                                <th style="text-align: right;">Harga Satuan</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalAmount = 0;
                            foreach ($orderItems as $item): 
                                $subtotal = $item['quantity'] * $item['price'];
                                $totalAmount += $subtotal;
                            ?>
                                <tr>
                                    <td>
                                        <div class="product-cell">
                                            <div class="product-image">
                                                <?php if ($item['product_image']): ?>
                                                    <img src="<?php echo UPLOAD_URL . htmlspecialchars($item['product_image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 5px;">
                                                <?php else: ?>
                                                    IMG
                                                <?php endif; ?>
                                            </div>
                                            <div class="product-info">
                                                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="text-align: center;"><?php echo $item['quantity']; ?></td>
                                    <td style="text-align: right;"><?php echo formatPrice($item['price']); ?></td>
                                    <td style="text-align: right; font-weight: bold;"><?php echo formatPrice($subtotal); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="total-row">
                                <td colspan="3" style="text-align: right;">Total:</td>
                                <td style="text-align: right;"><?php echo formatPrice($order['total_amount']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div class="summary-section">
                    <div class="summary-row">
                        <span class="summary-label">Subtotal Produk:</span>
                        <span class="summary-value"><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Ongkos Kirim:</span>
                        <span class="summary-value">Gratis</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span class="summary-label">Total Pembayaran:</span>
                        <span class="summary-value"><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
