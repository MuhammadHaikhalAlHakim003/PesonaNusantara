-- Database Setup untuk PesonaNusantara
-- Jalankan script ini di phpMyAdmin atau MySQL client

-- Buat database
CREATE DATABASE IF NOT EXISTS pesonanusantara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE pesonanusantara;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    email_verified_at DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    stock INT NOT NULL DEFAULT 0,
    price INT NOT NULL,
    image VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount INT NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel order_items
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel contacts (untuk formulir kontak)
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data admin default
INSERT INTO users (name, email, password, role, email_verified_at, created_at) VALUES
('Admin', 'admin@pesonanusantara.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW());
-- Password: password

-- Insert data categories
INSERT INTO categories (name, description, created_at) VALUES
('Batik', 'Kain tradisional Indonesia dengan motif yang indah', NOW()),
('Kerajinan Tangan', 'Berbagai kerajinan tangan khas Nusantara', NOW()),
('Makanan Khas', 'Makanan tradisional dari berbagai daerah', NOW()),
('Pakaian Adat', 'Pakaian tradisional dari berbagai suku', NOW()),
('Aksesoris', 'Aksesoris tradisional Indonesia', NOW());

-- Insert data products contoh
INSERT INTO products (category_id, name, description, stock, price, image, created_at) VALUES
(1, 'Batik Tulis Solo', 'Batik tulis asli dari Solo dengan motif klasik yang elegan', 50, 350000, 'batik-solo.jpg', NOW()),
(1, 'Batik Cap Pekalongan', 'Batik cap khas Pekalongan dengan warna cerah', 75, 200000, 'batik-pekalongan.jpg', NOW()),
(2, 'Wayang Kulit Jawa', 'Wayang kulit asli buatan pengrajin Jawa', 20, 500000, 'wayang.jpg', NOW()),
(2, 'Keris Pusaka', 'Keris tradisional dengan pamor yang indah', 10, 2000000, 'keris.jpg', NOW()),
(3, 'Kopi Gayo Aceh', 'Kopi arabika premium dari dataran tinggi Gayo', 100, 80000, 'kopi-gayo.jpg', NOW()),
(3, 'Dodol Garut', 'Dodol khas Garut dengan rasa manis legit', 150, 50000, 'dodol.jpg', NOW()),
(4, 'Kebaya Encim', 'Kebaya tradisional dengan bordiran halus', 30, 750000, 'kebaya.jpg', NOW()),
(5, 'Kalung Perak Bali', 'Kalung perak handmade dari Bali', 40, 300000, 'kalung-bali.jpg', NOW());
