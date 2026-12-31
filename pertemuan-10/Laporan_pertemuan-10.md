# Praktikum Pemrograman Berbasis Web - Pertemuan 10
**Topik:** Framework CSS untuk Responsif — Bootstrap 5.3.8 pada CodeIgniter 4

---

## Identitas Mahasiswa

| Keterangan | Data |
| :--- | :--- |
| **Nama** | Abdurrahman |
| **NPM** | 4524210003 |
| **Kelas / Program Studi** | PBW-B / Teknik Informatika |
| **Mata Kuliah** | Praktikum Pemrograman Berbasis Web |

---

## Implementasi Contoh Modul Pertemuan 10

Seluruh komponen Bootstrap 5.3.8 dari Modul Pertemuan 10 diintegrasikan ke dalam view CodeIgniter 4 (`akademik-ci4/`):
- **Bootstrap CDN (`5.3.8`)** pada layout bersama (`app/Views/layout/header.php` dan `footer.php`).
- **Navbar Responsif** (`navbar navbar-expand-lg bg-primary navbar-dark`) dengan tombol *hamburger* (`navbar-toggler`) untuk layar kecil.
- **Grid System & Card** (`row g-3`, `col-12 col-md-6 col-lg-3`, `card shadow-sm`) pada halaman `/dashboard`.
- **Form Bootstrap** (`form-label`, `form-control`, `btn btn-primary`, `btn btn-secondary`) pada halaman `/mahasiswa/tambah` dan `/mahasiswa/edit/(:num)`.
- **Table Responsif** (`.table-responsive`, `table table-bordered table-striped table-hover`, `thead.table-dark`) pada halaman `/mahasiswa` dan `/dashboard`.

---

## Modifikasi Bermakna pada Program

### Modifikasi 1: Penambahan Field `email` & `angkatan`, Validasi CI4, & Pencarian Multi-Kolom
- Memperbarui tabel `mahasiswa` di `akademik_ci4` melalui [`database_update.sql`](database_update.sql) dengan menambahkan kolom `email` dan `angkatan`, serta memperbarui `$allowedFields` pada `MahasiswaModel.php`.
- Menambahkan aturan validasi `valid_email` untuk `email` dan rentang tahun `2000–2030` untuk `angkatan` pada `Mahasiswa.php`, lengkap dengan penanda input error Bootstrap (`is-invalid`) di view form.
- Menambahkan fitur pencarian kata kunci (`?q=...`) di halaman `/mahasiswa` lintas kolom (`nim`, `nama`, `email`, `prodi`) serta perhitungan rata-rata IPK dinamis pada `Dashboard.php`.

### Modifikasi 2: Layout Modular, Badge Predikat IPK, & Alert Dismissible
- Memecah header/navbar dan footer menjadi partial view `app/Views/layout/header.php` dan `footer.php` dengan penanda menu aktif (`$activeMenu`).
- Menambahkan kolom **Predikat** otomatis berbasis IPK menggunakan Bootstrap Badge (`Cum Laude` hijau, `Sangat Memuaskan` biru, `Memuaskan` abu-abu) serta notifikasi flash *dismissible* (`alert-success alert-dismissible fade show`) dan penghapusan aman berbasis `POST`.

---

## Penjelasan Singkat Kode yang Dibuat

1. **Shared Layout (`app/Views/layout/header.php` & `footer.php`):**  
   Memusatkan pemanggilan Bootstrap 5.3.8 CSS/JS CDN dan komponen `Navbar` agar seluruh halaman memiliki navigasi yang konsisten tanpa duplikasi kode HTML.
2. **Grid Responsif & Card (`app/Views/dashboard.php`):**  
   Kombinasi `col-12 col-md-6 col-lg-3` membuat 4 kartu ringkasan tampil 1 kolom di smartphone, 2 kolom di tablet, dan 4 kolom sejajar di desktop.
3. **Table Responsif & Badge Predikat (`app/Views/mahasiswa/index.php`):**  
   Wrapper `.table-responsive` menjaga tabel tetap dapat digeser horizontal di layar sempit, sementara logika IPK menampilkan badge warna Bootstrap sesuai predikat mahasiswa.
4. **Form & Feedback Validasi (`app/Views/mahasiswa/create.php` & `edit.php`):**  
   Menggunakan `.form-control` dengan kelas kondisional `is-invalid` saat field gagal validasi di server, serta `old()` agar input pengguna tidak hilang saat terjadi kesalahan.
5. **Controller & Model (`app/Controllers/Mahasiswa.php`, `Dashboard.php`, `app/Models/MahasiswaModel.php`):**  
   Controller memvalidasi input menggunakan *validation rules* CI4 dan memanggil `MahasiswaModel` untuk operasi CRUD ke database `akademik_ci4`.

---

## Dokumentasi Screenshot Sebelum dan Sesudah Modifikasi

### Sebelum Modifikasi (`/contoh-awal`)
![Tampilan Awal Contoh Modul 10](sebelum_modifikasi.png)

### Sesudah Modifikasi
* **Dashboard Responsif (`/dashboard`):**  
  ![Dashboard Bootstrap 5 Sesudah Modifikasi](sesudah_modifikasi_dashboard.png)

* **Halaman Data Mahasiswa (`/mahasiswa`):**  
  ![Data Mahasiswa Bootstrap 5 Sesudah Modifikasi](sesudah_modifikasi_mahasiswa.png)

* **Form Tambah Mahasiswa (`/mahasiswa/tambah`):**  
  ![Form Tambah Mahasiswa Bootstrap 5 Sesudah Modifikasi](sesudah_modifikasi_form.png)
