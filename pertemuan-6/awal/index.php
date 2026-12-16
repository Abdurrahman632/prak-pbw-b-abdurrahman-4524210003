<?php
// awal/index.php (Read - Contoh Modul 6)
include "koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Mahasiswa - CRUD Awal</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <a href="create.php">Tambah Mahasiswa</a>
    <br><br>
    <table border="1" cellpadding="8">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Prodi</th>
            <th>Angkatan</th>
            <th>IPK</th>
            <th>Aksi</th>
        </tr>
        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= htmlspecialchars($data['nim']); ?></td>
            <td><?= htmlspecialchars($data['nama']); ?></td>
            <td><?= htmlspecialchars($data['email']); ?></td>
            <td><?= htmlspecialchars($data['prodi']); ?></td>
            <td><?= htmlspecialchars((string)$data['angkatan']); ?></td>
            <td><?= htmlspecialchars((string)$data['ipk']); ?></td>
            <td>
                <a href="edit.php?nim=<?= urlencode($data['nim']); ?>">Edit</a>
                |
                <a href="delete.php?nim=<?= urlencode($data['nim']); ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
