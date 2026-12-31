# Praktikum Pemrograman Berbasis Web - Pertemuan 9
**Topik:** Desain Web Responsif (*Viewport*, *Media Query*, *Flexbox*, *CSS Grid*, & *Mobile-First Design*)

---

## Anggota Kelompok

| No | Nama | NPM |
| :---: | :--- | :--- |
| 1 | Abdurrahman | 4524210003 |
| 2 | Aryan Faathir Asq Gunawan | 4524210016 |
| 3 | Muhammad Farel Alberto | 4524210061 |
| 4 | Nadia Chelsea Alifia Ashab | 4524210072 |

---

## 1. Studi Kasus & Struktur File

Mengembangkan studi kasus **Dashboard Sistem Akademik** pada proyek CodeIgniter 4 (`akademik-ci4/`) dengan pendekatan **Mobile-First Design** agar antarmuka menyesuaikan ukuran layar **Smartphone**, **Tablet**, dan **Desktop** tanpa halaman terpisah:

```text
pertemuan-9/
├── Laporan_pertemuan-9.md
├── screenshot_desktop.png
├── screenshot_tablet.png
├── screenshot_smartphone.png
└── akademik-ci4/
    ├── app/
    │   ├── Config/Routes.php          # Route / dan /dashboard -> Dashboard::index
    │   ├── Controllers/Dashboard.php  # Mengirim data statistik & daftar mahasiswa
    │   └── Views/dashboard.php        # Viewport meta, Flexbox nav, CSS Grid, & .table-responsive
    └── public/css/style.css           # CSS Mobile-First (1 kolom -> 2 kolom -> 4 kolom)
```

---

## 2. Konsep Responsif yang Diterapkan

1. **Meta Viewport (`views/dashboard.php`):**  
   `<meta name="viewport" content="width=device-width, initial-scale=1.0">` memastikan lebar halaman mengikuti lebar layar perangkat.
2. **Mobile-First Design & CSS Grid (`.dashboard` di `public/css/style.css`):**  
   - **Smartphone (default `< 600px`):** `grid-template-columns: 1fr` (4 kartu statistik tersusun 1 kolom vertikal).
   - **Tablet (`@media (min-width: 600px)`):** `grid-template-columns: repeat(2, 1fr)` (2 kolom sejajar).
   - **Desktop (`@media (min-width: 1000px)`):** `grid-template-columns: repeat(4, 1fr)` (4 kolom sejajar).
3. **Flexbox untuk Navigasi & Header (`.header`, `.menu`):**  
   Pada smartphone tombol menu tersusun vertikal (`flex-direction: column`), lalu berubah menjadi horizontal (`flex-direction: row`) mulai lebar `600px`.
4. **Tabel Responsif (`.table-responsive`):**  
   Membungkus tabel mahasiswa dengan `overflow-x: auto` agar tabel tetap rapi dan dapat digeser horizontal pada layar sempit tanpa merusak layout halaman.

---

## 3. Cara Menjalankan

1. Pastikan layanan **MySQL/MariaDB** di XAMPP berjalan (menggunakan database `akademik_ci4`).
2. Masuk ke `pertemuan-9/akademik-ci4/` dan jalankan:
   ```powershell
   php spark serve
   ```
3. Buka `http://localhost:8080/dashboard` dan uji pada ukuran layar Desktop (`1280px`), Tablet (`768px`), dan Smartphone (`390px`).

---

## 4. Dokumentasi Visualisasi Responsif

### Tampilan Desktop (`1280 x 800` — 4 Kolom)
![Tampilan Desktop Dashboard Akademik](screenshot_desktop.png)

### Tampilan Tablet (`768 x 900` — 2 Kolom)
![Tampilan Tablet Dashboard Akademik](screenshot_tablet.png)

### Tampilan Smartphone (`390 x 844` — 1 Kolom & Menu Vertikal)
![Tampilan Smartphone Dashboard Akademik](screenshot_smartphone.png)
