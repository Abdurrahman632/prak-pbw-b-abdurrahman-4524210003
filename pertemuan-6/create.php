<?php
// create.php (Form Tambah Mahasiswa)
require_once __DIR__ . '/helpers.php';

$flash = getFlash();
$old = getOldInput();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mahasiswa - CRUD Pertemuan 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-sm">
    <div class="header">
        <div>
            <h1>Tambah Mahasiswa</h1>
            <p>Isi data mahasiswa baru dengan lengkap</p>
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

        <form action="store.php" method="post">
            <div class="field">
                <label for="nim">NIM</label>
                <input id="nim" type="text" name="nim" value="<?= e($old['nim'] ?? '') ?>" required maxlength="15">
            </div>
            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="<?= e($old['nama'] ?? '') ?>" required maxlength="100">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required maxlength="120">
            </div>
            <div class="field">
                <label for="no_hp">No. HP (Opsional)</label>
                <input id="no_hp" type="text" name="no_hp" value="<?= e($old['no_hp'] ?? '') ?>" maxlength="15" placeholder="08xxxxxxxxxx">
            </div>
            <div class="field">
                <label for="prodi">Program Studi</label>
                <input id="prodi" type="text" name="prodi" value="<?= e($old['prodi'] ?? '') ?>" required maxlength="80">
            </div>
            <div class="field">
                <label for="angkatan">Angkatan</label>
                <input id="angkatan" type="number" name="angkatan" min="2000" max="2030" value="<?= e($old['angkatan'] ?? '2026') ?>" required>
            </div>
            <div class="field">
                <label for="ipk">IPK (0.00 - 4.00)</label>
                <input id="ipk" type="number" step="0.01" min="0" max="4" name="ipk" value="<?= e($old['ipk'] ?? '0.00') ?>" required>
            </div>
            <div class="field">
                <label for="status">Status Akademik</label>
                <select id="status" name="status">
                    <?php foreach (['Aktif', 'Cuti', 'Lulus'] as $opt): ?>
                        <option value="<?= e($opt) ?>" <?= ($old['status'] ?? 'Aktif') === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary" type="submit" style="width:100%">Simpan Mahasiswa</button>
        </form>
    </div>
</div>
</body>
</html>
