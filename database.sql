CREATE DATABASE IF NOT EXISTS inventaris_toko CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventaris_toko;

DROP TABLE IF EXISTS transaksi_keluar;
DROP TABLE IF EXISTS transaksi_masuk;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) DEFAULT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    kode_produk VARCHAR(30) DEFAULT NULL UNIQUE,
    harga_beli DECIMAL(12,2) NOT NULL,
    harga_jual DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    path VARCHAR(255) DEFAULT NULL,
    deskripsi TEXT DEFAULT NULL,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE transaksi_masuk (
    id_masuk INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT NOT NULL,
    id_user INT NOT NULL,
    tanggal_masuk DATE NOT NULL,
    jumlah_masuk INT NOT NULL,
    keterangan VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE transaksi_keluar (
    id_keluar INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT NOT NULL,
    id_user INT NOT NULL,
    tanggal_keluar DATE NOT NULL,
    jumlah_keluar INT NOT NULL,
    keterangan VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Data awal pengguna (password default: password)
INSERT INTO users (nama, username, email, password, role) VALUES
('Administrator', 'admin', 'admin@inventaristoko.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Kasir Satu', 'kasir', 'kasir@inventaristoko.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Data awal kategori
INSERT INTO kategori (nama_kategori) VALUES
('Makanan'),
('Minuman'),
('Kebutuhan Rumah');

-- Data awal produk (sudah diperbaiki dengan tanda kutip pada path)
INSERT INTO produk (id_kategori, nama_produk, kode_produk, harga_beli, harga_jual, stok, path, deskripsi) VALUES
(1, 'Beras 5kg', 'BR-001', 55000, 65000, 20, 'produk/produk_6a40ae74aab5c7.48228427.jpg', 'Beras premium kemasan 5 kilogram'),
(2, 'Air Mineral 600ml', 'AM-001', 2500, 4000, 50, 'produk/produk_6a40ade641f101.24424888.jpg', 'Air mineral kemasan botol 600ml'),
(3, 'Sabun Cuci Piring', 'SC-001', 8000, 12000, 5, 'produk/produk_6a40aeb5d2b0f4.12613621.png', 'Sabun cuci piring kemasan pouch 400ml');

-- Contoh data awal transaksi agar dashboard & laporan langsung terisi
INSERT INTO transaksi_masuk (id_produk, id_user, tanggal_masuk, jumlah_masuk, keterangan) VALUES
(1, 1, CURDATE(), 25, 'Restok awal dari Supplier Beras Makmur'),
(2, 1, CURDATE(), 60, 'Pengiriman mingguan Distributor Air'),
(3, 1, CURDATE(), 10, 'Restok dari Agen Kebersihan');

INSERT INTO transaksi_keluar (id_produk, id_user, tanggal_keluar, jumlah_keluar, keterangan) VALUES
(1, 2, CURDATE(), 5, 'Penjualan harian'),
(2, 2, CURDATE(), 10, 'Penjualan harian'),
(3, 2, CURDATE(), 5, 'Penjualan harian');
