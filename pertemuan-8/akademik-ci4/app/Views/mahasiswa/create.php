<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - CodeIgniter 4</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container-sm">
    <div class="header">
        <div>
            <h1>Tambah Mahasiswa</h1>
            <p>Input data baru dengan validasi CodeIgniter 4</p>
        </div>
        <a class="btn btn-secondary" href="/mahasiswa">Kembali</a>
    </div>

    <div class="card">
        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if (! empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/mahasiswa/simpan" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="nim">NIM</label>
                <input id="nim" type="text" name="nim" value="<?= esc(old('nim') ?? '') ?>" placeholder="Contoh: 4524210099">
            </div>
            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="<?= esc(old('nama') ?? '') ?>" placeholder="Contoh: Siti Aminah">
            </div>
            <div class="field">
                <label for="prodi">Program Studi</label>
                <input id="prodi" type="text" name="prodi" value="<?= esc(old('prodi') ?? '') ?>" placeholder="Contoh: Teknik Informatika">
            </div>
            <div class="field">
                <label for="ipk">IPK (0.00 - 4.00)</label>
                <input id="ipk" type="text" name="ipk" value="<?= esc(old('ipk') ?? '') ?>" placeholder="Contoh: 3.75">
            </div>
            <button class="btn btn-primary" type="submit" style="width:100%">Simpan</button>
        </form>
    </div>
</div>
</body>
</html>
