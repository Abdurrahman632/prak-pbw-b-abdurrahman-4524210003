<?php
// awal/edit.php (Edit Form - Contoh Modul 6)
include "koneksi.php";
$nim = $_GET['nim'] ?? '';
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$data = mysqli_fetch_assoc($query);
if (!$data) {
    die("Data tidak ditemukan.");
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Mahasiswa - CRUD Awal</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="nim" value="<?= htmlspecialchars($data['nim']); ?>">
        Nama:<br>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>"><br><br>
        Email:<br>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email']); ?>"><br><br>
        Prodi:<br>
        <input type="text" name="prodi" value="<?= htmlspecialchars($data['prodi']); ?>"><br><br>
        Angkatan:<br>
        <input type="number" name="angkatan" value="<?= htmlspecialchars((string)$data['angkatan']); ?>"><br><br>
        IPK:<br>
        <input type="number" step="0.01" name="ipk" value="<?= htmlspecialchars((string)$data['ipk']); ?>"><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
