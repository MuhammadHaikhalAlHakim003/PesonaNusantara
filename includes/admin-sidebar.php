<aside class="admin-sidebar">
    <div class="admin-sidebar-header">
        <h2>Admin Panel</h2>
        <p>Pesona Nusantara</p>
    </div>
    
    <ul class="admin-menu">
        <li>
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" 
               class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                Dashboard
            </a>
        </li>
        <li>
            <a href="<?php echo BASE_URL; ?>/admin/products.php"
               class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                Produk
            </a>
        </li>
        <li>
            <a href="<?php echo BASE_URL; ?>/admin/categories.php"
               class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                Kategori
            </a>
        </li>
        <li>
            <a href="<?php echo BASE_URL; ?>/admin/orders.php"
               class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' || basename($_SERVER['PHP_SELF']) == 'order-detail.php' ? 'active' : ''; ?>">
                Pesanan
            </a>
        </li>
        <li>
            <a href="<?php echo BASE_URL; ?>/admin/contacts.php"
               class="<?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : ''; ?>">
                Pesan Kontak
            </a>
        </li>
        <li class="admin-menu-separator">
            <a href="<?php echo BASE_URL; ?>/index.php">
                Kembali ke Website
            </a>
        </li>
        <li>
            <a href="<?php echo BASE_URL; ?>/logout.php">
                Logout
            </a>
        </li>
    </ul>
</aside>
