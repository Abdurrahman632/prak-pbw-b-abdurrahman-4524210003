<?php
// views/produk/edit.php
$e = static fn(?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk - Penjualan MVC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-sm">
    <div class="header">
        <div>
            <h1>Edit Produk</h1>
            <p>Memperbarui data produk <?= $e($form['kode_produk']) ?></p>
        </div>
        <a class="btn btn-secondary" href="index.php">Kembali</a>
    </div>

    <div class="card">
        <?php if ($flash !== null): ?>
            <div class="alert <?= $e($flash['type']) ?>">
                <ul>
                    <?php foreach ($flash['messages'] as $msg): ?>
                        <li><?= $e($msg) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php?action=update">
            <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
            <div class="field">
                <label for="kode_produk">Kode Produk</label>
                <input id="kode_produk" type="text" name="kode_produk"
                       value="<?= $e($form['kode_produk']) ?>" required maxlength="20">
            </div>
            <div class="field">
                <label for="nama_produk">Nama Produk</label>
                <input id="nama_produk" type="text" name="nama_produk"
                       value="<?= $e($form['nama_produk']) ?>" required maxlength="120">
            </div>
            <div class="field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <?php foreach (['Elektronik', 'Aksesoris', 'Jaringan', 'Penyimpanan'] as $kat): ?>
                        <option value="<?= $e($kat) ?>" <?= $form['kategori'] === $kat ? 'selected' : '' ?>><?= $e($kat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input id="harga" type="number" name="harga" min="0" step="100"
                       value="<?= (int) round((float) $form['harga']) ?>" required>
            </div>
            <div class="field">
                <label for="stok">Stok</label>
                <input id="stok" type="number" name="stok" min="0"
                       value="<?= (int) $form['stok'] ?>" required>
            </div>
            <button class="btn btn-primary" type="submit" style="width:100%">Simpan Perubahan</button>
        </form>
    </div>
</div>
</body>
</html>
