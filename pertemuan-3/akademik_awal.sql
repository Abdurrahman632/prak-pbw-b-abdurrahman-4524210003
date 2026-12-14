-- ==========================================================
-- Pertemuan 3: Database MySQL Dasar (Program A & Program B)
-- Mata Kuliah : Praktikum Pemrograman Berbasis Web
-- Penyusun    : Abdurrahman (4524210003)
-- ==========================================================

-- 1. Membuat dan memilih database (Program A)
CREATE DATABASE IF NOT EXISTS akademik
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE akademik;

-- 2. Membuat tabel induk: mahasiswa & dosen (Program A)
CREATE TABLE IF NOT EXISTS mahasiswa (
    nim VARCHAR(15) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    prodi VARCHAR(80) NOT NULL,
    angkatan YEAR NOT NULL,
    ipk DECIMAL(3,2) DEFAULT 0.00,
    CHECK (ipk BETWEEN 0.00 AND 4.00)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS dosen (
    nidn VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE
) ENGINE=InnoDB;

-- 3. Membuat tabel berelasi: mata_kuliah (Program A)
CREATE TABLE IF NOT EXISTS mata_kuliah (
    kode_mk VARCHAR(12) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks TINYINT UNSIGNED NOT NULL,
    nidn VARCHAR(20),
    CONSTRAINT fk_mk_dosen FOREIGN KEY (nidn)
        REFERENCES dosen (nidn)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Membuat tabel transaksi: krs (Program B / Pengembangan)
CREATE TABLE IF NOT EXISTS krs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(15) NOT NULL,
    kode_mk VARCHAR(12) NOT NULL,
    semester TINYINT UNSIGNED NOT NULL,
    tahun_ajaran VARCHAR(9) NOT NULL,
    nilai_huruf CHAR(2) NULL,
    CONSTRAINT uq_krs UNIQUE (nim, kode_mk, semester, tahun_ajaran),
    CONSTRAINT fk_krs_mahasiswa FOREIGN KEY (nim)
        REFERENCES mahasiswa (nim)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_krs_mk FOREIGN KEY (kode_mk)
        REFERENCES mata_kuliah (kode_mk)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Pengujian input data awal (dari tabel induk ke tabel anak)
INSERT INTO dosen (nidn, nama, email) VALUES
('0412088501', 'Dr. Budi Santoso, M.Kom.', 'budi.santoso@kampus.ac.id');

INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk) VALUES
('2026001', 'Andi Pratama', 'andi.2026001@mhs.ac.id', 'Teknik Informatika', 2026, 3.75);

INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, nidn) VALUES
('IF301', 'Pemrograman Berbasis Web', 3, '0412088501');

INSERT INTO krs (nim, kode_mk, semester, tahun_ajaran, nilai_huruf) VALUES
('2026001', 'IF301', 3, '2026/2027', 'A');

-- 6. Verifikasi hasil tabel awal
SHOW TABLES;
DESCRIBE mahasiswa;
SELECT * FROM krs;
