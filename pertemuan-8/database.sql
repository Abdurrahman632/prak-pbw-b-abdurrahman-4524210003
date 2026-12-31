-- ==========================================================
-- Pertemuan 8: Pengenalan Framework Web - CodeIgniter 4
-- Database  : akademik_ci4
-- Kelompok  :
--   - Abdurrahman (4524210003)
--   - Aryan Faathir Asq Gunawan (4524210016)
--   - Muhammad Farel Alberto (4524210061)
--   - Nadia Chelsea Alifia Ashab (4524210072)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS akademik_ci4
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE akademik_ci4;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(15) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    ipk DECIMAL(3,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB;

INSERT INTO mahasiswa (nim, nama, prodi, ipk) VALUES
('4524210003', 'Abdurrahman', 'Teknik Informatika', 3.85),
('4524210016', 'Aryan Faathir Asq Gunawan', 'Teknik Informatika', 3.78),
('4524210061', 'Muhammad Farel Alberto', 'Teknik Informatika', 3.72),
('4524210072', 'Nadia Chelsea Alifia Ashab', 'Teknik Informatika', 3.80)
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    prodi = VALUES(prodi),
    ipk = VALUES(ipk);
