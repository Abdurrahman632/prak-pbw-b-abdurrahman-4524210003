<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - CodeIgniter 4</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Data Mahasiswa (CodeIgniter 4)</h1>
            <p>Modul CRUD &amp; Validasi Input — Praktikum PBW Pertemuan 8</p>
        </div>
        <div class="menu">
            <a href="/dashboard">Dashboard</a>
            <a class="active" href="/mahasiswa">Data Mahasiswa</a>
            <a href="/mahasiswa/tambah">+ Tambah</a>
        </div>
    </div>

    <section class="stats">
        <div class="stat-card">
            <div class="label">Total Mahasiswa</div>
            <div class="value"><?= (int) $total ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Rata-rata IPK</div>
            <div class="value"><?= number_format((float) $rataIpk, 2) ?></div>
        </div>
    </section>

    <div class="card">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form class="toolbar" method="get" action="/mahasiswa">
            <input type="text" name="q" placeholder="Cari NIM, nama, atau prodi..." value="<?= esc($keyword) ?>">
            <button class="btn btn-primary" type="submit">Cari</button>
            <?php if ($keyword !== ''): ?>
                <a class="btn btn-secondary" href="/mahasiswa">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>IPK</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($mahasiswa === []): ?>
                    <tr>
                        <td colspan="6" class="muted">Belum ada data mahasiswa.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswa as $i => $mhs): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= esc($mhs['nim']) ?></strong></td>
                            <td><?= esc($mhs['nama']) ?></td>
                            <td><?= esc($mhs['prodi']) ?></td>
                            <td><span class="badge"><?= number_format((float) $mhs['ipk'], 2) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-sm btn-warning" href="/mahasiswa/edit/<?= (int) $mhs['id'] ?>">Edit</a>
                                    <form method="post" action="/mahasiswa/hapus/<?= (int) $mhs['id'] ?>" style="display:inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data <?= esc($mhs['nama']) ?>?')">
                                        <?= csrf_field() ?>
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

    <div class="footer-team">
        Kelompok: Abdurrahman (4524210003) &bull; Aryan Faathir Asq Gunawan (4524210016) &bull;
        Muhammad Farel Alberto (4524210061) &bull; Nadia Chelsea Alifia Ashab (4524210072)
    </div>
</div>
</body>
</html>
