<?php
// update.php (Proses Ubah Data Mahasiswa - Prepared Statement & Validasi)
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nim = trim((string) ($_POST['nim'] ?? ''));
$hasil = validasiMahasiswa($koneksi, $_POST, true);

if ($hasil['errors'] !== []) {
    setFlash('error', $hasil['errors'], $_POST);
    header('Location: edit.php?nim=' . urlencode($nim));
    exit;
}

$d = $hasil['data'];
$stmt = $koneksi->prepare(
    'UPDATE mahasiswa
     SET nama = ?, email = ?, no_hp = ?, prodi = ?, angkatan = ?, ipk = ?, status = ?
     WHERE nim = ?'
);
$stmt->bind_param(
    'ssssidss',
    $d['nama'],
    $d['email'],
    $d['no_hp'],
    $d['prodi'],
    $d['angkatan'],
    $d['ipk'],
    $d['status'],
    $d['nim']
);
$stmt->execute();
$stmt->close();

setFlash('success', ["Data mahasiswa {$d['nim']} ({$d['nama']}) berhasil diperbarui."]);
header('Location: index.php');
exit;
?>
