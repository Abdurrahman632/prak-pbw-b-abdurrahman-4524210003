<?php
// index.php (Read + Filter Pencarian & Status + Flash Message)
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/helpers.php';

$flash = getFlash();
$q = trim((string) ($_GET['q'] ?? ''));
$statusFilter = trim((string) ($_GET['status'] ?? ''));

$whereClauses = [];
$types = '';
$params = [];

if ($q !== '') {
    $like = '%' . $q . '%';
    $whereClauses[] = '(nim LIKE ? OR nama LIKE ? OR email LIKE ? OR prodi LIKE ?)';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
if (in_array($statusFilter, ['Aktif', 'Cuti', 'Lulus'], true)) {
    $whereClauses[] = 'status = ?';
    $types .= 's';
    $params[] = $statusFilter;
}

$sql = 'SELECT nim, nama, email, no_hp, prodi, angkatan, ipk, status FROM mahasiswa';
if ($whereClauses !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $whereClauses);
}
$sql .= ' ORDER BY nim ASC';

$stmt = $koneksi->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$daftarMahasiswa = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$statsRow = $koneksi->query(
    "SELECT COUNT(*) AS total,
            SUM(CASE WHEN status = 'Aktif' THEN 1 ELSE 0 END) AS total_aktif,
            ROUND(AVG(ipk), 2) AS rata_ipk
     FROM mahasiswa"
)->fetch_assoc();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Data Mahasiswa - Pertemuan 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Manajemen Data Mahasiswa (CRUD)</h1>
            <p>MySQLi Object-Oriented, Prepared Statement, &amp; Validasi Server-Side — Abdurrahman (4524210003)</p>
        </div>
        <a class="btn btn-primary" href="create.php">+ Tambah Mahasiswa</a>
    </div>

    <section class="stats">
        <div class="stat-card">
            <div class="label">Total Mahasiswa</div>
            <div class="value"><?= (int) ($statsRow['total'] ?? 0) ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Status Aktif</div>
            <div class="value"><?= (int) ($statsRow['total_aktif'] ?? 0) ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Rata-rata IPK</div>
            <div class="value"><?= e($statsRow['rata_ipk'] ?? '0.00') ?></div>
        </div>
    </section>

    <div class="card">
        <?php if ($flash !== null): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <?php if (count($flash['messages']) === 1): ?>
                    <?= e($flash['messages'][0]) ?>
                <?php else: ?>
                    <ul>
                        <?php foreach ($flash['messages'] as $msg): ?>
                            <li><?= e($msg) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form class="toolbar" method="get" action="">
            <input type="text" name="q" placeholder="Cari NIM, nama, email, atau prodi..." value="<?= e($q) ?>">
            <select name="status">
                <option value="">Semua Status</option>
                <?php foreach (['Aktif', 'Cuti', 'Lulus'] as $opt): ?>
                    <option value="<?= e($opt) ?>" <?= $statusFilter === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Filter</button>
            <?php if ($q !== '' || $statusFilter !== ''): ?>
                <a class="btn btn-secondary" href="index.php">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Prodi</th>
                        <th>Angkatan</th>
                        <th>IPK</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($daftarMahasiswa === []): ?>
                        <tr>
                            <td colspan="9" class="muted">Tidak ada data mahasiswa yang sesuai.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarMahasiswa as $m): ?>
                            <?php $badgeClass = 'badge-' . strtolower($m['status']); ?>
                            <tr>
                                <td><strong><?= e($m['nim']) ?></strong></td>
                                <td><?= e($m['nama']) ?></td>
                                <td><?= e($m['email']) ?></td>
                                <td><?= $m['no_hp'] ? e($m['no_hp']) : '<span class="muted">-</span>' ?></td>
                                <td><?= e($m['prodi']) ?></td>
                                <td><?= (int) $m['angkatan'] ?></td>
                                <td><?= number_format((float) $m['ipk'], 2) ?></td>
                                <td><span class="badge <?= e($badgeClass) ?>"><?= e($m['status']) ?></span></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-sm btn-warning" href="edit.php?nim=<?= urlencode($m['nim']) ?>">Edit</a>
                                        <form method="post" action="delete.php" style="display:inline"
                                              onsubmit="return confirm('Yakin ingin menghapus mahasiswa <?= e($m['nim']) ?>?')">
                                            <input type="hidden" name="nim" value="<?= e($m['nim']) ?>">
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
</div>
</body>
</html>
