CREATE DATABASE IF NOT EXISTS toko_kue;
USE toko_kue;

-- Tabel User dengan Role
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'pelanggan') NOT NULL
);

-- Tabel Master Produk
CREATE TABLE produk (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kue VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL
);

-- Tabel Transaksi (Header)
CREATE TABLE pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_bayar INT,
    FOREIGN KEY (id_user) REFERENCES users(id)
);

-- Tabel Transaksi (Detail)
CREATE TABLE detail_pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_pesanan INT,
    id_produk INT,
    jumlah INT,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id),
    FOREIGN KEY (id_produk) REFERENCES produk(id)
);

-- SEEDER DATA (Akun Login & Produk Awal)
-- Password:
-- admin -> admin123
-- pelanggan -> pelanggan123
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('pelanggan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pelanggan');

INSERT INTO produk (nama_kue, harga, stok) VALUES 
('Lapis Legit Premium', 50000, 15),
('Brownies Melted', 75000, 8),
('Red Velvet Cake', 150000, 5);