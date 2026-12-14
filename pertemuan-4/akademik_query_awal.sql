-- ==========================================================
-- Pertemuan 4: SQL Query Dasar (Program A & Program B)
-- Mata Kuliah : Praktikum Pemrograman Berbasis Web
-- Penyusun    : Abdurrahman (4524210003)
-- ==========================================================

USE akademik;

-- ----------------------------------------------------------
-- Persiapan agar skrip idempoten saat dijalankan ulang
-- (Menghapus data uji Pertemuan 4 jika sebelumnya sudah ada,
--  lalu memastikan data Program A tersimpan bersih)
-- ----------------------------------------------------------
DELETE FROM mahasiswa WHERE nim IN ('2026002', '2025003');

-- Memastikan NIM 2026001 sesuai contoh Program A
INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk)
VALUES ('2026001', 'Andi Pratama', 'andi@kampus.ac.id', 'Teknik Informatika', 2026, 3.75)
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    email = VALUES(email),
    prodi = VALUES(prodi),
    angkatan = VALUES(angkatan),
    ipk = VALUES(ipk);

-- ----------------------------------------------------------
-- 1. Contoh Kode Program A (INSERT & SELECT + WHERE/ORDER/LIMIT)
-- ----------------------------------------------------------
INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk) VALUES
('2026002', 'Siti Rahma', 'siti@kampus.ac.id', 'Sistem Informasi', 2026, 3.82),
('2025003', 'Budi Santoso', 'budi@kampus.ac.id', 'Teknik Informatika', 2025, 3.20);

-- Menampilkan seluruh data mahasiswa setelah INSERT
SELECT nim, nama, email, prodi, angkatan, ipk
FROM mahasiswa
ORDER BY nim ASC;

-- Seleksi mahasiswa dengan IPK >= 3.50 (Program A)
SELECT nim, nama, prodi, ipk
FROM mahasiswa
WHERE ipk >= 3.50
ORDER BY ipk DESC, nama ASC
LIMIT 10;

-- ----------------------------------------------------------
-- 2. Contoh Kode Program B (UPDATE, GROUP BY, & DELETE aman)
-- ----------------------------------------------------------
-- Mengubah data IPK Budi Santoso
UPDATE mahasiswa
SET ipk = 3.40
WHERE nim = '2025003';

-- Rekap jumlah mahasiswa dan rata-rata IPK per prodi
SELECT prodi, COUNT(*) AS jumlah, ROUND(AVG(ipk), 2) AS rata_ipk
FROM mahasiswa
GROUP BY prodi
ORDER BY jumlah DESC;

-- Verifikasi sebelum penghapusan
SELECT * FROM mahasiswa WHERE nim = '2025003';
DELETE FROM mahasiswa WHERE nim = '2025003';

-- Verifikasi sisa data mahasiswa
SELECT nim, nama, prodi, angkatan, ipk FROM mahasiswa;
