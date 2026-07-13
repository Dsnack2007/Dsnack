-- ============================================
-- Database: Toko D'Snack
-- Sistem Informasi Penjualan Berbasis Web
-- ============================================

CREATE DATABASE IF NOT EXISTS db_dsnack;
USE db_dsnack;

-- ============================================
-- Tabel Users (Admin & Customer)
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20),
    alamat TEXT,
    kota VARCHAR(50),
    provinsi VARCHAR(50),
    kode_pos VARCHAR(10),
    role ENUM('admin', 'customer') DEFAULT 'customer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel Kategori Produk
-- ============================================
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel Barang/Produk
-- ============================================
CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kd_barang VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    kategori_id INT,
    harga DECIMAL(12,2) NOT NULL,
    stok INT DEFAULT 0,
    berat INT DEFAULT 0 COMMENT 'dalam gram',
    deskripsi TEXT,
    gambar VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Tabel Pemesanan
-- ============================================
CREATE TABLE pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kd_pemesanan VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    metode_pembayaran ENUM('transfer', 'cod') DEFAULT 'transfer',
    bukti_pembayaran VARCHAR(255),
    catatan TEXT,
    alamat_pengiriman TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel Detail Pemesanan
-- ============================================
CREATE TABLE detail_pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pemesanan_id INT NOT NULL,
    barang_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (pemesanan_id) REFERENCES pemesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel Penjualan (Record transaksi selesai)
-- ============================================
CREATE TABLE penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kd_penjualan VARCHAR(30) NOT NULL UNIQUE,
    pemesanan_id INT NOT NULL,
    tanggal_jual DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pemesanan_id) REFERENCES pemesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel Pembelian (Stok masuk dari supplier)
-- ============================================
CREATE TABLE pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kd_pembelian VARCHAR(30) NOT NULL UNIQUE,
    tanggal_beli DATE NOT NULL,
    supplier VARCHAR(100),
    total DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel Detail Pembelian
-- ============================================
CREATE TABLE detail_pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pembelian_id INT NOT NULL,
    barang_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_beli DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (pembelian_id) REFERENCES pembelian(id) ON DELETE CASCADE,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel Keranjang Belanja
-- ============================================
CREATE TABLE keranjang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    barang_id INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Insert Data Default
-- ============================================

-- Admin Default (password: admin)
INSERT INTO users (username, email, password, nama_lengkap, no_telepon, role) VALUES
('admin', 'admin@dsnack.com', '$2y$10$N9qo8uLOickgx2ZMRZoMy.MqrqP6VDxlz0HVkUighLqO0j3zA0x.q', 'Administrator', '081234567890', 'admin');

-- Kategori Default
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Keripik', 'Berbagai macam keripik renyah'),
('Kue Kering', 'Aneka kue kering tradisional'),
('Camilan', 'Camilan ringan lainnya'),
('Makanan Tradisional', 'Makanan ringan tradisional khas');

-- Sample Produk
INSERT INTO barang (kd_barang, nama_barang, kategori_id, harga, stok, berat, deskripsi) VALUES
('BRG001', 'Kuping Gajah', 4, 25000, 100, 200, 'Kuping gajah renyah dengan taburan gula'),
('BRG002', 'Pisang Nangka', 4, 20000, 150, 250, 'Keripik pisang dengan aroma nangka'),
('BRG003', 'Emping Jagung', 1, 18000, 200, 150, 'Emping dari jagung pilihan'),
('BRG004', 'Marning Jagung', 1, 15000, 180, 200, 'Marning jagung gurih dan renyah'),
('BRG005', 'Opak Medan', 4, 22000, 120, 180, 'Opak khas Medan dengan rasa original'),
('BRG006', 'Keripik Singkong', 1, 12000, 250, 200, 'Keripik singkong renyah aneka rasa'),
('BRG007', 'Kue Nastar', 2, 45000, 50, 300, 'Kue nastar dengan isian nanas asli'),
('BRG008', 'Kue Putri Salju', 2, 40000, 60, 280, 'Kue putri salju lumer di mulut');

-- Sample Customer (password: user)
INSERT INTO users (username, email, password, nama_lengkap, no_telepon, alamat, kota, provinsi, kode_pos, role) VALUES
('user', 'user@email.com', '$2y$10$xLRsHFvMNdpFY8n5Y8K5qeGqTtCvLz0C5P3xRz5ixwq5TlS5kB5Iq', 'Budi Santoso', '081234567891', 'Jl. Merdeka No. 123', 'Jakarta', 'DKI Jakarta', '12345', 'customer');
