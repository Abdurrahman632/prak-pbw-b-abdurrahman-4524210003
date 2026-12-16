<?php
// Tugas-5_MataKuliah.php (Studi Kasus: Manajemen Mata Kuliah & Dosen Pengampu)
require_once __DIR__ . '/Tugas-5_Koneksi.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function validasiInputMataKuliah(mysqli $conn, array $input): array
{
    $kodeMk = strtoupper(trim((string) ($input['kode_mk'] ?? '')));
    $namaMk = trim((string) ($input['nama_mk'] ?? ''));
    $sksRaw = trim((string) ($input['sks'] ?? ''));
    $nidn = trim((string) ($input['nidn'] ?? ''));

    $errors = [];

    if (!preg_match('/^[A-Z0-9]{3,12}$/', $kodeMk)) {
        $errors[] = 'Kode MK wajib 3-12 karakter huruf/angka tanpa spasi (contoh: IF304).';
    }
    if (mb_strlen($namaMk) < 3 || mb_strlen($namaMk) > 100) {
        $errors[] = 'Nama Mata Kuliah harus terdiri dari 3-100 karakter.';
    }
    if (!ctype_digit($sksRaw) || (int) $sksRaw < 1 || (int) $sksRaw > 6) {
        $errors[] = 'Bobot SKS harus berupa angka antara 1 sampai 6.';
    }

    if ($nidn !== '') {
        $stmtDosen = $conn->prepare('SELECT nidn FROM dosen WHERE nidn = ? LIMIT 1');
        $stmtDosen->bind_param('s', $nidn);
        $stmtDosen->execute();
        $stmtDosen->store_result();
        if ($stmtDosen->num_rows === 0) {
            $errors[] = 'Dosen pengampu yang dipilih tidak ditemukan di database.';
        }
        $stmtDosen->close();
    }

    if ($errors === []) {
        $stmtCek = $conn->prepare('SELECT kode_mk FROM mata_kuliah WHERE kode_mk = ? LIMIT 1');
        $stmtCek->bind_param('s', $kodeMk);
        $stmtCek->execute();
        $stmtCek->store_result();
        if ($stmtCek->num_rows > 0) {
            $errors[] = "Kode mata kuliah {$kodeMk} sudah terdaftar.";
        }
        $stmtCek->close();
    }

    return [
        'errors' => $errors,
        'data' => [
            'kode_mk' => $kodeMk,
            'nama_mk' => $namaMk,
            'sks' => (int) $sksRaw,
            'nidn' => $nidn !== '' ? $nidn : null,
        ],
    ];
}

$statusType = '';
$statusMessages = [];
$formValues = [
    'kode_mk' => '',
    'nama_mk' => '',
    'sks' => '3',
    'nidn' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formValues = [
        'kode_mk' => trim((string) ($_POST['kode_mk'] ?? '')),
        'nama_mk' => trim((string) ($_POST['nama_mk'] ?? '')),
        'sks' => trim((string) ($_POST['sks'] ?? '3')),
        'nidn' => trim((string) ($_POST['nidn'] ?? '')),
    ];

    $hasilValidasi = validasiInputMataKuliah($conn, $_POST);
    if ($hasilValidasi['errors'] !== []) {
        $statusType = 'error';
        $statusMessages = $hasilValidasi['errors'];
    } else {
        $data = $hasilValidasi['data'];
        $stmtInsert = $conn->prepare(
            'INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, nidn) VALUES (?, ?, ?, ?)'
        );
        $stmtInsert->bind_param(
            'ssis',
            $data['kode_mk'],
            $data['nama_mk'],
            $data['sks'],
            $data['nidn']
        );
        $stmtInsert->execute();
        $stmtInsert->close();

        $statusType = 'success';
        $statusMessages = ["Mata kuliah {$data['kode_mk']} ({$data['nama_mk']}) berhasil disimpan."];
        $formValues = ['kode_mk' => '', 'nama_mk' => '', 'sks' => '3', 'nidn' => ''];
    }
}

$daftarDosen = $conn->query('SELECT nidn, nama FROM dosen ORDER BY nama ASC')->fetch_all(MYSQLI_ASSOC);

$kataKunci = trim((string) ($_GET['cari'] ?? ''));
$likeParam = '%' . $kataKunci . '%';

$stmtMk = $conn->prepare(
    "SELECT mk.kode_mk, mk.nama_mk, mk.sks, mk.nidn, d.nama AS nama_dosen, d.email AS email_dosen
     FROM mata_kuliah mk
     LEFT JOIN dosen d ON mk.nidn = d.nidn
     WHERE mk.kode_mk LIKE ? OR mk.nama_mk LIKE ? OR COALESCE(d.nama, '') LIKE ?
     ORDER BY mk.kode_mk ASC"
);
$stmtMk->bind_param('sss', $likeParam, $likeParam, $likeParam);
$stmtMk->execute();
$daftarMk = $stmtMk->get_result()->fetch_all(MYSQLI_ASSOC);
$stmtMk->close();

$totalMk = count($daftarMk);
$totalSks = array_sum(array_map(static fn(array $row): int => (int) $row['sks'], $daftarMk));
$totalDosen = count($daftarDosen);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Mata Kuliah &amp; Dosen Pengampu</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --primary: #1d4ed8;
            --primary-dark: #1e40af;
            --border: #e2e8f0;
            --success-bg: #ecfdf5;
            --success-text: #065f46;
            --error-bg: #fef2f2;
            --error-text: #991b1b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 24px 16px;
        }
        .container {
            max-width: 1020px;
            margin: 0 auto;
        }
        header {
            margin-bottom: 20px;
        }
        header h1 {
            margin: 0 0 6px;
            font-size: 1.6rem;
        }
        header p {
            margin: 0;
            color: var(--muted);
            font-size: 0.95rem;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
        }
        .stat-card .label {
            font-size: 0.82rem;
            color: var(--muted);
        }
        .stat-card .value {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 4px;
            color: var(--primary);
        }
        .grid-main {
            display: grid;
            grid-template-columns: 330px 1fr;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 840px) {
            .grid-main { grid-template-columns: 1fr; }
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .card h2 {
            margin: 0 0 14px;
            font-size: 1.1rem;
        }
        .alert {
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 14px;
            font-size: 0.9rem;
        }
        .alert.success {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #a7f3d0;
        }
        .alert.error {
            background: var(--error-bg);
            color: var(--error-text);
            border: 1px solid #fecaca;
        }
        .alert ul {
            margin: 0;
            padding-left: 18px;
        }
        .field {
            margin-bottom: 12px;
        }
        .field label {
            display: block;
            font-size: 0.86rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .field input,
        .field select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.92rem;
            background: #fff;
        }
        .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary {
            background: var(--primary);
            color: #fff;
            width: 100%;
        }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary {
            background: #e2e8f0;
            color: var(--text);
        }
        .search-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 14px;
        }
        .search-bar input {
            flex: 1;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.92rem;
        }
        .search-bar .btn-primary { width: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        th, td {
            text-align: left;
            padding: 10px 8px;
            border-bottom: 1px solid var(--border);
        }
        th {
            color: var(--muted);
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
        }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: #dbeafe;
            color: #1e40af;
        }
        .muted { color: var(--muted); font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="container">
    <header>
        <h1>Portal Data Mata Kuliah &amp; Dosen Pengampu</h1>
        <p>Integrasi PHP MySQLi (Object-Oriented &amp; Prepared Statement) — Abdurrahman (4524210003)</p>
    </header>

    <section class="stats">
        <div class="stat-card">
            <div class="label">Total Mata Kuliah</div>
            <div class="value"><?= $totalMk ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Total Beban SKS</div>
            <div class="value"><?= $totalSks ?> SKS</div>
        </div>
        <div class="stat-card">
            <div class="label">Dosen Terdaftar</div>
            <div class="value"><?= $totalDosen ?></div>
        </div>
    </section>

    <div class="grid-main">
        <section class="card">
            <h2>Tambah Mata Kuliah</h2>

            <?php if ($statusMessages !== []): ?>
                <div class="alert <?= e($statusType) ?>">
                    <?php if (count($statusMessages) === 1): ?>
                        <?= e($statusMessages[0]) ?>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($statusMessages as $msg): ?>
                                <li><?= e($msg) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="field">
                    <label for="kode_mk">Kode Mata Kuliah</label>
                    <input id="kode_mk" type="text" name="kode_mk" placeholder="Contoh: IF304"
                           value="<?= e($formValues['kode_mk']) ?>" required maxlength="12">
                </div>
                <div class="field">
                    <label for="nama_mk">Nama Mata Kuliah</label>
                    <input id="nama_mk" type="text" name="nama_mk" placeholder="Contoh: Keamanan Informasi"
                           value="<?= e($formValues['nama_mk']) ?>" required maxlength="100">
                </div>
                <div class="field">
                    <label for="sks">Jumlah SKS (1 - 6)</label>
                    <input id="sks" type="number" name="sks" min="1" max="6"
                           value="<?= e($formValues['sks']) ?>" required>
                </div>
                <div class="field">
                    <label for="nidn">Dosen Pengampu</label>
                    <select id="nidn" name="nidn">
                        <option value="">-- Belum Ditentukan --</option>
                        <?php foreach ($daftarDosen as $dosen): ?>
                            <option value="<?= e($dosen['nidn']) ?>"
                                <?= $formValues['nidn'] === $dosen['nidn'] ? 'selected' : '' ?>>
                                <?= e($dosen['nama']) ?> (<?= e($dosen['nidn']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Simpan Mata Kuliah</button>
            </form>
        </section>

        <section class="card">
            <h2>Daftar Mata Kuliah (JOIN Tabel Dosen)</h2>
            <form class="search-bar" method="get" action="">
                <input type="text" name="cari" placeholder="Cari kode, nama mata kuliah, atau dosen..."
                       value="<?= e($kataKunci) ?>">
                <button class="btn btn-primary" type="submit">Cari</button>
                <?php if ($kataKunci !== ''): ?>
                    <a class="btn btn-secondary" href="Tugas-5_MataKuliah.php">Reset</a>
                <?php endif; ?>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($daftarMk === []): ?>
                        <tr>
                            <td colspan="4" class="muted">Tidak ada mata kuliah yang cocok dengan pencarian.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarMk as $mk): ?>
                            <tr>
                                <td><strong><?= e($mk['kode_mk']) ?></strong></td>
                                <td><?= e($mk['nama_mk']) ?></td>
                                <td><span class="badge"><?= (int) $mk['sks'] ?> SKS</span></td>
                                <td>
                                    <?= $mk['nama_dosen'] ? e($mk['nama_dosen']) : '<span class="muted">Belum ditentukan</span>' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>
</div>
</body>
</html>
