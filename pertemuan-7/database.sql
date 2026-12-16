-- ==========================================================
-- Pertemuan 7: Konsep MVC (Database Aplikasi Penjualan)
-- Mata Kuliah : Praktikum Pemrograman Berbasis Web
-- Penyusun    : Abdurrahman (4524210003)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS penjualan_mvc
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE penjualan_mvc;

CREATE TABLE IF NOT EXISTS produk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) NOT NULL UNIQUE,
    nama_produk VARCHAR(120) NOT NULL,
    kategori VARCHAR(60) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_harga_nonnegatif CHECK (harga >= 0)
) ENGINE=InnoDB;

INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok) VALUES
('PRD001', 'Laptop ASUS VivoBook 14', 'Elektronik', 8500000.00, 12),
('PRD002', 'Mouse Wireless Logitech M331', 'Aksesoris', 275000.00, 35),
('PRD003', 'Keyboard Mechanical Keychron K2', 'Aksesoris', 1250000.00, 18),
('PRD004', 'Monitor LG 24 Inch IPS', 'Elektronik', 2150000.00, 9)
ON DUPLICATE KEY UPDATE
    nama_produk = VALUES(nama_produk),
    kategori = VALUES(kategori),
    harga = VALUES(harga),
    stok = VALUES(stok);
