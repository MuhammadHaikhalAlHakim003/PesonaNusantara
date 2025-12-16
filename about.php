<?php
require_once 'config.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Pesona Nusantara</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Tentang Kami</h1>
            <p>Mengenal lebih dekat Pesona Nusantara</p>
        </div>
    </section>

    <!-- Visi & Misi Section -->
    <section class="about-vision-mission">
        <div class="container">
            <div class="vision-mission-grid">
                <!-- Visi Card -->
                <div class="vm-card vm-card-primary">
                    <div class="vm-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M30 10C18.95 10 10 18.95 10 30c0 11.05 8.95 20 20 20s20-8.95 20-20-8.95-20-20-20zm0 36c-8.84 0-16-7.16-16-16s7.16-16 16-16 16 7.16 16 16-7.16 16-16 16z" fill="currentColor"/>
                            <path d="M30 20c-5.52 0-10 4.48-10 10s4.48 10 10 10 10-4.48 10-10-4.48-10-10-10z" fill="currentColor"/>
                        </svg>
                    </div>
                    <h3>Visi Kami</h3>
                    <p>Menjadi platform terdepan dalam mempromosikan dan melestarikan produk tradisional Indonesia ke seluruh dunia</p>
                </div>

                <!-- Misi Card -->
                <div class="vm-card vm-card-secondary">
                    <div class="vm-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M30 2C14.5 2 2 14.5 2 30s12.5 28 28 28 28-12.5 28-28S45.5 2 30 2zm0 50c-12.1 0-22-9.9-22-22s9.9-22 22-22 22 9.9 22 22-9.9 22-22 22z" fill="currentColor"/>
                            <path d="M25 34l-6-6 2.1-2.1L25 29.8l9.9-9.9L37 22l-12 12z" fill="currentColor"/>
                        </svg>
                    </div>
                    <h3>Misi Kami</h3>
                    <ul class="mission-list">
                        <li>Produk tradisional berkualitas tinggi</li>
                        <li>Mendukung pengrajin lokal</li>
                        <li>Edukasi budaya Nusantara</li>
                        <li>Pengalaman belanja aman & nyaman</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Developer Section -->
    <section class="about-developer">
        <div class="container">
            <h2 class="section-title">Tim Pengembang</h2>
            <div class="developers-grid">
                <!-- Developer 1 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/img/developer1.jpg" alt="Muhammad Haikhal al Hakim">
                        <div class="developer-overlay">
                            <div class="developer-initial">MH</div>
                        </div>
                    </div>
                    <div class="developer-content">
                        <h3>Muhammad Haikhal al Hakim</h3>
                        <p class="developer-role">Full Stack Developer</p>
                        <p class="developer-email">24091397003@mhs.unesa.ac.id</p>
                        <p class="developer-institution">Universitas Negeri Surabaya</p>
                        <p class="developer-desc">Menangani pengembangan backend dengan PHP Native, database design dengan MySQL, dan implementasi fitur-fitur utama aplikasi e-commerce termasuk sistem order management dan admin dashboard.</p>
                    </div>
                </div>

                <!-- Developer 2 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/img/developer2.jpg" alt="Fahrel Ilham">
                        <div class="developer-overlay">
                            <div class="developer-initial">FI</div>
                        </div>
                    </div>
                    <div class="developer-content">
                        <h3>Fahrel Ilham</h3>
                        <p class="developer-role">Frontend Developer</p>
                        <p class="developer-email">24091397024@mhs.unesa.ac.id</p>
                        <p class="developer-institution">Universitas Negeri Surabaya</p>
                        <p class="developer-desc">Bertanggung jawab atas desain interface, styling CSS profesional dengan gradient dan animasi smooth, serta pengembangan frontend menggunakan HTML5 dan JavaScript untuk interaksi dinamis yang responsif di semua perangkat.</p>
                    </div>
                </div>

                <!-- Developer 3 -->
                <div class="developer-card">
                    <div class="developer-image">
                        <img src="assets/img/developer3.jpg" alt="Arum Nisawati">
                        <div class="developer-overlay">
                            <div class="developer-initial">AN</div>
                        </div>
                    </div>
                    <div class="developer-content">
                        <h3>Arum Nisawati</h3>
                        <p class="developer-role">Database & QA Developer</p>
                        <p class="developer-email">24091397020@mhs.unesa.ac.id</p>
                        <p class="developer-institution">Universitas Negeri Surabaya</p>
                        <p class="developer-desc">Mengelola database architecture, optimasi query, dan testing untuk memastikan aplikasi berfungsi dengan sempurna. Fokus pada data integrity, security implementation, dan quality assurance untuk pengalaman pengguna terbaik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tech Stack Section -->
    <section class="about-tech">
        <div class="container">
            <h2 class="section-title">Teknologi yang Digunakan</h2>
            <div class="tech-grid">
                <div class="tech-card">
                    <div class="tech-icon">F</div>
                    <h4>Frontend</h4>
                    <p>HTML5, CSS3, JavaScript Native</p>
                </div>
                <div class="tech-card">
                    <div class="tech-icon">B</div>
                    <h4>Backend</h4>
                    <p>PHP Native (Tanpa Framework)</p>
                </div>
                <div class="tech-card">
                    <div class="tech-icon">D</div>
                    <h4>Database</h4>
                    <p>MySQL dengan PDO</p>
                </div>
                <div class="tech-card">
                    <div class="tech-icon">A</div>
                    <h4>AJAX</h4>
                    <p>Interaksi Dinamis</p>
                </div>
                <div class="tech-card">
                    <div class="tech-icon">V</div>
                    <h4>Validasi</h4>
                    <p>JavaScript Client-Side</p>
                </div>
                <div class="tech-card">
                    <div class="tech-icon">R</div>
                    <h4>Responsive</h4>
                    <p>Mobile-First Design</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="about-features">
        <div class="container">
            <h2 class="section-title">Fitur Utama</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-number">01</div>
                    <h4>CRUD Produk</h4>
                    <p>Admin dapat mengelola produk (Create, Read, Update, Delete) dengan mudah melalui dashboard</p>
                </div>
                <div class="feature-card">
                    <div class="feature-number">02</div>
                    <h4>Keranjang Belanja</h4>
                    <p>User dapat menambahkan, mengubah, dan menghapus produk dari keranjang dengan real-time update</p>
                </div>
                <div class="feature-card">
                    <div class="feature-number">03</div>
                    <h4>Checkout & Order</h4>
                    <p>Sistem checkout lengkap dengan berbagai metode pembayaran dan konfirmasi pesanan</p>
                </div>
                <div class="feature-card">
                    <div class="feature-number">04</div>
                    <h4>Autentikasi User</h4>
                    <p>Sistem login dan register dengan session management yang aman dan terenkripsi</p>
                </div>
                <div class="feature-card">
                    <div class="feature-number">05</div>
                    <h4>Formulir Kontak</h4>
                    <p>Formulir kontak dinamis dengan validasi JavaScript dan penyimpanan ke database</p>
                </div>
                <div class="feature-card">
                    <div class="feature-number">06</div>
                    <h4>Responsive Design</h4>
                    <p>Tampilan yang optimal dan indah di semua perangkat (Desktop, Tablet, Mobile)</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
