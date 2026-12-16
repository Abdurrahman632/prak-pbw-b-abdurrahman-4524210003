<?php
// edit.php (Form Edit Mahasiswa - Prepared Statement)
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/helpers.php';

$nim = trim((string) ($_GET['nim'] ?? ''));
if ($nim === '') {
    setFlash('error', ['Parameter NIM tidak valid.']);
    header('Location: index.php');
    exit;
}

$stmt = $koneksi->prepare(
    'SELECT nim, nama, email, no_hp, prodi, angkatan, ipk, status FROM mahasiswa WHERE nim = ? LIMIT 1'
);
$stmt->bind_param('s', $nim);
$stmt->execute();
$m = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$m) {
    setFlash('error', ["Data mahasiswa dengan NIM {$nim} tidak ditemukan."]);
    header('Location: index.php');
    exit;
}

$flash = getFlash();
$old = getOldInput();
$form = $old !== [] ? array_merge($m, $old) : $m;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mahasiswa - CRUD Pertemuan 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-sm">
    <div class="header">
        <div>
            <h1>Edit Mahasiswa</h1>
            <p>Memperbarui data NIM <?= e($m['nim']) ?></p>
        </div>
        <a class="btn btn-secondary" href="index.php">Kembali</a>
    </div>

    <div class="card">
        <?php if ($flash !== null): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <ul>
                    <?php foreach ($flash['messages'] as $msg): ?>
                        <li><?= e($msg) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="update.php" method="post">
            <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="<?= e($form['nama']) ?>" required maxlength="100">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?= e($form['email']) ?>" required maxlength="120">
            </div>
            <div class="field">
                <label for="no_hp">No. HP (Opsional)</label>
                <input id="no_hp" type="text" name="no_hp" value="<?= e($form['no_hp'] ?? '') ?>" maxlength="15">
            </div>
            <div class="field">
                <label for="prodi">Program Studi</label>
                <input id="prodi" type="text" name="prodi" value="<?= e($form['prodi']) ?>" required maxlength="80">
            </div>
            <div class="field">
                <label for="angkatan">Angkatan</label>
                <input id="angkatan" type="number" name="angkatan" min="2000" max="2030" value="<?= (int) $form['angkatan'] ?>" required>
            </div>
            <div class="field">
                <label for="ipk">IPK (0.00 - 4.00)</label>
                <input id="ipk" type="number" step="0.01" min="0" max="4" name="ipk" value="<?= e((string) $form['ipk']) ?>" required>
            </div>
            <div class="field">
                <label for="status">Status Akademik</label>
                <select id="status" name="status">
                    <?php foreach (['Aktif', 'Cuti', 'Lulus'] as $opt): ?>
                        <option value="<?= e($opt) ?>" <?= $form['status'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary" type="submit" style="width:100%">Simpan Perubahan</button>
        </form>
    </div>
</div>
</body>
</html>
