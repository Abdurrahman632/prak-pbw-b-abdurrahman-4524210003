<?php
// awal/update.php (Update - Contoh Modul 6)
include "koneksi.php";

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$prodi = $_POST['prodi'];
$angkatan = $_POST['angkatan'];
$ipk = $_POST['ipk'];

$query = mysqli_query(
    $koneksi,
    "UPDATE mahasiswa
     SET nama='$nama', email='$email', prodi='$prodi', angkatan='$angkatan', ipk='$ipk'
     WHERE nim='$nim'"
);

if ($query) {
    echo "Data mahasiswa berhasil diubah <a href='index.php'>Kembali</a>";
} else {
    echo "Data gagal diubah: " . mysqli_error($koneksi);
}
?>
