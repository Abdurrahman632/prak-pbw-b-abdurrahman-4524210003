<?php
// awal/koneksi.php (Contoh Modul 6 - Procedural)
$host = "localhost";
$user = "root";
$password = "";
$database = "akademik";

$koneksi = mysqli_connect($host, $user, $password, $database);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
