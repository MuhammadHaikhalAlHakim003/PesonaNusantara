<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

// Check if order success data exists
if (!isset($_SESSION['order_success'])) {
    // Demo mode for testing
    $orderData = [
        'order_id' => '123456',
        'total' => 250000,
        'subtotal' => 250000,
        'ongkir' => 0,
        'nama' => 'Pelanggan Pesona Nusantara',
        'metode_pembayaran' => 'transfer_bca',
        'telepon' => '0812-3456-7890',
        'alamat' => 'Jl. Pesona Nusantara No. 123, Jakarta Pusat',
        'kota' => 'Jakarta',
        'kode_pos' => '12345',
        'catatan' => 'Barang fragile, hati-hati',
        'items' => [
            [
                'product' => [
                    'id' => 1,
                    'nama' => 'Batik Premium',
                    'price' => 150000
                ],
                'quantity' => 1,
                'subtotal' => 150000
            ],
            [
                'product' => [
                    'id' => 2,
                    'nama' => 'Kerajinan Tangan Lokal',
                    'price' => 100000
                ],
                'quantity' => 1,
                'subtotal' => 100000
            ]
        ]
    ];
} else {
    $orderData = $_SESSION['order_success'];
    unset($_SESSION['order_success']); // Clear after displaying
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="success-container">
                <div class="success-icon">Sukses</div>
                <h1>Pesanan Berhasil Dibuat!</h1>
                <p class="success-message">Terima kasih atas pesanan Anda, <strong><?php echo htmlspecialchars($orderData['nama']); ?></strong></p>
                
                <div class="order-info-card">
                    <h2>Detail Pesanan</h2>
                    <div class="order-detail-row">
                        <span>Nomor Pesanan:</span>
                        <strong>#<?php echo is_array($orderData['order_id']) ? htmlspecialchars(print_r($orderData['order_id'], true)) : str_pad($orderData['order_id'], 6, '0', STR_PAD_LEFT); ?></strong>
                    </div>
                    <div class="order-detail-row">
                        <span>Total Pembayaran:</span>
                        <strong class="text-primary"><?php echo formatPrice($orderData['total']); ?></strong>
                    </div>
                    <div class="order-detail-row">
                        <span>Metode Pembayaran:</span>
                        <strong><?php 
                            $metodePembayaran = [
                                'transfer_bca' => 'Transfer Bank BCA',
                                'transfer_mandiri' => 'Transfer Bank Mandiri',
                                'gopay' => 'GoPay',
                                'cod' => 'Cash on Delivery (COD)'
                            ];
                            echo $metodePembayaran[$orderData['metode_pembayaran']] ?? $orderData['metode_pembayaran'];
                        ?></strong>
                    </div>
                </div>

                <!-- Items Pesanan -->
                <div class="order-items-card">
                    <h2>Item Pesanan</h2>
                    <table class="order-items-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($orderData['items']) && !empty($orderData['items'])): ?>
                                <?php foreach ($orderData['items'] as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['product']['nama']); ?></td>
                                        <td class="text-center"><?php echo $item['quantity']; ?></td>
                                        <td class="text-right"><?php echo formatPrice($item['product']['price']); ?></td>
                                        <td class="text-right font-weight-bold"><?php echo formatPrice($item['subtotal']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <!-- Summary -->
                    <div class="order-summary">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <strong><?php echo formatPrice($orderData['subtotal'] ?? 0); ?></strong>
                        </div>
                        <div class="summary-row">
                            <span>Ongkir:</span>
                            <strong><?php echo formatPrice($orderData['ongkir'] ?? 0); ?></strong>
                        </div>
                        <div class="summary-row total">
                            <span>Total Pembayaran:</span>
                            <strong><?php echo formatPrice($orderData['total']); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="shipping-address-card">
                    <h2>Alamat Pengiriman</h2>
                    <div class="address-content">
                        <p><strong><?php echo htmlspecialchars($orderData['nama']); ?></strong></p>
                        <p><?php echo htmlspecialchars($orderData['telepon']); ?></p>
                        <p><?php echo htmlspecialchars($orderData['alamat']); ?></p>
                        <p><?php echo htmlspecialchars($orderData['kota'] . ', ' . $orderData['kode_pos']); ?></p>
                        <?php if (!empty($orderData['catatan'])): ?>
                            <p class="note-section"><strong>Catatan:</strong> <?php echo htmlspecialchars($orderData['catatan']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($orderData['metode_pembayaran'] !== 'cod'): ?>
                    <div class="payment-instruction">
                        <h3>Instruksi Pembayaran</h3>
                        
                        <?php if ($orderData['metode_pembayaran'] === 'transfer_bca'): ?>
                            <div class="payment-steps">
                                <p><strong>Transfer ke rekening BCA:</strong></p>
                                <div class="account-number">1234567890</div>
                                <p>a.n. <strong>Pesona Nusantara</strong></p>
                                <ol>
                                    <li>Lakukan transfer sebesar <strong><?php echo formatPrice($orderData['total']); ?></strong></li>
                                    <li>Simpan bukti transfer</li>
                                    <li>Konfirmasi pembayaran melalui WhatsApp: 0812-3456-7890</li>
                                </ol>
                            </div>
                        <?php elseif ($orderData['metode_pembayaran'] === 'transfer_mandiri'): ?>
                            <div class="payment-steps">
                                <p><strong>Transfer ke rekening Mandiri:</strong></p>
                                <div class="account-number">0987654321</div>
                                <p>a.n. <strong>Pesona Nusantara</strong></p>
                                <ol>
                                    <li>Lakukan transfer sebesar <strong><?php echo formatPrice($orderData['total']); ?></strong></li>
                                    <li>Simpan bukti transfer</li>
                                    <li>Konfirmasi pembayaran melalui WhatsApp: 0812-3456-7890</li>
                                </ol>
                            </div>
                        <?php elseif ($orderData['metode_pembayaran'] === 'gopay'): ?>
                            <div class="payment-steps">
                                <p><strong>Transfer ke GoPay:</strong></p>
                                <div class="account-number">0812-3456-7890</div>
                                <p>a.n. <strong>Pesona Nusantara</strong></p>
                                <ol>
                                    <li>Buka aplikasi GoPay/Gojek</li>
                                    <li>Transfer sebesar <strong><?php echo formatPrice($orderData['total']); ?></strong></li>
                                    <li>Screenshot bukti pembayaran</li>
                                    <li>Kirim bukti via WhatsApp: 0812-3456-7890</li>
                                </ol>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="payment-instruction">
                        <h3>Informasi Pengiriman</h3>
                        <p>Pesanan Anda akan segera diproses dan dikirim ke alamat yang telah Anda berikan.</p>
                        <p>Siapkan uang tunai sebesar <strong><?php echo formatPrice($orderData['total']); ?></strong> saat barang tiba.</p>
                    </div>
                <?php endif; ?>

                <div class="success-actions">
                    <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
                    <a href="products.php" class="btn btn-secondary">Lanjut Belanja</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
