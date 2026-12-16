<?php
// koneksi.php (Contoh Modul 5 - Procedural MySQLi)
$host = "localhost";
$user = "root";
$password = "";
$database = "akademik";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (basename($_SERVER['SCRIPT_FILENAME']) === 'koneksi.php') {
    echo "Koneksi berhasil";
}
?>
