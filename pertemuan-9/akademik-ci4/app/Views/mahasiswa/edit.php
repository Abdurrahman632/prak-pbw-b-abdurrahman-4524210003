<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - CodeIgniter 4</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container-sm">
    <div class="header">
        <div>
            <h1>Edit Mahasiswa</h1>
            <p>Memperbarui data NIM <?= esc($mhs['nim']) ?></p>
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

        <form action="/mahasiswa/update/<?= (int) $mhs['id'] ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="nim">NIM</label>
                <input id="nim" type="text" name="nim" value="<?= esc(old('nim') ?? $mhs['nim']) ?>">
            </div>
            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="<?= esc(old('nama') ?? $mhs['nama']) ?>">
            </div>
            <div class="field">
                <label for="prodi">Program Studi</label>
                <input id="prodi" type="text" name="prodi" value="<?= esc(old('prodi') ?? $mhs['prodi']) ?>">
            </div>
            <div class="field">
                <label for="ipk">IPK (0.00 - 4.00)</label>
                <input id="ipk" type="text" name="ipk" value="<?= esc(old('ipk') ?? $mhs['ipk']) ?>">
            </div>
            <button class="btn btn-primary" type="submit" style="width:100%">Simpan Perubahan</button>
        </form>
    </div>
</div>
</body>
</html>
