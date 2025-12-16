<header class="header">
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="<?php echo BASE_URL; ?>/index.php" class="logo">
                    <span class="logo-icon"></span>
                    <span class="logo-text">Pesona Nusantara</span>
                </a>

                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <ul class="nav-menu" id="navMenu">
                    <li><a href="<?php echo BASE_URL; ?>/index.php">Beranda</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/products.php">Produk</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/about.php">Tentang</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/contact.php">Kontak</a></li>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <li><a href="<?php echo BASE_URL; ?>/admin/dashboard.php">Dashboard Admin</a></li>
                        <?php else: ?>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/cart.php" class="cart-link">
                                     Keranjang <span class="cart-count" id="cartCount">0</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle">
                                 <?php echo htmlspecialchars($_SESSION['name']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo BASE_URL; ?>/profile.php">Profil</a></li>
                                <li><a href="<?php echo BASE_URL; ?>/order-history.php">Riwayat Pesanan</a></li>
                                <li><a href="<?php echo BASE_URL; ?>/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>/login.php" class="btn-login">Login</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/register.php" class="btn-register">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
