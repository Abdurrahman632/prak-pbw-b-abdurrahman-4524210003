<?php
// tampil.php (Contoh Modul 5 - Menampilkan Data & Form Input Awal)
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Mahasiswa - Pertemuan 5 (Awal)</title>
</head>
<body>
    <h3>Daftar Mahasiswa</h3>
    <?php
    while ($data = mysqli_fetch_assoc($query)) {
        echo htmlspecialchars($data['nim']) . " - " . htmlspecialchars($data['nama']) . "<br>";
    }
    ?>

    <hr>
    <h3>Form Input Data Mahasiswa</h3>
    <form action="simpan.php" method="post">
        NIM:<br>
        <input type="text" name="nim" required><br><br>

        Nama:<br>
        <input type="text" name="nama" required><br><br>

        Email:<br>
        <input type="email" name="email" required><br><br>

        Prodi:<br>
        <input type="text" name="prodi" required><br><br>

        Angkatan:<br>
        <input type="number" name="angkatan" required><br><br>

        IPK:<br>
        <input type="number" step="0.01" name="ipk" required><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
