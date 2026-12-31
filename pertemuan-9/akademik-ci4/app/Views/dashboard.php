<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik - Desain Web Responsif</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>
<div class="container">
    <header class="header">
        <div>
            <h1>Sistem Akademik</h1>
            <p>Dashboard Responsif (Mobile-First, Flexbox &amp; CSS Grid) — CodeIgniter 4</p>
        </div>
        <nav class="menu" aria-label="Navigasi Utama">
            <a class="active" href="<?= base_url('dashboard'); ?>">Dashboard</a>
            <a href="<?= base_url('mahasiswa'); ?>">Data Mahasiswa</a>
            <a href="<?= base_url('mahasiswa/tambah'); ?>">+ Tambah</a>
        </nav>
    </header>

    <section class="dashboard" aria-label="Statistik Akademik">
        <div class="card stat-card stat-blue">
            <h3>Mahasiswa</h3>
            <p class="stat-number"><?= (int) $jumlahMahasiswa; ?></p>
            <span class="stat-desc">Data aktif di database</span>
        </div>
        <div class="card stat-card stat-teal">
            <h3>Dosen</h3>
            <p class="stat-number"><?= (int) $jumlahDosen; ?></p>
            <span class="stat-desc">Dosen pengampu</span>
        </div>
        <div class="card stat-card stat-amber">
            <h3>Mata Kuliah</h3>
            <p class="stat-number"><?= (int) $jumlahMK; ?></p>
            <span class="stat-desc">Kurikulum aktif</span>
        </div>
        <div class="card stat-card stat-indigo">
            <h3>KRS</h3>
            <p class="stat-number"><?= (int) $jumlahKRS; ?></p>
            <span class="stat-desc">Pengisian semester</span>
        </div>
    </section>

    <section class="card table-section">
        <div class="section-head">
            <h2>Daftar Mahasiswa</h2>
            <a class="btn btn-primary" href="<?= base_url('mahasiswa/tambah'); ?>">+ Tambah Mahasiswa</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>IPK</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($mahasiswa === []): ?>
                        <tr>
                            <td colspan="5" class="muted">Belum ada data mahasiswa.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mahasiswa as $i => $mhs): ?>
                            <tr>
                                <td><?= $i + 1; ?></td>
                                <td><strong><?= esc($mhs['nim']); ?></strong></td>
                                <td><?= esc($mhs['nama']); ?></td>
                                <td><?= esc($mhs['prodi']); ?></td>
                                <td><span class="badge"><?= number_format((float) $mhs['ipk'], 2); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer class="footer-team">
        Kelompok: Abdurrahman (4524210003) &bull; Aryan Faathir Asq Gunawan (4524210016) &bull;
        Muhammad Farel Alberto (4524210061) &bull; Nadia Chelsea Alifia Ashab (4524210072)
    </footer>
</div>
</body>
</html>
