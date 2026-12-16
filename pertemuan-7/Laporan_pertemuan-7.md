# Praktikum Pemrograman Berbasis Web - Pertemuan 7
**Topik:** Konsep MVC (*Model-View-Controller*) — Studi Kasus `penjualan-mvc`

---

## Identitas Mahasiswa

| Keterangan | Data |
| :--- | :--- |
| **Nama** | Abdurrahman |
| **NPM** | 4524210003 |
| **Kelas / Program Studi** | PBW-B / Teknik Informatika |
| **Mata Kuliah** | Praktikum Pemrograman Berbasis Web |

---

## 1. Struktur Folder Aplikasi `penjualan-mvc`

Sesuai tugas praktikum Pertemuan 7, aplikasi dibangun dengan memisahkan tanggung jawab menjadi **Model**, **View**, dan **Controller**:

```text
penjualan-mvc/
├── index.php                     # Front controller / router (?action=...)
├── koneksi.php                   # Konfigurasi koneksi MySQLi OOP (database penjualan_mvc)
├── style.css                     # Styling antarmuka
├── controllers/
│   └── ProdukController.php      # Mengatur alur request, validasi, & memanggil Model/View
├── models/
│   └── ProdukModel.php           # Mengelola query CRUD tabel produk (Prepared Statement)
└── views/
    └── produk/
        ├── index.php             # Tampilan daftar produk, statistik, & pencarian
        ├── create.php            # Tampilan form tambah produk
        └── edit.php              # Tampilan form ubah produk
```

---

## 2. Database `penjualan_mvc`

Database dibuat melalui skrip [`database.sql`](database.sql) dengan tabel `produk` yang menampung data katalog penjualan beserta constraint `UNIQUE` pada `kode_produk` dan `CHECK (harga >= 0)`:

```sql
CREATE DATABASE IF NOT EXISTS penjualan_mvc
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE penjualan_mvc;

CREATE TABLE IF NOT EXISTS produk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) NOT NULL UNIQUE,
    nama_produk VARCHAR(120) NOT NULL,
    kategori VARCHAR(60) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_harga_nonnegatif CHECK (harga >= 0)
) ENGINE=InnoDB;
```

---

## 3. Alur Kerja MVC yang Diimplementasikan

1. **Front Controller (`index.php`):** Menerima parameter URL `?action=` (`index`, `create`, `store`, `edit`, `update`, `delete`), membuat instance `ProdukController($koneksi)`, lalu meneruskan eksekusi ke method yang sesuai.
2. **Controller (`controllers/ProdukController.php`):** Memvalidasi input form di sisi server (`validate()`), mengatur *session flash message*, memanggil method pada `ProdukModel`, dan memuat file View terkait tanpa menuliskan query SQL secara langsung.
3. **Model (`models/ProdukModel.php`):** Menjalankan seluruh operasi database (`getAll`, `getById`, `existsKode`, `create`, `update`, `delete`, `getSummary`) menggunakan **Prepared Statement** MySQLi agar aman dari SQL Injection.
4. **View (`views/produk/{index,create,edit}.php`):** Hanya bertugas menyajikan HTML dari data yang diberikan Controller dengan sanitasi `htmlspecialchars()`.

---

## 4. Dokumentasi Screenshot Hasil Tugas

### Halaman Daftar Produk (`views/produk/index.php`)
![Daftar Produk Penjualan MVC](screenshot_index.png)

### Halaman Tambah Produk (`views/produk/create.php`)
![Form Tambah Produk Penjualan MVC](screenshot_create.png)

### Halaman Edit Produk (`views/produk/edit.php`)
![Form Edit Produk Penjualan MVC](screenshot_edit.png)
