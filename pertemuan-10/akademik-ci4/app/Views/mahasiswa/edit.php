<?= view('layout/header', ['activeMenu' => $activeMenu, 'pageTitle' => $pageTitle]); ?>

<div class="container mt-4" style="max-width: 640px;">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">Edit Mahasiswa (NIM <?= esc($mhs['nim']); ?>)</h4>
        </div>
        <div class="card-body">
            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if ($errors !== []): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('mahasiswa/update/' . $mhs['id']); ?>" method="post" novalidate>
                <?= csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control <?= isset($errors['nim']) ? 'is-invalid' : ''; ?>"
                           value="<?= esc(old('nim') ?? $mhs['nim']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : ''; ?>"
                           value="<?= esc(old('nama') ?? $mhs['nama']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : ''; ?>"
                           value="<?= esc(old('email') ?? ($mhs['email'] ?? '')); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Prodi</label>
                    <input type="text" name="prodi" class="form-control <?= isset($errors['prodi']) ? 'is-invalid' : ''; ?>"
                           value="<?= esc(old('prodi') ?? $mhs['prodi']); ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Angkatan</label>
                        <input type="number" name="angkatan" class="form-control <?= isset($errors['angkatan']) ? 'is-invalid' : ''; ?>"
                               value="<?= esc(old('angkatan') ?? ($mhs['angkatan'] ?? '2024')); ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">IPK</label>
                        <input type="number" step="0.01" name="ipk" class="form-control <?= isset($errors['ipk']) ? 'is-invalid' : ''; ?>"
                               value="<?= esc(old('ipk') ?? $mhs['ipk']); ?>" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('layout/footer'); ?>
