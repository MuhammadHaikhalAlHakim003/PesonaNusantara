# Pesona Nusantara - Website Dinamis E-Commerce Produk Tradisional

Website dinamis dan interaktif yang menampilkan produk tradisional Indonesia dengan sistem manajemen berbasis database. Platform ini dibangun menggunakan teknologi PHP Native, HTML, CSS, JavaScript, dan MySQL tanpa menggunakan framework tambahan.

## Deskripsi Project

Pesona Nusantara adalah proyek akhir semester untuk mata kuliah Pemrograman Web yang bertujuan mengembangkan website dinamis dengan menggabungkan HTML, CSS, JavaScript, PHP, dan MySQL. Platform ini berfungsi sebagai wadah informasi dan e-commerce dengan fitur navigasi antar halaman, formulir interaktif, validasi data, serta pengelolaan data berbasis database.

Website ini menyediakan katalog produk tradisional Indonesia seperti batik, kerajinan tangan, makanan khas, pakaian adat, dan aksesoris dengan sistem admin untuk mengelola data secara dinamis.

## Tujuan Pembelajaran

Proyek ini dibuat dengan tujuan untuk:

- Mengembangkan website dinamis dan interaktif tanpa menggunakan framework
- Mengimplementasikan fitur CRUD (Create, Read, Update, Delete) untuk pengelolaan data
- Menerapkan validasi input dengan JavaScript agar lebih interaktif dan user-friendly
- Menggunakan AJAX untuk menampilkan data tanpa melakukan reload halaman
- Menerapkan desain responsif dan estetis menggunakan CSS
- Mengelola data menggunakan database MySQL dengan prepared statements untuk keamanan
- Membuat sistem autentikasi dan otorisasi untuk pembedaan hak akses pengguna

## Fitur-Fitur Utama

### Halaman Publik (Customer)

1. **Halaman Beranda (Home)**

   - Menampilkan pengantar website
   - Daftar kategori produk
   - Produk unggulan
   - Navigasi ke halaman lainnya

2. **Halaman Tentang Kami (About)**

   - Menjelaskan tujuan dan visi website
   - Profil lengkap pengembang
   - Daftar teknologi yang digunakan
   - Penjelasan fitur-fitur utama

3. **Katalog Produk**

   - Menampilkan semua produk dengan gambar
   - Filter produk berdasarkan kategori
   - Fitur pencarian produk
   - Tampilan detail produk lengkap
   - Tambah produk ke keranjang belanja

4. **Keranjang Belanja**

   - Menampilkan daftar produk yang dipilih
   - Opsi mengubah jumlah kuantitas
   - Menghapus produk dari keranjang
   - Menampilkan total harga otomatis

5. **Sistem Checkout**

   - Formulir pengisian data pemesan
   - Validasi data pengiriman
   - Proses pemesanan otomatis
   - Halaman konfirmasi pesanan berhasil

6. **Riwayat Pesanan**

   - Menampilkan daftar pesanan yang telah dibuat
   - Informasi status pesanan
   - Detail produk dalam setiap pesanan
   - Total dan tanggal pesanan

7. **Formulir Kontak Dinamis**

   - Input nama, email, dan pesan
   - Validasi input dengan JavaScript real-time
   - Penyimpanan data ke database MySQL
   - Animasi saat mengirim data
   - Notifikasi kesuksesan pengiriman

8. **Sistem Autentikasi**
   - Halaman login untuk pengguna
   - Formulir registrasi pengguna baru
   - Validasi password dan email
   - Enkripsi password menggunakan bcrypt
   - Session management untuk keamanan

### Panel Admin

1. **Dashboard Admin**

   - Menampilkan statistik penjualan
   - Daftar pesanan terbaru
   - Daftar produk dengan stok rendah
   - Grafik informasi penjualan

2. **Manajemen Produk**

   - Melihat semua produk dalam tabel
   - Tambah produk baru dengan upload gambar
   - Edit informasi produk
   - Hapus produk dari sistem
   - Validasi form di sisi client dan server

3. **Manajemen Kategori**

   - Melihat daftar kategori produk
   - Tambah kategori baru
   - Edit nama dan deskripsi kategori
   - Hapus kategori

4. **Manajemen Pesanan**

   - Melihat semua pesanan pelanggan
   - Update status pesanan (Pending, Processing, Shipped, Completed, Cancelled)
   - Melihat detail pesanan lengkap
   - Informasi pelanggan dan produk yang dipesan

5. **Manajemen Pesan Kontak**
   - Melihat semua pesan yang masuk
   - Menandai pesan sudah dibaca
   - Hapus pesan yang sudah diproses

## Teknologi yang Digunakan

**Backend:**

- PHP 7.4+ dengan fitur OOP dan prepared statements
- MySQL untuk manajemen database
- Session management untuk autentikasi

**Frontend:**

- HTML5 untuk struktur semantik
- CSS3 dengan sistem variabel dan responsive design
- JavaScript vanilla untuk validasi dan AJAX
- AJAX untuk komunikasi asinkron tanpa reload halaman

**Database:**

- MySQL dengan charset UTF-8MB4
- Foreign Key untuk relasi data
- Prepared Statements untuk mencegah SQL injection

## Struktur Database

Website menggunakan 6 tabel utama:

1. **users** - Data pengguna (customer dan admin)
2. **categories** - Kategori produk
3. **products** - Informasi produk dengan harga dan gambar
4. **orders** - Riwayat pesanan pelanggan
5. **order_items** - Detail item dalam setiap pesanan
6. **contacts** - Pesan yang dikirim melalui formulir kontak

## Struktur Folder

```
PesonaNusantara/
├── index.php                    # Halaman beranda
├── about.php                    # Halaman tentang kami
├── contact.php                  # Halaman formulir kontak
├── products.php                 # Katalog produk
├── product-detail.php           # Detail produk individual
├── cart.php                     # Halaman keranjang belanja
├── checkout.php                 # Halaman checkout
├── order-success.php            # Konfirmasi pesanan berhasil
├── order-history.php            # Riwayat pesanan pelanggan
├── order-detail-customer.php    # Detail pesanan customer
├── login.php                    # Formulir login
├── register.php                 # Formulir registrasi
├── profile.php                  # Profil pengguna
├── logout.php                   # Script logout
├── config.php                   # Konfigurasi database
├── database.sql                 # Script pembuatan database
├── README.md                    # Dokumentasi ini
│
├── admin/                       # Folder untuk halaman admin
│   ├── dashboard.php            # Dashboard admin
│   ├── products.php             # Manajemen produk
│   ├── product-create.php       # Form tambah produk
│   ├── product-edit.php         # Form edit produk
│   ├── categories.php           # Manajemen kategori
│   ├── orders.php               # Manajemen pesanan
│   ├── order-detail.php         # Detail pesanan admin
│   ├── contacts.php             # Manajemen pesan kontak
│
├── ajax/                        # Folder untuk script AJAX
│   ├── products.php             # AJAX untuk produk
│   ├── cart.php                 # AJAX untuk keranjang
│   ├── contacts.php             # AJAX untuk kontak
│   ├── product-image-upload.php # AJAX upload gambar produk
│
├── includes/                    # Folder untuk file include
│   ├── Database.php             # Class untuk koneksi database
│   ├── User.php                 # Class model User
│   ├── Product.php              # Class model Product
│   ├── Category.php             # Class model Category
│   ├── Order.php                # Class model Order
│   ├── Contact.php              # Class model Contact
│   ├── functions.php            # Fungsi-fungsi helper
│   ├── header.php               # Header template
│   ├── footer.php               # Footer template
│   ├── admin-sidebar.php        # Sidebar admin
│
├── assets/                      # Folder untuk aset statis
│   ├── css/
│   │   └── style.css            # Stylesheet utama (4600+ lines)
│   ├── js/
│   │   ├── main.js              # JavaScript utama
│   │   ├── auth-validation.js   # Validasi form autentikasi
│   │   ├── contact-validation.js# Validasi formulir kontak
│   └── uploads/                 # Folder untuk upload gambar produk
```

## Validasi dan Keamanan

### Validasi Input

- **JavaScript Validation**: Validasi real-time di sisi client untuk pengalaman pengguna yang lebih baik
- **PHP Validation**: Validasi di sisi server untuk keamanan data
- **Type Casting**: Konversi tipe data yang ketat untuk mencegah kesalahan
- **Sanitization**: Pembersihan input menggunakan fungsi `htmlspecialchars()` dan `strip_tags()`

### Keamanan Database

- **Prepared Statements**: Menggunakan parameterized queries untuk mencegah SQL Injection
- **Password Hashing**: Enkripsi password dengan bcrypt algorithm
- **Session Management**: Pengelolaan session untuk autentikasi yang aman
- **Access Control**: Pembedaan hak akses antara user dan admin

## Fitur AJAX yang Diimplementasikan

1. **Upload Gambar Produk** - Upload dengan preview tanpa reload
2. **Manajemen Keranjang Belanja** - Update keranjang secara dinamis
3. **Filter Produk** - Filtering kategori tanpa reload halaman
4. **Validasi Formulir** - Validasi real-time saat pengguna mengetik
5. **Notifikasi Status** - Update status pesanan dengan animasi

## Desain dan Responsivitas

- **Tema Profesional**: Menggunakan palet warna Navy (#1f4788) dan Teal (#00b4a0)
- **Responsive Design**: Website dapat diakses dengan baik di desktop, tablet, dan mobile
- **CSS Grid dan Flexbox**: Menggunakan layout modern untuk tampilan yang fleksibel
- **Animasi Halus**: Transisi dan animasi CSS untuk pengalaman pengguna yang lebih baik
- **Mobile First Approach**: Desain dimulai dari perangkat mobile kemudian diperluas

## Cara Instalasi

### Persyaratan

- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Web server (Apache/Nginx)
- XAMPP atau sejenisnya untuk development

### Langkah Instalasi

1. **Clone atau Download Project**

   ```bash
   git clone https://github.com/MuhammadHaikhalAlHakim003/PesonaNusantara.git
   cd PesonaNusantara
   ```

2. **Setup Database**

   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database baru bernama `pesonanusantara`
   - Import file `database.sql` ke database tersebut

3. **Konfigurasi Koneksi Database**

   - Edit file `config.php`
   - Sesuaikan nilai konstanta `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` dengan konfigurasi lokal Anda

4. **Copy ke Folder Web Server**

   - Copy folder `PesonaNusantara` ke folder `htdocs` (XAMPP) atau folder web server yang sesuai

5. **Akses Website**
   - Buka browser dan akses: `http://localhost/PesonaNusantara`

## Akun Default untuk Testing

Setelah mengimport database, Anda dapat menggunakan akun admin default:

- **Email**: admin@pesonanusantara.com
- **Password**: password

Silakan ganti password setelah login pertama kali.

## Cara Menggunakan

### Sebagai Customer

1. Kunjungi halaman beranda untuk melihat produk
2. Jelajahi katalog produk atau gunakan fitur filter kategori
3. Klik produk untuk melihat detail lengkap
4. Tambahkan produk ke keranjang belanja
5. Lakukan checkout dan isi form pemesanan
6. Proses pembayaran dan tunggu konfirmasi

### Sebagai Admin

1. Login dengan akun admin di halaman login
2. Akses dashboard admin
3. Kelola produk (tambah, edit, hapus)
4. Kelola kategori produk
5. Lihat dan update status pesanan pelanggan
6. Kelola pesan kontak yang masuk

## Penjelasan Fitur Utama

### Sistem CRUD Produk

Admin dapat melakukan operasi CRUD pada produk:

- **Create**: Tambah produk baru dengan upload gambar, harga, stok, dan deskripsi
- **Read**: Lihat daftar semua produk dalam tabel admin
- **Update**: Edit informasi produk dan ganti gambar
- **Delete**: Hapus produk dari sistem

### Validasi Form dengan JavaScript

- Input form divalidasi secara real-time saat pengguna mengetik
- Pesan error muncul langsung di bawah field yang bermasalah
- Submit button dinonaktifkan sampai semua field valid
- Animasi smooth saat notifikasi muncul

### AJAX tanpa Reload Halaman

- Upload gambar produk dengan preview instan
- Filter produk berdasarkan kategori tanpa refresh
- Update keranjang belanja secara dinamis
- Validasi form tanpa pengiriman data
- Update status pesanan dengan animasi

### Desain Responsif

- Layout menyesuaikan dengan ukuran layar
- Menu mobile dengan toggle button
- Tabel produk yang scrollable di layar kecil
- Form yang optimal untuk touchscreen
- Gambar yang responsive dengan lazy loading

## Catatan Pengembangan

- Website menggunakan PDO untuk database abstraction
- Semua operasi database menggunakan prepared statements
- Folder `assets/uploads/` harus memiliki write permission
- Session timeout dapat dikonfigurasi di `config.php`
- Error handling menggunakan custom error messages

## Screenshot Fitur

Beberapa halaman utama website:

- Halaman beranda dengan kategori produk
- Katalog produk dengan filter kategori
- Detail produk dengan gambar dan deskripsi
- Keranjang belanja dengan total otomatis
- Panel admin dashboard dengan statistik
- Formulir manajemen produk
- Halaman update status pesanan

## Kontak dan Support

Untuk pertanyaan atau feedback tentang project ini, silakan hubungi:

- Email: admin@pesonanusantara.com
- Universitas: [Nama Universitas]
- Mata Kuliah: Pemrograman Web Semester 3

  - Register akun baru
  - Login dengan session management
  - Logout

6. **Keranjang Belanja**
   - Tambah produk ke keranjang (AJAX)
   - Update jumlah produk
   - Hapus produk dari keranjang
   - Checkout pesanan

### Untuk Admin

1. **Dashboard Admin**

   - Statistik total produk, pesanan, pendapatan
   - Daftar pesanan terbaru
   - Produk dengan stok menipis

2. **CRUD Produk**

   - Create: Tambah produk baru dengan upload gambar
   - Read: Lihat daftar semua produk
   - Update: Edit informasi produk
   - Delete: Hapus produk (dengan konfirmasi)

3. **CRUD Kategori**

   - Manajemen kategori produk

4. **Manajemen Pesanan**

   - Lihat semua pesanan
   - Update status pesanan
   - Detail pesanan dengan items

5. **Manajemen Pesan Kontak**
   - Lihat pesan dari formulir kontak
   - Tandai pesan sebagai sudah dibaca
   - Hapus pesan

## Teknologi yang Digunakan

### Frontend

- **HTML5**: Struktur halaman web
- **CSS3**: Styling dan layout responsif
- **JavaScript (Native)**: Interaktivitas dan validasi form
- **AJAX**: Request asynchronous tanpa reload halaman

### Backend

- **PHP (Native)**: Server-side logic tanpa framework
- **MySQL**: Database management
- **PDO**: Database connection dan query

### Fitur Khusus

- **Validasi JavaScript**: Real-time validation pada form
- **AJAX**: Dynamic content loading
- **Responsive Design**: Mobile-friendly layout
- **Session Management**: User authentication
- **File Upload**: Image upload untuk produk
- **CSRF Protection**: Security token untuk form
- **Prepared Statements**: SQL injection prevention

## Struktur Project

```
PesonaNusantara/
├── config.php                  # Konfigurasi database & aplikasi
├── database.sql                # SQL untuk setup database
├── index.php                   # Halaman beranda
├── about.php                   # Halaman tentang kami
├── contact.php                 # Halaman & form kontak
├── products.php                # Halaman daftar produk
├── product-detail.php          # Halaman detail produk
├── login.php                   # Halaman login
├── register.php                # Halaman register
├── logout.php                  # Script logout
│
├── admin/                      # Folder halaman admin
│   ├── dashboard.php           # Dashboard admin
│   ├── products.php            # Kelola produk
│   ├── product-create.php      # Tambah produk
│   └── product-edit.php        # Edit produk
│
├── ajax/                       # Folder AJAX handlers
│   ├── cart.php                # AJAX untuk keranjang
│   ├── products.php            # AJAX untuk produk
│   └── contacts.php            # AJAX untuk kontak
│
├── includes/                   # Folder file include
│   ├── Database.php            # Database connection class
│   ├── functions.php           # Helper functions
│   ├── User.php                # User model
│   ├── Product.php             # Product model
│   ├── Category.php            # Category model
│   ├── Order.php               # Order model
│   ├── Contact.php             # Contact model
│   ├── header.php              # Header template
│   ├── footer.php              # Footer template
│   └── admin-sidebar.php       # Admin sidebar
│
└── assets/                     # Folder aset
    ├── css/
    │   └── style.css           # Main stylesheet
    ├── js/
    │   ├── main.js             # Main JavaScript
    │   ├── contact-validation.js  # Validasi form kontak
    │   └── auth-validation.js     # Validasi form auth
    └── uploads/                # Folder upload produk
```

## Cara Instalasi

### Prasyarat

- **XAMPP** atau web server dengan PHP 7.4+ dan MySQL
- Web browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

1. **Clone atau Download Repository**

   ```bash
   git clone hhttps://github.com/MuhammadHaikhalAlHakim003/PesonaNusantara.git
   ```

2. **Pindahkan ke Folder htdocs**

   ```
   C:\xampp\htdocs\PesonaNusantara
   ```

3. **Buat Database**

   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Buat database: `pesonanusantara`
   - Import file `database.sql`

4. **Konfigurasi (config.php)**

   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'pesonanusantara');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. **Buat Folder Upload**

   ```
   PesonaNusantara/assets/uploads/
   ```

6. **Akses Website**
   ```
   http://localhost/PesonaNusantara
   ```

## Akun Default

**Admin:**

- Email: admin@pesonanusantara.com
- Password: password

## Catatan Penting

- **100% PHP Native** - Tanpa framework Laravel/CodeIgniter
- **No CSS Framework** - Tidak menggunakan Bootstrap/Tailwind
- **JavaScript Native** - Tanpa jQuery atau library lainnya
- **Sesuai Ketentuan UAS** - Memenuhi semua requirement dari dosen

## Developer

Kelompok 7
Universitas Negeri Surabaya

---

**© 2025 Pesona Nusantara - Website E-Commerce Tanpa Framework**
