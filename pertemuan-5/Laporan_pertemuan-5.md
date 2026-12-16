# Praktikum Pemrograman Berbasis Web - Pertemuan 5
**Topik:** Integrasi PHP dan MySQL (MySQLi, Menampilkan Data, Form Input, & Prepared Statement)

---

## Identitas Mahasiswa

| Keterangan | Data |
| :--- | :--- |
| **Nama** | Abdurrahman |
| **NPM** | 4524210003 |
| **Kelas / Program Studi** | PBW-B / Teknik Informatika |
| **Mata Kuliah** | Praktikum Pemrograman Berbasis Web |

---

## 1. Eksekusi Program Awal (Sesuai Modul 5)

Pada tahap awal dibangun koneksi database menggunakan `mysqli_connect` (`koneksi.php`), halaman daftar data dan form input polos untuk tabel `mahasiswa` (`tampil.php`), serta handler penyimpanan berbasis `$_POST` dan `mysqli_query` (`simpan.php`).

```php
<?php
// koneksi.php
$host = "localhost";
$user = "root";
$password = "";
$database = "akademik";

$koneksi = mysqli_connect($host, $user, $password, $database);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
```

```php
<?php
// tampil.php (cuplikan tampilan awal)
include "koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");
while ($data = mysqli_fetch_assoc($query)) {
    echo htmlspecialchars($data['nim']) . " - " . htmlspecialchars($data['nama']) . "<br>";
}
```

---

## 2. Studi Kasus Berbeda & Modifikasi Bermakna

Sebagai studi kasus berbeda, aplikasi dikembangkan menjadi **Portal Data Mata Kuliah & Dosen Pengampu** (`Tugas-5_Koneksi.php` dan `Tugas-5_MataKuliah.php`) yang mengelola tabel `mata_kuliah` berelasi dengan tabel `dosen` pada database `akademik`.

### Modifikasi 1: Migrasi ke MySQLi Object-Oriented, Prepared Statement, & Validasi Server-Side
- Mengganti koneksi prosedural dengan **MySQLi Object-Oriented** (`new mysqli(...)`) disertai `set_charset('utf8mb4')` dan `mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT)`.
- Mengganti interpolasi variabel langsung di query SQL dengan **Prepared Statement** (`$conn->prepare(...)` + `bind_param(...)`) pada proses `INSERT` maupun pengecekan duplikasi `kode_mk` dan validasi `nidn` dosen agar aman dari SQL Injection.
- Menambahkan **field relasi `nidn` (dropdown Dosen Pengampu)** dari tabel `dosen` serta **validasi server-side** (format `kode_mk`, panjang `nama_mk`, rentang `sks` 1–6, dan cek duplikasi kode MK).

### Modifikasi 2: Query `LEFT JOIN` + Filter Pencarian & Peningkatan Tampilan UI
- Mengubah query tampil menjadi `LEFT JOIN dosen` yang menampilkan kode MK, nama mata kuliah, badge SKS, dan nama dosen pengampu, dilengkapi fitur pencarian dinamis (`?cari=...`) berbasis `LIKE` dengan prepared statement.
- Menambahkan kartu ringkasan statistik (**Total Mata Kuliah**, **Total Beban SKS**, dan **Dosen Terdaftar**), notifikasi status sukses/error yang ramah pengguna, serta tata letak CSS modern dan responsif.

---

## 3. Penjelasan 5 Bagian Kode Paling Penting

1. **`$conn = new mysqli(...)` dengan `set_charset('utf8mb4')` dan `mysqli_report(...)`**  
   Membuat koneksi MySQLi berbasis objek secara terpusat di `Tugas-5_Koneksi.php`, memastikan pengodean karakter UTF-8 konsisten, serta mengaktifkan pelaporan error terstruktur lewat exception.
2. **`$stmtInsert = $conn->prepare('INSERT INTO mata_kuliah ... VALUES (?, ?, ?, ?)')` & `bind_param(...)`**  
   Memisahkan struktur perintah SQL dari nilai input pengguna sehingga karakter khusus seperti tanda petik tidak merusak sintaks query sekaligus mencegah serangan SQL Injection.
3. **Fungsi `validasiInputMataKuliah(mysqli $conn, array $input)`**  
   Memeriksa kesesuaian format `kode_mk` (`preg_match`), rentang angka `sks` (`1..6`), keberadaan `nidn` di tabel induk `dosen`, serta duplikasi `kode_mk` sebelum query `INSERT` dieksekusi.
4. **Query `LEFT JOIN dosen` dengan pencarian `LIKE ?`**  
   Menggabungkan data mata kuliah dengan nama dosen pengampu dan menyaring hasil secara aman menggunakan parameter terikat (`bind_param('sss', ...)`), sehingga mata kuliah yang belum memiliki dosen tetap tampil.
5. **Fungsi helper `e(string $value)` menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`**  
   Melakukan sanitasi seluruh data dinamis dari database dan input form sebelum dirender ke HTML guna mencegah kerentanan Cross-Site Scripting (XSS).

---

## 4. Dokumentasi Screenshot Sebelum dan Sesudah Modifikasi

### Sebelum Modifikasi (`tampil.php`)
![Tampilan Awal Pertemuan 5](sebelum_modifikasi.png)

### Sesudah Modifikasi (`Tugas-5_MataKuliah.php`)
![Tampilan Sesudah Modifikasi Pertemuan 5](sesudah_modifikasi.png)

---

## 5. Analisis Error dan Langkah Perbaikan

### Pesan Error yang Muncul
```text
mysqli_sql_exception: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'ruf', 'maruf@kampus.ac.id', 'TI', 2026, 3.50)' at line 1
```

### Penyebab Error
Pada implementasi awal (`simpan.php`) yang menggabungkan variabel `$_POST` langsung ke dalam string SQL (`VALUES ('$nim', '$nama', ...)`), input teks yang mengandung tanda petik tunggal seperti `Ma'ruf` memotong string SQL secara tidak sengaja sehingga memicu *SQL syntax error* (dan membuka celah SQL Injection).

### Langkah Perbaikan
1. Menghentikan penggabungan string input secara langsung ke dalam perintah SQL.
2. Menggunakan **Prepared Statement** (`prepare` dan `bind_param`) pada seluruh operasi `INSERT` dan `SELECT` yang menerima masukan pengguna:
   ```php
   $stmtInsert = $conn->prepare(
       'INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, nidn) VALUES (?, ?, ?, ?)'
   );
   $stmtInsert->bind_param('ssis', $data['kode_mk'], $data['nama_mk'], $data['sks'], $data['nidn']);
   $stmtInsert->execute();
   ```
3. Menambahkan validasi input sebelum eksekusi query agar data yang tidak memenuhi aturan bisnis langsung ditolak dengan pesan peringatan yang jelas.
