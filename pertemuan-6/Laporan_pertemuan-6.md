# Praktikum Pemrograman Berbasis Web - Pertemuan 6
**Topik:** CRUD dengan PHP dan MySQL (`Create`, `Read`, `Update`, `Delete`, & Struktur Folder Aplikasi)

---

## Identitas Mahasiswa

| Keterangan | Data |
| :--- | :--- |
| **Nama** | Abdurrahman |
| **NPM** | 4524210003 |
| **Kelas / Program Studi** | PBW-B / Teknik Informatika |
| **Mata Kuliah** | Praktikum Pemrograman Berbasis Web |

---

## 1. Eksekusi Program CRUD Awal (Sesuai Modul 6)

Pada tahap awal dibuat aplikasi CRUD prosedural sesuai struktur folder Modul 6 di dalam folder `awal/` (`koneksi.php`, `index.php`, `create.php`, `store.php`, `edit.php`, `update.php`, dan `delete.php`). Halaman `index.php` menampilkan tabel polos berisi data `mahasiswa` dengan tautan `Tambah Mahasiswa`, `Edit`, serta `Hapus` berbasis parameter `GET`.

```text
pertemuan-6/
├── awal/                  # Versi CRUD awal sesuai contoh modul
│   ├── koneksi.php
│   ├── index.php
│   ├── create.php
│   ├── store.php
│   ├── edit.php
│   ├── update.php
│   └── delete.php
├── koneksi.php            # Versi modifikasi (MySQLi OOP)
├── helpers.php            # Escape, flash message, & validasi server-side
├── style.css              # Styling UI modern
├── index.php              # Read + pencarian & filter status
├── create.php             # Form tambah (+ no_hp & status)
├── store.php              # Proses simpan (Prepared Statement)
├── edit.php               # Form ubah (Prepared Statement)
├── update.php             # Proses ubah (Prepared Statement)
└── delete.php             # Proses hapus (POST-only + Prepared Statement)
```

---

## 2. Modifikasi Bermakna pada Program

### Modifikasi 1: Migrasi ke Prepared Statement, `POST`-Only Delete, & Validasi Server-Side
- Mengganti seluruh query CRUD di `store.php`, `edit.php`, `update.php`, `delete.php`, dan `index.php` dari interpolasi string langsung menjadi **MySQLi Object-Oriented Prepared Statement** (`$koneksi->prepare(...)` dan `bind_param(...)`).
- Mengubah `delete.php` agar hanya menerima permintaan **`POST`** melalui form inline dengan konfirmasi JavaScript (`onsubmit="return confirm(...)"`), sehingga penghapusan tidak dapat dipicu secara tidak sengaja melalui URL `GET`.
- Menambahkan fungsi `validasiMahasiswa()` di `helpers.php` untuk memeriksa format NIM, panjang nama, validitas email (`filter_var`), format `no_hp`, rentang angkatan (`2000–2030`), rentang IPK (`0.00–4.00`), nilai enum `status`, serta pengecekan duplikasi `nim`, `email`, dan `no_hp`, dilengkapi *session flash message* agar umpan balik tampil rapi setelah redirect.

### Modifikasi 2: Penambahan Field (`no_hp`, `status`), Pencarian/Filter, & Styling UI Modern
- Menambahkan kolom **`no_hp`** dan **`status`** (`Aktif`, `Cuti`, `Lulus`) pada form `create.php`, `edit.php`, proses simpan/ubah, serta tabel `index.php` lengkap dengan badge status berwarna.
- Menambahkan fitur **pencarian kata kunci (`?q=...`)** lintas kolom (`nim`, `nama`, `email`, `prodi`) dan **filter status akademik (`?status=...`)** menggunakan query dinamis berparameter, ditambah 3 kartu statistik ringkas (**Total Mahasiswa**, **Status Aktif**, **Rata-rata IPK**) dan tata letak CSS responsif di `style.css`.

---

## 3. Penjelasan 5 Bagian Kode Paling Penting

1. **`validasiMahasiswa(mysqli $koneksi, array $input, bool $isUpdate = false)` di `helpers.php`**  
   Memusatkan seluruh aturan validasi sisi server untuk operasi Create maupun Update, termasuk pengecekan keunikan `email` dan `no_hp` terhadap baris lain (`WHERE email = ? AND nim <> ?`) saat mode edit.
2. **Prepared Statement `INSERT` dan `UPDATE` di `store.php` & `update.php`**  
   Mengikat setiap nilai input dengan tipe data eksplisit (`'sssssids'` dan `'ssssidss'`) via `bind_param()`, sehingga mencegah SQL Injection sekaligus menjaga tipe numerik `angkatan` dan `ipk`.
3. **Pembatasan metode `POST` pada `store.php`, `update.php`, dan `delete.php`**  
   Mengecek `$_SERVER['REQUEST_METHOD'] !== 'POST'` di awal eksekusi dan langsung melakukan redirect, mencegah endpoint pemrosesan dijalankan saat diakses langsung lewat URL `GET`.
4. **Query pencarian & filter dinamis di `index.php`**  
   Menyusun klausa `WHERE` secara kondisional (`$whereClauses`) dan mengikat parameter secara dinamis (`$stmt->bind_param($types, ...$params)`) agar fitur pencarian dan filter status tetap aman dari SQL Injection.
5. **Pola PRG (*Post-Redirect-Get*) dengan `setFlash()` & `getFlash()`**  
   Setelah `store.php`, `update.php`, atau `delete.php` selesai memproses data, halaman langsung mengarahkan kembali ke `index.php` (`header('Location: index.php'); exit;`) dengan pesan status di `$_SESSION`, sehingga mencegah pengiriman ulang form saat pengguna me-refresh browser.

---

## 4. Dokumentasi Screenshot Sebelum dan Sesudah Modifikasi

### Sebelum Modifikasi (`awal/index.php`)
![Tampilan CRUD Awal Pertemuan 6](sebelum_modifikasi.png)

### Sesudah Modifikasi (`index.php`)
![Tampilan CRUD Sesudah Modifikasi Pertemuan 6](sesudah_modifikasi.png)

---

## 5. Analisis Error dan Langkah Perbaikan

### Pesan Error yang Muncul
```text
Warning: Undefined array key "nim" in C:\xampp\htdocs\prak-pbw-b-abdurrahman-4524210003\pertemuan-6\awal\update.php on line 5
Warning: Undefined array key "nama" in ...\awal\update.php on line 6
Warning: Undefined array key "email" in ...\awal\update.php on line 7
...
Data mahasiswa berhasil diubah
```

### Penyebab Error
File `awal/update.php` langsung membaca `$_POST['nim']`, `$_POST['nama']`, dan field lainnya tanpa memeriksa apakah request benar-benar menggunakan metode `POST`. Saat file diakses langsung melalui metode `GET` atau tanpa payload form, PHP 8 memunculkan peringatan *Undefined array key* dan tetap mengeksekusi query `UPDATE` dengan nilai string kosong.

### Langkah Perbaikan
1. Menambahkan guard di bagian paling atas `update.php`, `store.php`, dan `delete.php` untuk memastikan hanya metode `POST` yang diproses:
   ```php
   if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
       header('Location: index.php');
       exit;
   }
   ```
2. Menggunakan null coalescing operator (`$_POST['nim'] ?? ''`) dan validasi server-side (`validasiMahasiswa()`) sebelum mengeksekusi query ke database.
