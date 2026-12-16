<?php
// delete.php (Proses Hapus Data Mahasiswa - Wajib POST & Prepared Statement)
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('error', ['Penghapusan data hanya diizinkan melalui metode POST.']);
    header('Location: index.php');
    exit;
}

$nim = trim((string) ($_POST['nim'] ?? ''));
if ($nim === '') {
    setFlash('error', ['NIM wajib diisi untuk proses penghapusan.']);
    header('Location: index.php');
    exit;
}

try {
    $stmt = $koneksi->prepare('DELETE FROM mahasiswa WHERE nim = ?');
    $stmt->bind_param('s', $nim);
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();

    if ($affected > 0) {
        setFlash('success', ["Data mahasiswa dengan NIM {$nim} berhasil dihapus."]);
    } else {
        setFlash('error', ["Data mahasiswa dengan NIM {$nim} tidak ditemukan."]);
    }
} catch (mysqli_sql_exception $e) {
    setFlash('error', ['Gagal menghapus data: ' . $e->getMessage()]);
}

header('Location: index.php');
exit;
?>
