# Praktikum Pemrograman Berbasis Web - Pertemuan 3
**Topik:** Database MySQL Dasar (DDL, DML, Keys, dan Constraints)

---

## Identitas Mahasiswa

| Keterangan | Data |
| :--- | :--- |
| **Nama** | Abdurrahman |
| **NPM** | 4524210003 |
| **Kelas / Program Studi** | PBW-B / Teknik Informatika |
| **Mata Kuliah** | Praktikum Pemrograman Berbasis Web |

---

## Daftar File Tugas Pertemuan 3

* [`akademik_awal.sql`](akademik_awal.sql) — Skrip DDL & DML awal (Kode Program A dan Kode Program B sesuai Modul 3).
* [`Tugas-3_Akademik_Modifikasi.sql`](Tugas-3_Akademik_Modifikasi.sql) — Skrip modifikasi bermakna (penambahan kolom/constraint pada `mahasiswa`, pembuatan tabel `jadwal_kuliah`, dan query `JOIN`).
* [`akademik_export.sql`](akademik_export.sql) — Hasil *export* (`mysqldump`) database `akademik` dari MariaDB/XAMPP.

---

## 1. Eksekusi Kode Program Awal (Program A & Program B)

Pada tahap ini dilakukan pembuatan database `akademik` beserta empat tabel utama (`mahasiswa`, `dosen`, `mata_kuliah`, dan `krs`) lengkap dengan penerapan *Primary Key*, *Foreign Key*, serta *Constraints*, dilanjutkan dengan pengujian pengisian data awal.

> File skrip: [`akademik_awal.sql`](akademik_awal.sql)

```sql
-- 1. Membuat dan memilih database
CREATE DATABASE IF NOT EXISTS akademik
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE akademik;

-- 2. Membuat tabel induk: mahasiswa & dosen (Kode Program A)
CREATE TABLE mahasiswa (
    nim VARCHAR(15) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    prodi VARCHAR(80) NOT NULL,
    angkatan YEAR NOT NULL,
    ipk DECIMAL(3,2) DEFAULT 0.00,
    CHECK (ipk BETWEEN 0.00 AND 4.00)
) ENGINE=InnoDB;

CREATE TABLE dosen (
    nidn VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE
) ENGINE=InnoDB;

-- 3. Membuat tabel berelasi: mata_kuliah (Kode Program A)
CREATE TABLE mata_kuliah (
    kode_mk VARCHAR(12) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks TINYINT UNSIGNED NOT NULL,
    nidn VARCHAR(20),
    CONSTRAINT fk_mk_dosen FOREIGN KEY (nidn)
        REFERENCES dosen (nidn)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Membuat tabel transaksi: krs (Kode Program B)
CREATE TABLE krs (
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

SELECT * FROM krs;
```

---

## 2. Modifikasi Bermakna pada Program

> File skrip: [`Tugas-3_Akademik_Modifikasi.sql`](Tugas-3_Akademik_Modifikasi.sql)

### Modifikasi 1: Penambahan Kolom & Aturan Validasi pada Tabel `mahasiswa`
Menambahkan kolom `no_hp` dengan constraint `UNIQUE` agar nomor telepon tidak ganda, kolom `status` akademik menggunakan tipe `ENUM` dengan nilai bawaan `'Aktif'`, serta batasan `CHECK` pada tahun angkatan agar tidak menerima input di bawah tahun 2000.

```sql
USE akademik;

ALTER TABLE mahasiswa
    ADD COLUMN no_hp VARCHAR(15) UNIQUE AFTER email,
    ADD COLUMN status ENUM('Aktif', 'Cuti', 'Lulus') NOT NULL DEFAULT 'Aktif' AFTER ipk,
    ADD CONSTRAINT chk_angkatan CHECK (angkatan >= 2000);

-- Memperbarui data mahasiswa dengan nomor HP baru
UPDATE mahasiswa
SET no_hp = '081234567890'
WHERE nim = '2026001';

DESCRIBE mahasiswa;
```

### Modifikasi 2: Penambahan Tabel `jadwal_kuliah` & Query Laporan KRS (`JOIN`)
Menambahkan entitas baru `jadwal_kuliah` yang terhubung dengan `mata_kuliah` disertai validasi rentang waktu (`jam_selesai > jam_mulai`), lalu membuat query `JOIN` untuk menampilkan ringkasan Kartu Rencana Studi secara lengkap.

```sql
USE akademik;

CREATE TABLE jadwal_kuliah (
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

-- Mengisi data jadwal kuliah
INSERT INTO jadwal_kuliah (kode_mk, hari, jam_mulai, jam_selesai, ruangan) VALUES
('IF301', 'Kamis', '08:00:00', '10:30:00', 'Lab Komputer 2');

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
```

---

## 3. Penjelasan 5 Bagian Kode Paling Penting

1. **`CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`**  
   Menentukan standar pengodean karakter pada database agar mendukung penyimpanan berbagai simbol, karakter internasional, dan teks secara konsisten tanpa risiko karakter rusak.
2. **`PRIMARY KEY` (pada `nim`, `nidn`, `kode_mk`, dan `id`)**  
   Menjamin setiap baris data memiliki identitas yang unik dan tidak boleh bernilai kosong (`NULL`), sehingga proses pencarian data dan relasi antar-tabel berjalan akurat.
3. **`CHECK (ipk BETWEEN 0.00 AND 4.00)`**  
   Bertindak sebagai validasi integritas domain di tingkat database yang secara otomatis menolak input nilai IPK di luar rentang `0.00` hingga `4.00`.
4. **`FOREIGN KEY ... ON UPDATE CASCADE ON DELETE RESTRICT / SET NULL`**  
   Menjaga integritas referensial antara tabel induk dan tabel anak. Perubahan kode induk akan otomatis memperbarui tabel anak (`CASCADE`), sedangkan penghapusan mata kuliah yang sudah diambil di KRS ditolak (`RESTRICT`) agar riwayat akademik tetap terjaga.
5. **`CONSTRAINT uq_krs UNIQUE (nim, kode_mk, semester, tahun_ajaran)`**  
   Mencegah duplikasi pengambilan mata kuliah yang sama oleh mahasiswa yang sama pada semester dan tahun ajaran yang sama (*composite unique key*).

---

## 4. Dokumentasi Screenshot Sebelum dan Sesudah Modifikasi

### Sebelum Modifikasi
* **Daftar 4 Tabel Awal (`dosen`, `krs`, `mahasiswa`, `mata_kuliah`):**  
  ![Daftar 4 Tabel Sebelum Modifikasi](Screenshot%202026-12-10%20051653.png)

* **Data Awal Tabel `krs` (`SELECT * FROM krs`):**  
  ![Data Awal Tabel KRS](Screenshot%202026-12-10%20052109.png)

* **Struktur Awal Tabel `mahasiswa`:**  
  ![Struktur Awal Mahasiswa](Screenshot%202026-12-10%20052146.png)

### Sesudah Modifikasi
* **Struktur Baru Tabel `mahasiswa` (Penambahan `no_hp` dan `status`):**  
  ![Struktur Baru Mahasiswa](Screenshot%202026-12-10%20053255.png)

* **Daftar 5 Tabel Setelah Penambahan `jadwal_kuliah`:**  
  ![Daftar 5 Tabel Sesudah Modifikasi](Screenshot%202026-12-10%20053431.png)

* **Hasil Query `JOIN` KRS Lengkap:**  
  ![Hasil Query JOIN Sesudah Modifikasi](Screenshot%202026-12-10%20054017.png)

---

## 5. Analisis Error dan Langkah Perbaikan

### Pesan Error yang Muncul
```text
ERROR 1452 (23000): Cannot add or update a child row: a foreign key constraint fails (`akademik`.`krs`, CONSTRAINT `fk_krs_mahasiswa` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE ON UPDATE CASCADE)
```

### Penyebab Error
Error terjadi ketika menjalankan perintah `INSERT INTO krs` menggunakan nilai `nim` (misalnya `'2026099'`) yang belum terdaftar pada tabel induk `mahasiswa`, atau ketika mengeksekusi pengisian data tabel anak (`krs`) sebelum tabel induk (`mahasiswa` dan `mata_kuliah`) memiliki data.

### Langkah Perbaikan
1. Memeriksa daftar `nim` yang sudah terdaftar di tabel induk menggunakan perintah:
   ```sql
   SELECT nim, nama FROM mahasiswa;
   ```
2. Jika data mahasiswa belum tersedia, masukkan terlebih dahulu data mahasiswa ke tabel induk `mahasiswa`:
   ```sql
   INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk)
   VALUES ('2026099', 'Budi Wijaya', 'budi.2026099@mhs.ac.id', 'Teknik Informatika', 2026, 3.50);
   ```
3. Menjalankan ulang perintah `INSERT INTO krs` menggunakan `nim` dan `kode_mk` yang sudah valid di tabel induknya.
