\-- Database: canang_db
DROP DATABASE IF EXISTS canang_db;
CREATE DATABASE IF NOT EXISTS canang_db;
USE canang_db;

-- =====================================================
-- Table: users (perhatikan nama tabel JAMAK)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    email VARCHAR(100),
    role ENUM('admin', 'operator') DEFAULT 'admin',
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin dengan password di-hash
INSERT INTO users (username, password, nama_lengkap, email, role) 
VALUES ('admin', MD5('admin123'), 'Administrator', 'admin@canang.com', 'admin');

-- Insert operator (opsional)
INSERT INTO users (username, password, nama_lengkap, email, role) 
VALUES ('operator', MD5('operator123'), 'Operator', 'operator@canang.com', 'operator');

-- =====================================================
-- Table: products
-- =====================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    kategori VARCHAR(100),
    deskripsi TEXT,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- Table: keranjang
-- =====================================================
CREATE TABLE IF NOT EXISTS keranjang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    quantity INT DEFAULT 1,
    session_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- =====================================================
-- Cek hasil
-- =====================================================
SELECT 'USERS' as 'TABLE', COUNT(*) as 'TOTAL' FROM users
UNION ALL
SELECT 'PRODUCTS', COUNT(*) FROM products
UNION ALL
SELECT 'KERANJANG', COUNT(*) FROM keranjang;

-- Lihat data users
SELECT id, username, password, nama_lengkap, role FROM users;