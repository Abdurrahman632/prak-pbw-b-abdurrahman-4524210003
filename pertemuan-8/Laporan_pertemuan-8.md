# Praktikum Pemrograman Berbasis Web - Pertemuan 8
**Topik:** Pengenalan Framework Web — CodeIgniter 4 (CRUD & Validasi Input)

---

## Anggota Kelompok

| No | Nama | NPM |
| :---: | :--- | :--- |
| 1 | Abdurrahman | 4524210003 |
| 2 | Aryan Faathir Asq Gunawan | 4524210016 |
| 3 | Muhammad Farel Alberto | 4524210061 |
| 4 | Nadia Chelsea Alifia Ashab | 4524210072 |

---

## Deskripsi Proyek & Struktur Folder

Aplikasi **`akademik-ci4`** adalah modul CRUD data mahasiswa berbasis **CodeIgniter 4 (v4.6.5)** yang dibangun sesuai arahan Modul Pertemuan 8. Aplikasi ini mengimplementasikan:
- **Read (`/mahasiswa`)**: Daftar mahasiswa, pencarian berdasarkan NIM/nama/prodi, serta ringkasan statistik jumlah mahasiswa dan rata-rata IPK.
- **Create (`/mahasiswa/tambah` & `/mahasiswa/simpan`)**: Form tambah mahasiswa dengan proteksi CSRF dan validasi input CodeIgniter 4.
- **Update (`/mahasiswa/edit/(:num)` & `/mahasiswa/update/(:num)`)**: Form ubah data mahasiswa dengan validasi keunikan NIM yang mengecualikan baris yang sedang diubah (`is_unique[mahasiswa.nim,id,{id}]`).
- **Delete (`/mahasiswa/hapus/(:num)`)**: Penghapusan data menggunakan metode `POST` disertai konfirmasi dialog dan pesan *flash* pada session.

```text
pertemuan-8/
├── Laporan_pertemuan-8.md
├── database.sql
├── screenshot_index.png
├── screenshot_validasi.png
└── akademik-ci4/
    ├── .env
    ├── composer.json
    ├── app/
    │   ├── Config/Routes.php
    │   ├── Controllers/Mahasiswa.php
    │   ├── Models/MahasiswaModel.php
    │   └── Views/mahasiswa/
    │       ├── index.php
    │       ├── create.php
    │       └── edit.php
    └── public/css/style.css
```

---

##  Dokumentasi Screenshot Hasil

### Daftar Data Mahasiswa (`/mahasiswa`)
![Daftar Data Mahasiswa CodeIgniter 4](screenshot_index.png)

### Validasi Input & Pesan Kesalahan (`/mahasiswa/tambah`)
![Validasi Input CodeIgniter 4](screenshot_validasi.png)
