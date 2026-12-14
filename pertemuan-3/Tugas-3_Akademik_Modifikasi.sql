-- ==========================================================
-- Tugas 3: Modifikasi Bermakna Database Akademik
-- Mata Kuliah : Praktikum Pemrograman Berbasis Web
-- Penyusun    : Abdurrahman (4524210003)
-- ==========================================================

USE akademik;

-- ----------------------------------------------------------
-- Modifikasi 1: Penambahan Kolom & Aturan Validasi pada
-- tabel mahasiswa (no_hp UNIQUE, status ENUM, chk_angkatan)
-- ----------------------------------------------------------
ALTER TABLE mahasiswa
    ADD COLUMN no_hp VARCHAR(15) UNIQUE AFTER email,
    ADD COLUMN status ENUM('Aktif', 'Cuti', 'Lulus') NOT NULL DEFAULT 'Aktif' AFTER ipk,
    ADD CONSTRAINT chk_angkatan CHECK (angkatan >= 2000);

UPDATE mahasiswa
SET no_hp = '081234567890'
WHERE nim = '2026001';

DESCRIBE mahasiswa;

-- ----------------------------------------------------------
-- Modifikasi 2: Penambahan Tabel jadwal_kuliah dengan
-- validasi waktu & Foreign Key, serta Query Laporan JOIN
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS jadwal_kuliah (
    id_jadwal INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_mk VARCHAR(12) NOT NULL,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    ruangan VARCHAR(20) NOT NULL,
    CONSTRAINT chk_waktu CHECK (jam_selesai > jam_mulai),
    CONSTRAINT fk_jadwal_mk FOREIGN KEY (kode_mk)
        REFERENCES mata_kuliah (kode_mk)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO jadwal_kuliah (kode_mk, hari, jam_mulai, jam_selesai, ruangan) VALUES
('IF301', 'Kamis', '08:00:00', '10:30:00', 'Lab Komputer 2');

SHOW TABLES;

-- Query gabungan antar-tabel (KRS, Mahasiswa, Mata Kuliah, Dosen, dan Jadwal)
SELECT
    m.nim,
    m.nama AS nama_mahasiswa,
    mk.kode_mk,
    mk.nama_mk,
    mk.sks,
    d.nama AS dosen_pengampu,
    j.hari,
    j.jam_mulai,
    j.ruangan,
    k.nilai_huruf
FROM krs k
JOIN mahasiswa m ON k.nim = m.nim
JOIN mata_kuliah mk ON k.kode_mk = mk.kode_mk
LEFT JOIN dosen d ON mk.nidn = d.nidn
LEFT JOIN jadwal_kuliah j ON mk.kode_mk = j.kode_mk;
