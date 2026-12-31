<?= view('layout/header', ['activeMenu' => $activeMenu, 'pageTitle' => $pageTitle]); ?>

<div class="container mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="mb-0">Data Mahasiswa</h3>
        <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form class="row g-2 mb-3" method="get" action="<?= base_url('mahasiswa'); ?>">
                <div class="col-12 col-md-9">
                    <input type="text" name="q" class="form-control" placeholder="Cari NIM, nama, email, atau prodi..." value="<?= esc($keyword); ?>">
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button class="btn btn-primary w-100" type="submit">Cari</button>
                    <?php if ($keyword !== ''): ?>
                        <a class="btn btn-secondary" href="<?= base_url('mahasiswa'); ?>">Reset</a>
                    <?php endif; ?>
                </div>
            </form>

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
                            <th>Predikat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($mahasiswa === []): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">Tidak ada data mahasiswa.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($mahasiswa as $mhs): ?>
                                <?php
                                $ipk = (float) $mhs['ipk'];
                                if ($ipk >= 3.75) {
                                    $predikat = 'Cum Laude';
                                    $badgeCls = 'bg-success';
                                } elseif ($ipk >= 3.25) {
                                    $predikat = 'Sangat Memuaskan';
                                    $badgeCls = 'bg-primary';
                                } else {
                                    $predikat = 'Memuaskan';
                                    $badgeCls = 'bg-secondary';
                                }
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="fw-semibold"><?= esc($mhs['nim']); ?></td>
                                    <td><?= esc($mhs['nama']); ?></td>
                                    <td><?= esc($mhs['email'] ?? '-'); ?></td>
                                    <td><?= esc($mhs['prodi']); ?></td>
                                    <td><?= esc($mhs['angkatan'] ?? '-'); ?></td>
                                    <td><?= number_format($ipk, 2); ?></td>
                                    <td><span class="badge <?= $badgeCls; ?>"><?= $predikat; ?></span></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="<?= base_url('mahasiswa/edit/' . $mhs['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <form method="post" action="<?= base_url('mahasiswa/hapus/' . $mhs['id']); ?>"
                                                  onsubmit="return confirm('Yakin ingin menghapus data <?= esc($mhs['nama']); ?>?')">
                                                <?= csrf_field(); ?>
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
    </div>
</div>

<?= view('layout/footer'); ?>
