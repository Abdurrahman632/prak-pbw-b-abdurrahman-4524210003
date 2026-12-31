<?= view('layout/header', ['activeMenu' => $activeMenu, 'pageTitle' => $pageTitle]); ?>

<div class="container mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="mb-0">Dashboard Sistem Akademik</h2>
            <p class="text-muted mb-0">Ringkasan data menggunakan Bootstrap Grid System &amp; Card</p>
        </div>
        <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-start border-primary border-4 h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted">Mahasiswa</h6>
                    <h2 class="fw-bold text-primary mb-1"><?= (int) $jumlahMahasiswa; ?></h2>
                    <p class="card-text small text-muted mb-0">Total Mahasiswa (Rata-rata IPK: <?= number_format((float) $rataIpk, 2); ?>)</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-start border-success border-4 h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted">Dosen</h6>
                    <h2 class="fw-bold text-success mb-1"><?= (int) $jumlahDosen; ?></h2>
                    <p class="card-text small text-muted mb-0">Total Dosen Pengampu</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-start border-warning border-4 h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted">Mata Kuliah</h6>
                    <h2 class="fw-bold text-warning mb-1"><?= (int) $jumlahMK; ?></h2>
                    <p class="card-text small text-muted mb-0">Kurikulum Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-start border-info border-4 h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted">KRS</h6>
                    <h2 class="fw-bold text-info mb-1"><?= (int) $jumlahKRS; ?></h2>
                    <p class="card-text small text-muted mb-0">Pengisian Semester</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Daftar Mahasiswa Terbaru</span>
            <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-primary btn-sm">Kelola Lengkap</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Prodi</th>
                            <th>Angkatan</th>
                            <th>IPK</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mahasiswa as $i => $mhs): ?>
                            <tr>
                                <td><?= $i + 1; ?></td>
                                <td class="fw-semibold"><?= esc($mhs['nim']); ?></td>
                                <td><?= esc($mhs['nama']); ?></td>
                                <td><?= esc($mhs['email'] ?? '-'); ?></td>
                                <td><?= esc($mhs['prodi']); ?></td>
                                <td><?= esc($mhs['angkatan'] ?? '-'); ?></td>
                                <td><span class="badge bg-primary"><?= number_format((float) $mhs['ipk'], 2); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer'); ?>
