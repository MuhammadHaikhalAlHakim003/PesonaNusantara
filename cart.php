<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/Database.php';
require_once 'includes/Product.php';

requireLogin();

// Get cart from session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$productModel = new Product();
$cartItems = [];
$total = 0;

// Get product details for cart items
if (!empty($cart)) {
    foreach ($cart as $productId => $quantity) {
        $product = $productModel->getById($productId);
        if ($product) {
            $subtotal = $product['price'] * $quantity;
            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Keranjang Belanja</h1>
            <p>Kelola produk yang ingin Anda beli</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <?php if (empty($cartItems)): ?>
                <div class="empty-cart">
                    <h2> Keranjang Belanja Kosong</h2>
                    <p>Belum ada produk di keranjang Anda.</p>
                    <a href="products.php" class="btn btn-primary">Mulai Belanja</a>
                </div>
            <?php else: ?>
                <div class="cart-container">
                    <div class="cart-items">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr data-product-id="<?php echo $item['product']['id']; ?>">
                                        <td>
                                            <div class="cart-product">
                                                <?php if ($item['product']['image']): ?>
                                                    <img src="<?php echo BASE_URL . '/assets/uploads/' . $item['product']['image']; ?>" 
                                                         alt="<?php echo htmlspecialchars($item['product']['name']); ?>"
                                                         class="cart-product-image">
                                                <?php else: ?>
                                                    <div class="cart-product-image no-image">No Image</div>
                                                <?php endif; ?>
                                                <div class="cart-product-info">
                                                    <h3><?php echo htmlspecialchars($item['product']['name']); ?></h3>
                                                    <p class="text-muted"><?php echo htmlspecialchars($item['product']['category_name']); ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="cart-price"><?php echo formatPrice($item['product']['price']); ?></td>
                                        <td>
                                            <div class="quantity-control">
                                                <button class="qty-btn minus" onclick="updateQuantity(<?php echo $item['product']['id']; ?>, -1)">-</button>
                                                <input type="number" class="qty-input" value="<?php echo $item['quantity']; ?>" 
                                                       min="1" max="<?php echo $item['product']['stock']; ?>" readonly>
                                                <button class="qty-btn plus" onclick="updateQuantity(<?php echo $item['product']['id']; ?>, 1)">+</button>
                                            </div>
                                        </td>
                                        <td class="cart-subtotal"><?php echo formatPrice($item['subtotal']); ?></td>
                                        <td>
                                            <button class="btn btn-danger btn-sm" onclick="removeFromCart(<?php echo $item['product']['id']; ?>)">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="cart-summary">
                        <div class="summary-card">
                            <h2>Ringkasan Belanja</h2>
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span id="cartTotal"><?php echo formatPrice($total); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Ongkir:</span>
                                <span>Gratis</span>
                            </div>
                            <hr>
                            <div class="summary-row total">
                                <strong>Total:</strong>
                                <strong id="grandTotal"><?php echo formatPrice($total); ?></strong>
                            </div>
                            <a href="checkout.php" class="btn btn-primary btn-block">
                                Lanjut ke Checkout
                            </a>
                            <a href="products.php" class="btn btn-secondary btn-block">
                                Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
        function updateQuantity(productId, change) {
            const row = document.querySelector(`tr[data-product-id="${productId}"]`);
            const input = row.querySelector('.qty-input');
            const currentQty = parseInt(input.value);
            const maxQty = parseInt(input.max);
            const newQty = currentQty + change;

            if (newQty < 1 || newQty > maxQty) {
                return;
            }

            // Update via AJAX
            fetch('ajax/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update&product_id=${productId}&quantity=${newQty}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Reload to update prices
                } else {
                    showAlert(data.message || 'Gagal update keranjang', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Terjadi kesalahan', 'error');
            });
        }

        function removeFromCart(productId) {
            if (!confirm('Yakin ingin menghapus produk ini dari keranjang?')) {
                return;
            }

            fetch('ajax/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=remove&product_id=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Produk dihapus dari keranjang', 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message || 'Gagal menghapus produk', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Terjadi kesalahan', 'error');
            });
        }

        function checkout() {
            showAlert('Fitur checkout akan segera tersedia', 'info');
        }

        // Update cart count on load
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
        });
    </script>
</body>
</html>
