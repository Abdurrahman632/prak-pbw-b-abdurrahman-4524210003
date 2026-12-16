<?php // awal/create.php (Create Form - Contoh Modul 6) ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Mahasiswa - CRUD Awal</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form action="store.php" method="post">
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
