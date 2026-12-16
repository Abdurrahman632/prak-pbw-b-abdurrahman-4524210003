<?php
// awal/store.php (Store - Contoh Modul 6)
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $prodi = $_POST['prodi'];
    $angkatan = $_POST['angkatan'];
    $ipk = $_POST['ipk'];

    $query = mysqli_query(
        $koneksi,
        "INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk)
         VALUES ('$nim', '$nama', '$email', '$prodi', '$angkatan', '$ipk')"
    );

    if ($query) {
        echo "Data mahasiswa berhasil disimpan <a href='index.php'>Kembali</a>";
    } else {
        echo "Data gagal disimpan: " . mysqli_error($koneksi);
    }
}
?>
