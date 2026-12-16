<?php
// views/produk/create.php
$e = static fn(?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk - Penjualan MVC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-sm">
    <div class="header">
        <div>
            <h1>Tambah Produk</h1>
            <p>Masukkan detail produk baru ke katalog penjualan</p>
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

        <form method="post" action="index.php?action=store">
            <div class="field">
                <label for="kode_produk">Kode Produk</label>
                <input id="kode_produk" type="text" name="kode_produk" placeholder="PRD005"
                       value="<?= $e($old['kode_produk'] ?? '') ?>" required maxlength="20">
            </div>
            <div class="field">
                <label for="nama_produk">Nama Produk</label>
                <input id="nama_produk" type="text" name="nama_produk" placeholder="SSD NVMe 512GB"
                       value="<?= $e($old['nama_produk'] ?? '') ?>" required maxlength="120">
            </div>
            <div class="field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <?php foreach (['Elektronik', 'Aksesoris', 'Jaringan', 'Penyimpanan'] as $kat): ?>
                        <option value="<?= $e($kat) ?>" <?= ($old['kategori'] ?? '') === $kat ? 'selected' : '' ?>><?= $e($kat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input id="harga" type="number" name="harga" min="0" step="100"
                       value="<?= $e($old['harga'] ?? '0') ?>" required>
            </div>
            <div class="field">
                <label for="stok">Stok</label>
                <input id="stok" type="number" name="stok" min="0"
                       value="<?= $e($old['stok'] ?? '1') ?>" required>
            </div>
            <button class="btn btn-primary" type="submit" style="width:100%">Simpan Produk</button>
        </form>
    </div>
</div>
</body>
</html>
