<?php
// views/produk/index.php
$e = static fn(?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penjualan MVC - Daftar Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Aplikasi Penjualan (Arsitektur MVC)</h1>
            <p>Pemisahan Model, View, dan Controller dengan PHP &amp; MySQLi — Abdurrahman (4524210003)</p>
        </div>
        <a class="btn btn-primary" href="index.php?action=create">+ Tambah Produk</a>
    </div>

    <section class="stats">
        <div class="stat-card">
            <div class="label">Total Jenis Produk</div>
            <div class="value"><?= (int) $summary['total_produk'] ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Total Unit Stok</div>
            <div class="value"><?= (int) $summary['total_stok'] ?> Unit</div>
        </div>
        <div class="stat-card">
            <div class="label">Total Nilai Inventaris</div>
            <div class="value">Rp <?= number_format((float) $summary['nilai_inventaris'], 0, ',', '.') ?></div>
        </div>
    </section>

    <div class="card">
        <?php if ($flash !== null): ?>
            <div class="alert <?= $e($flash['type']) ?>">
                <?php if (count($flash['messages']) === 1): ?>
                    <?= $e($flash['messages'][0]) ?>
                <?php else: ?>
                    <ul>
                        <?php foreach ($flash['messages'] as $msg): ?>
                            <li><?= $e($msg) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form class="toolbar" method="get" action="index.php">
            <input type="text" name="q" placeholder="Cari kode, nama produk, atau kategori..." value="<?= $e($keyword) ?>">
            <button class="btn btn-primary" type="submit">Cari</button>
            <?php if ($keyword !== ''): ?>
                <a class="btn btn-secondary" href="index.php">Reset</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($daftarProduk === []): ?>
                    <tr>
                        <td colspan="6" class="muted">Belum ada data produk yang cocok.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarProduk as $p): ?>
                        <tr>
                            <td><strong><?= $e($p['kode_produk']) ?></strong></td>
                            <td><?= $e($p['nama_produk']) ?></td>
                            <td><span class="badge"><?= $e($p['kategori']) ?></span></td>
                            <td>Rp <?= number_format((float) $p['harga'], 0, ',', '.') ?></td>
                            <td><?= (int) $p['stok'] ?></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-sm btn-warning" href="index.php?action=edit&id=<?= (int) $p['id'] ?>">Edit</a>
                                    <form method="post" action="index.php?action=delete" style="display:inline"
                                          onsubmit="return confirm('Hapus produk <?= $e($p['nama_produk']) ?>?')">
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
