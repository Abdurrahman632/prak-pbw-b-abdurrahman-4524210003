-- ==========================================================
-- Pertemuan 10: Penambahan Field Email & Angkatan
-- Database  : akademik_ci4
-- Penyusun  : Abdurrahman (4524210003)
-- ==========================================================

USE akademik_ci4;

ALTER TABLE mahasiswa
    ADD COLUMN IF NOT EXISTS email VARCHAR(120) NULL AFTER nama,
    ADD COLUMN IF NOT EXISTS angkatan YEAR NULL DEFAULT 2024 AFTER prodi;

UPDATE mahasiswa SET email = 'abdurrahman@kampus.ac.id', angkatan = 2024 WHERE nim = '4524210003';
UPDATE mahasiswa SET email = 'aryan@kampus.ac.id', angkatan = 2024 WHERE nim = '4524210016';
UPDATE mahasiswa SET email = 'farel@kampus.ac.id', angkatan = 2024 WHERE nim = '4524210061';
UPDATE mahasiswa SET email = 'nadia@kampus.ac.id', angkatan = 2024 WHERE nim = '4524210072';
