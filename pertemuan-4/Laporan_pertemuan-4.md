# Praktikum Pemrograman Berbasis Web - Pertemuan 4
**Topik:** SQL Query Dasar (`SELECT`, `INSERT`, `UPDATE`, `DELETE`, `WHERE`, `ORDER BY`, `GROUP BY`, `LIMIT`)

---

## Identitas Mahasiswa

| Keterangan | Data |
| :--- | :--- |
| **Nama** | Abdurrahman |
| **NPM** | 4524210003 |
| **Kelas / Program Studi** | PBW-B / Teknik Informatika |
| **Mata Kuliah** | Praktikum Pemrograman Berbasis Web |

---

## Daftar File Tugas Pertemuan 4

* [`akademik_query_awal.sql`](akademik_query_awal.sql) — Skrip SQL Program A & Program B sesuai Modul 4.
* [`Tugas-4_Query_Modifikasi.sql`](Tugas-4_Query_Modifikasi.sql) — Skrip SQL hasil 2 modifikasi bermakna (filter multi-kondisi + `CASE WHEN` dan rekap statistik `GROUP BY` + `HAVING` + pola `DELETE` aman).

---

## 1. Eksekusi Kode Program Awal (Program A & Program B)

Pada tahap ini dijalankan perintah DML dasar pada database `akademik` yang sudah dibuat di Pertemuan 3: menambahkan data awal `mahasiswa` (Program A), menyaring data berprestasi menggunakan `WHERE ipk >= 3.50`, mengurutkan dengan `ORDER BY` dan `LIMIT`, memperbarui IPK dengan `UPDATE`, menghitung rekap per program studi menggunakan `GROUP BY`, serta melakukan verifikasi `SELECT` sebelum menjalankan `DELETE` (Program B).

> File skrip: [`akademik_query_awal.sql`](akademik_query_awal.sql)

```sql
USE akademik;

-- Program A: INSERT & SELECT dengan WHERE, ORDER BY, LIMIT
INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk) VALUES
('2026001', 'Andi Pratama', 'andi@kampus.ac.id', 'Teknik Informatika', 2026, 3.75),
('2026002', 'Siti Rahma', 'siti@kampus.ac.id', 'Sistem Informasi', 2026, 3.82),
('2025003', 'Budi Santoso', 'budi@kampus.ac.id', 'Teknik Informatika', 2025, 3.20);

SELECT nim, nama, prodi, ipk
FROM mahasiswa
WHERE ipk >= 3.50
ORDER BY ipk DESC, nama ASC
LIMIT 10;

-- Program B: UPDATE, GROUP BY + Agregat, & Verifikasi sebelum DELETE
UPDATE mahasiswa
SET ipk = 3.40
WHERE nim = '2025003';

SELECT prodi, COUNT(*) AS jumlah, ROUND(AVG(ipk), 2) AS rata_ipk
FROM mahasiswa
GROUP BY prodi
ORDER BY jumlah DESC;

SELECT * FROM mahasiswa WHERE nim = '2025003';
DELETE FROM mahasiswa WHERE nim = '2025003';
```

---

## 2. Modifikasi Bermakna pada Program

> File skrip: [`Tugas-4_Query_Modifikasi.sql`](Tugas-4_Query_Modifikasi.sql)

### Modifikasi 1: Perluasan Dataset, Filter Multi-Kondisi (`WHERE` Majemuk), & Klasifikasi Predikat (`CASE WHEN`)
Menambahkan data mahasiswa lintas program studi (`Teknik Informatika`, `Sistem Informasi`, `Bisnis Digital`) dan angkatan (`2024`–`2026`), melakukan pembaruan data `no_hp` dan `ipk` secara aman, lalu menyusun query seleksi mahasiswa aktif berprestasi menggunakan kombinasi `WHERE ... AND ... BETWEEN` serta kolom terhitung `CASE WHEN` untuk menampilkan `predikat_akademik`.

```sql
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
```

### Modifikasi 2: Rekap Statistik Akademik (`GROUP BY` + `HAVING`) & Simulasi Penghapusan Data Uji Secara Aman
Mengembangkan query agregat per program studi dengan menambahkan metrik `MAX(ipk)` dan `MIN(ipk)` di samping `COUNT(*)` dan `ROUND(AVG(ipk), 2)`, lalu menyaring kelompok menggunakan `HAVING rata_ipk >= 3.40` dan mengurutkan berdasarkan rata-rata IPK tertinggi. Selain itu, dilakukan simulasi input data uji (`nim = '2025099'`), verifikasi baris target sebelum `DELETE`, dan verifikasi ulang setelah `DELETE`.

```sql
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
```

---

## 3. Penjelasan 5 Bagian Kode Paling Penting

1. **`WHERE status = 'Aktif' AND ipk >= 3.00 AND angkatan BETWEEN 2024 AND 2026`**  
   Menyaring baris data sebelum diproses lebih lanjut menggunakan beberapa kondisi logika sekaligus (`AND` dan `BETWEEN`), sehingga hasil query hanya menampilkan mahasiswa aktif pada rentang angkatan dan IPK tertentu.
2. **`ORDER BY ipk DESC, nama ASC` dan `LIMIT 5`**  
   Mengurutkan hasil secara bertingkat dari IPK tertinggi ke terendah lalu berdasarkan nama secara alfabetis jika IPK sama, kemudian membatasi tampilan hanya 5 baris teratas.
3. **`CASE WHEN ... THEN ... ELSE ... END AS predikat_akademik`**  
   Ekspresi kondisional di dalam `SELECT` untuk mengklasifikasikan nilai IPK secara dinamis menjadi label predikat (`Cum Laude`, `Sangat Memuaskan`, `Memuaskan`) tanpa harus mengubah struktur tabel.
4. **`GROUP BY prodi` bersama `COUNT(*)`, `ROUND(AVG(ipk), 2)`, `MAX(ipk)`, `MIN(ipk)` dan `HAVING`**  
   Mengelompokkan baris berdasarkan program studi untuk menghitung ringkasan statistik per kelompok, sedangkan `HAVING` menyaring hasil setelah proses agregasi selesai (berbeda dengan `WHERE` yang menyaring sebelum pengelompokan).
5. **Pola verifikasi `SELECT ... WHERE nim = '...'` sebelum `UPDATE` / `DELETE`**  
   Memastikan kondisi `WHERE` tepat mengenai baris target sebelum data diubah atau dihapus secara permanen, sehingga mencegah kerusakan data massal akibat kelalaian kondisi filter.

---

## 4. Dokumentasi Screenshot Sebelum dan Sesudah Modifikasi

### Sebelum Modifikasi
* **Data Mahasiswa setelah Eksekusi Program A (`SELECT * FROM mahasiswa`):**  
  ![Data Mahasiswa Sebelum Modifikasi](sebelum_modifikasi_data.png)

* **Hasil Query Agregat `GROUP BY prodi` Program B:**  
  ![Hasil Query GROUP BY Sebelum Modifikasi](sebelum_modifikasi_group.png)

### Sesudah Modifikasi
* **Hasil Seleksi Mahasiswa Aktif dengan Filter Majemuk & `CASE WHEN predikat_akademik`:**  
  ![Hasil Seleksi Sesudah Modifikasi](sesudah_modifikasi_seleksi.png)

* **Hasil Rekap Statistik Akademik (`GROUP BY` + `HAVING` + `MAX`/`MIN`):**  
  ![Hasil Rekap Statistik Sesudah Modifikasi](sesudah_modifikasi_rekap.png)

---

## 5. Analisis Error dan Langkah Perbaikan

### Pesan Error yang Muncul
```text
ERROR 1062 (23000): Duplicate entry '2026001' for key 'PRIMARY'
```

### Penyebab Error
Error muncul saat menjalankan perintah `INSERT INTO mahasiswa` pada Kode Program A secara langsung, karena `nim = '2026001'` sudah tersimpan sebelumnya pada tabel `mahasiswa` sejak praktikum Pertemuan 3. Kolom `nim` bertipe `PRIMARY KEY` sehingga menolak nilai ganda.

### Langkah Perbaikan
1. Memeriksa terlebih dahulu data yang sudah ada di tabel `mahasiswa` dengan:
   ```sql
   SELECT nim, nama, email FROM mahasiswa;
   ```
2. Menggunakan klausa `ON DUPLICATE KEY UPDATE` pada `INSERT` (atau menghapus/menyesuaikan data uji yang bentrok terlebih dahulu) agar skrip dapat dijalankan ulang secara aman (*idempoten*) tanpa error duplikasi primary key:
   ```sql
   INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk)
   VALUES ('2026001', 'Andi Pratama', 'andi@kampus.ac.id', 'Teknik Informatika', 2026, 3.75)
   ON DUPLICATE KEY UPDATE
       nama = VALUES(nama),
       email = VALUES(email),
       prodi = VALUES(prodi),
       angkatan = VALUES(angkatan),
       ipk = VALUES(ipk);
   ```
