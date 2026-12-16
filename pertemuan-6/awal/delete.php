<?php
// awal/delete.php (Delete - Contoh Modul 6)
include "koneksi.php";

$nim = $_GET['nim'] ?? '';
$query = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");

if ($query) {
    echo "Data mahasiswa berhasil dihapus <a href='index.php'>Kembali</a>";
} else {
    echo "Data gagal dihapus: " . mysqli_error($koneksi);
}
?>
