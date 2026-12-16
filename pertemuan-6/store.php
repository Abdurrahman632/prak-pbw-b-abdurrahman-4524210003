<?php
// store.php (Proses Simpan Mahasiswa - Prepared Statement & Validasi)
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php');
    exit;
}

$hasil = validasiMahasiswa($koneksi, $_POST, false);
if ($hasil['errors'] !== []) {
    setFlash('error', $hasil['errors'], $_POST);
    header('Location: create.php');
    exit;
}

$d = $hasil['data'];
$stmt = $koneksi->prepare(
    'INSERT INTO mahasiswa (nim, nama, email, no_hp, prodi, angkatan, ipk, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param(
    'sssssids',
    $d['nim'],
    $d['nama'],
    $d['email'],
    $d['no_hp'],
    $d['prodi'],
    $d['angkatan'],
    $d['ipk'],
    $d['status']
);
$stmt->execute();
$stmt->close();

setFlash('success', ["Mahasiswa {$d['nim']} ({$d['nama']}) berhasil ditambahkan."]);
header('Location: index.php');
exit;
?>
