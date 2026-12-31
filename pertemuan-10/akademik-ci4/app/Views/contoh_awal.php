<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Akademik (Contoh Awal Modul 10)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-primary navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/'); ?>">Sistem Akademik</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('mahasiswa'); ?>">Mahasiswa</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Dosen</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Mata Kuliah</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card"><div class="card-body">Mahasiswa</div></div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card"><div class="card-body">Dosen</div></div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card"><div class="card-body">Mata Kuliah</div></div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card"><div class="card-body">KRS</div></div>
        </div>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Mahasiswa</h3>
        <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">Tambah Mahasiswa</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>IPK</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($mahasiswa as $mhs): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= esc($mhs['nim']); ?></td>
                        <td><?= esc($mhs['nama']); ?></td>
                        <td><?= esc($mhs['prodi']); ?></td>
                        <td><?= esc($mhs['ipk']); ?></td>
                        <td>
                            <a href="<?= base_url('mahasiswa/edit/' . $mhs['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
