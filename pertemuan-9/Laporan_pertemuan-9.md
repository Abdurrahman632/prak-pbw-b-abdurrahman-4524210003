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

## Studi Kasus & Struktur File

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

## Dokumentasi Visualisasi Responsif

### Tampilan Desktop (`1280 x 800` — 4 Kolom)
![Tampilan Desktop Dashboard Akademik](screenshot_desktop.png)

### Tampilan Tablet (`768 x 900` — 2 Kolom)
![Tampilan Tablet Dashboard Akademik](screenshot_tablet.png)

### Tampilan Smartphone (`390 x 844` — 1 Kolom & Menu Vertikal)
![Tampilan Smartphone Dashboard Akademik](screenshot_smartphone.png)
