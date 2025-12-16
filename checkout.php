<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/Database.php';
require_once 'includes/Product.php';
require_once 'includes/Order.php';

requireLogin();

// Cek apakah keranjang kosong
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    redirect('cart.php');
}

$productModel = new Product();
$orderModel = new Order();
$cartItems = [];
$subtotal = 0;

// Get product details
foreach ($cart as $productId => $quantity) {
    $product = $productModel->getById($productId);
    if ($product) {
        $itemSubtotal = $product['price'] * $quantity;
        $cartItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $itemSubtotal
        ];
        $subtotal += $itemSubtotal;
    }
}

$ongkir = 0; // Gratis ongkir
$total = $subtotal + $ongkir;

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Validate input
    $nama = sanitize($_POST['nama']);
    $telepon = sanitize($_POST['telepon']);
    $alamat = sanitize($_POST['alamat']);
    $kota = sanitize($_POST['kota']);
    $kodePos = sanitize($_POST['kode_pos']);
    $metodePembayaran = sanitize($_POST['metode_pembayaran']);
    $catatan = sanitize($_POST['catatan']);
    
    if (empty($nama) || empty($telepon) || empty($alamat) || empty($kota) || empty($kodePos) || empty($metodePembayaran)) {
        $error = 'Semua field wajib diisi kecuali catatan';
    } else {
        // Create order
        $orderResult = $orderModel->create($_SESSION['user_id'], $total);
        
        if ($orderResult['success']) {
            $orderId = $orderResult['order_id'];
            // Add order items
            foreach ($cartItems as $item) {
                $orderModel->addItem(
                    $orderId,
                    $item['product']['id'],
                    $item['quantity'],
                    $item['product']['price']
                );
                
                // Update stock (pass quantity to subtract)
                $productModel->updateStock($item['product']['id'], $item['quantity']);
            }
            
            // Save shipping info (you can create a separate table for this)
            // For now, we'll just clear the cart
            
            // Clear cart
            unset($_SESSION['cart']);
            
            // Redirect to success page
            $_SESSION['order_success'] = [
                'order_id' => $orderId,
                'total' => $total,
                'nama' => $nama,
                'metode_pembayaran' => $metodePembayaran,
                'items' => $cartItems,
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'telepon' => $telepon,
                'alamat' => $alamat,
                'kota' => $kota,
                'kode_pos' => $kodePos,
                'catatan' => $catatan
            ];
            
            redirect('order-success.php');
        } else {
            $error = 'Gagal membuat pesanan. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Checkout</h1>
            <p>Lengkapi data pengiriman dan pembayaran Anda</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" class="checkout-form">
                <div class="checkout-container">
                    <!-- Left Side - Form -->
                    <div class="checkout-details">
                        <!-- Informasi Pengiriman -->
                        <div class="checkout-section">
                            <h2>Informasi Pengiriman</h2>
                            
                            <div class="form-group">
                                <label for="nama">Nama Lengkap *</label>
                                <input type="text" id="nama" name="nama" class="form-control" 
                                       value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : htmlspecialchars($_SESSION['name']); ?>" 
                                       required>
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="telepon">Nomor Telepon *</label>
                                    <input type="tel" id="telepon" name="telepon" class="form-control" 
                                           value="<?php echo isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : ''; ?>" 
                                           placeholder="08xxxxxxxxxx" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat Lengkap *</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="3" 
                                          placeholder="Jalan, No. Rumah, RT/RW" required><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="kota">Kota *</label>
                                    <input type="text" id="kota" name="kota" class="form-control" 
                                           value="<?php echo isset($_POST['kota']) ? htmlspecialchars($_POST['kota']) : ''; ?>" 
                                           placeholder="Contoh: Jakarta" required>
                                </div>

                                <div class="form-group">
                                    <label for="kode_pos">Kode Pos *</label>
                                    <input type="text" id="kode_pos" name="kode_pos" class="form-control" 
                                           value="<?php echo isset($_POST['kode_pos']) ? htmlspecialchars($_POST['kode_pos']) : ''; ?>" 
                                           placeholder="12345" required>
                                </div>
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div class="checkout-section">
                            <h2>Metode Pembayaran</h2>
                            
                            <div class="payment-methods">
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="transfer_bca" required>
                                    <div class="payment-card">
                                        <div class="payment-icon">🏦</div>
                                        <div class="payment-info">
                                            <strong>Transfer Bank BCA</strong>
                                            <small>Rek: 1234567890 a.n. Pesona Nusantara</small>
                                        </div>
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="transfer_mandiri" required>
                                    <div class="payment-card">
                                        <div class="payment-icon">🏦</div>
                                        <div class="payment-info">
                                            <strong>Transfer Bank Mandiri</strong>
                                            <small>Rek: 0987654321 a.n. Pesona Nusantara</small>
                                        </div>
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="gopay" required>
                                    <div class="payment-card">
                                        <div class="payment-icon">💳</div>
                                        <div class="payment-info">
                                            <strong>GoPay</strong>
                                            <small>0812-3456-7890</small>
                                        </div>
                                    </div>
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="cod" required>
                                    <div class="payment-card">
                                        <div class="payment-icon">💰</div>
                                        <div class="payment-info">
                                            <strong>Cash on Delivery (COD)</strong>
                                            <small>Bayar saat barang diterima</small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Catatan -->
                        <div class="checkout-section">
                            <h2>Catatan Pesanan (Opsional)</h2>
                            <div class="form-group">
                                <textarea id="catatan" name="catatan" class="form-control" rows="3" 
                                          placeholder="Contoh: Tolong kirim di jam kerja"><?php echo isset($_POST['catatan']) ? htmlspecialchars($_POST['catatan']) : ''; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Order Summary -->
                    <div class="checkout-summary">
                        <div class="summary-card">
                            <h2>Ringkasan Pesanan</h2>
                            
                            <div class="summary-items">
                                <?php foreach ($cartItems as $item): ?>
                                    <div class="summary-item">
                                        <div class="summary-item-info">
                                            <h4><?php echo htmlspecialchars($item['product']['name']); ?></h4>
                                            <p>Jumlah: <?php echo $item['quantity']; ?>x</p>
                                        </div>
                                        <div class="summary-item-price">
                                            <?php echo formatPrice($item['subtotal']); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="summary-divider"></div>

                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span><?php echo formatPrice($subtotal); ?></span>
                            </div>

                            <div class="summary-row">
                                <span>Ongkos Kirim:</span>
                                <span class="text-success">GRATIS</span>
                            </div>

                            <div class="summary-divider"></div>

                            <div class="summary-row summary-total">
                                <strong>Total Pembayaran:</strong>
                                <strong class="total-price"><?php echo formatPrice($total); ?></strong>
                            </div>

                            <button type="submit" name="place_order" class="btn btn-primary btn-block btn-lg">
                                Buat Pesanan
                            </button>

                            <a href="cart.php" class="btn btn-secondary btn-block">
                                Kembali ke Keranjang
                            </a>

                            <div class="checkout-note">
                                <small>Dengan melakukan pemesanan, Anda menyetujui syarat dan ketentuan yang berlaku.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
        // Highlight selected payment method
        document.querySelectorAll('.payment-option input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                // Remove active class from all
                document.querySelectorAll('.payment-card').forEach(card => {
                    card.classList.remove('active');
                });
                
                // Add active class to selected
                if (this.checked) {
                    this.closest('.payment-option').querySelector('.payment-card').classList.add('active');
                }
            });
        });

        // Form validation
        document.querySelector('.checkout-form').addEventListener('submit', function(e) {
            const telepon = document.getElementById('telepon').value;
            const kodePos = document.getElementById('kode_pos').value;
            
            // Validate phone number
            if (!/^08\d{8,11}$/.test(telepon)) {
                e.preventDefault();
                showAlert('Nomor telepon tidak valid. Harus diawali 08 dan 10-13 digit', 'error');
                return;
            }
            
            // Validate postal code
            if (!/^\d{5}$/.test(kodePos)) {
                e.preventDefault();
                showAlert('Kode pos harus 5 digit angka', 'error');
                return;
            }
            
            // Check if payment method selected
            const paymentSelected = document.querySelector('input[name="metode_pembayaran"]:checked');
            if (!paymentSelected) {
                e.preventDefault();
                showAlert('Pilih metode pembayaran', 'error');
                return;
            }
            
            // Show loading
            showLoading();
        });
    </script>
</body>
</html>
