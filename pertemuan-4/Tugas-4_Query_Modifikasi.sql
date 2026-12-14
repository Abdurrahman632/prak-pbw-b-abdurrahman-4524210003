-- ==========================================================
-- Tugas 4: Modifikasi Bermakna SQL Query Dasar
-- Mata Kuliah : Praktikum Pemrograman Berbasis Web
-- Penyusun    : Abdurrahman (4524210003)
-- ==========================================================

USE akademik;

-- ----------------------------------------------------------
-- Modifikasi 1: Perluasan Dataset & Query Filter Multi-Kondisi
-- dengan Kolom Predikat Akademik (CASE WHEN)
-- ----------------------------------------------------------
INSERT INTO mahasiswa (nim, nama, email, no_hp, prodi, angkatan, ipk, status) VALUES
('4524210003', 'Abdurrahman', 'abdurrahman@kampus.ac.id', '081298765432', 'Teknik Informatika', 2024, 3.85, 'Aktif'),
('2025004', 'Dewi Lestari', 'dewi@kampus.ac.id', '081345678901', 'Sistem Informasi', 2025, 3.62, 'Aktif'),
('2024005', 'Rizky Pratama', 'rizky@kampus.ac.id', '081456789012', 'Bisnis Digital', 2024, 3.45, 'Aktif'),
('2024006', 'Nadia Putri', 'nadia@kampus.ac.id', '081567890123', 'Bisnis Digital', 2024, 3.90, 'Lulus')
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    email = VALUES(email),
    no_hp = VALUES(no_hp),
    prodi = VALUES(prodi),
    angkatan = VALUES(angkatan),
    ipk = VALUES(ipk),
    status = VALUES(status);

-- Verifikasi sebelum UPDATE data Budi Santoso
SELECT nim, nama, no_hp, ipk FROM mahasiswa WHERE nim = '2025003';

UPDATE mahasiswa
SET no_hp = '081122334455', ipk = 3.48
WHERE nim = '2025003';

-- Query seleksi mahasiswa aktif berprestasi + kategori predikat
SELECT
    nim,
    nama,
    prodi,
    angkatan,
    ipk,
    CASE
        WHEN ipk >= 3.75 THEN 'Cum Laude'
        WHEN ipk >= 3.25 THEN 'Sangat Memuaskan'
        ELSE 'Memuaskan'
    END AS predikat_akademik
FROM mahasiswa
WHERE status = 'Aktif'
  AND ipk >= 3.00
  AND angkatan BETWEEN 2024 AND 2026
ORDER BY ipk DESC, nama ASC
LIMIT 5;

-- ----------------------------------------------------------
-- Modifikasi 2: Rekap Statistik Prodi (GROUP BY + HAVING)
-- & Simulasi Penghapusan Data Uji Secara Aman
-- ----------------------------------------------------------
-- Rekap jumlah mahasiswa, rata-rata, nilai tertinggi & terendah per prodi
SELECT
    prodi,
    COUNT(*) AS total_mahasiswa,
    ROUND(AVG(ipk), 2) AS rata_ipk,
    MAX(ipk) AS ipk_tertinggi,
    MIN(ipk) AS ipk_terendah
FROM mahasiswa
GROUP BY prodi
HAVING rata_ipk >= 3.40
ORDER BY rata_ipk DESC;

-- Tambah data uji sementara untuk pengujian pola DELETE aman
INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk, status)
VALUES ('2025099', 'Data Uji Sementara', 'uji2025099@kampus.ac.id', 'Teknik Informatika', 2025, 2.85, 'Cuti')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

-- Verifikasi target baris sebelum DELETE
SELECT nim, nama, prodi, status FROM mahasiswa WHERE nim = '2025099';

-- Penghapusan baris uji
DELETE FROM mahasiswa WHERE nim = '2025099';

-- Verifikasi setelah DELETE (hasil harus kosong / 0 rows)
SELECT nim, nama, prodi, status FROM mahasiswa WHERE nim = '2025099';
