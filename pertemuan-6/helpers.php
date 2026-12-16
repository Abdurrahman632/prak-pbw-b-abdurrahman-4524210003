<?php
// helpers.php (Utilitas Escape, Flash Message, & Validasi Server-Side)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, array $messages, array $oldInput = []): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'messages' => $messages,
    ];
    if ($oldInput !== []) {
        $_SESSION['old_input'] = $oldInput;
    }
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function getOldInput(): array
{
    if (!isset($_SESSION['old_input'])) {
        return [];
    }
    $old = $_SESSION['old_input'];
    unset($_SESSION['old_input']);
    return $old;
}

function validasiMahasiswa(mysqli $koneksi, array $input, bool $isUpdate = false): array
{
    $nim = trim((string) ($input['nim'] ?? ''));
    $nama = trim((string) ($input['nama'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $noHp = trim((string) ($input['no_hp'] ?? ''));
    $prodi = trim((string) ($input['prodi'] ?? ''));
    $angkatanRaw = trim((string) ($input['angkatan'] ?? ''));
    $ipkRaw = trim((string) ($input['ipk'] ?? ''));
    $status = trim((string) ($input['status'] ?? 'Aktif'));

    $errors = [];
    $allowedStatuses = ['Aktif', 'Cuti', 'Lulus'];

    if (!preg_match('/^[0-9]{5,15}$/', $nim)) {
        $errors[] = 'NIM wajib berupa 5-15 digit angka.';
    }
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
        $errors[] = 'Nama wajib diisi (3-100 karakter).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
        $errors[] = 'Format email tidak valid.';
    }
    if ($noHp !== '' && !preg_match('/^[0-9]{8,15}$/', $noHp)) {
        $errors[] = 'Nomor HP harus 8-15 digit angka (atau kosongkan).';
    }
    if (mb_strlen($prodi) < 2 || mb_strlen($prodi) > 80) {
        $errors[] = 'Program Studi wajib diisi.';
    }
    if (!ctype_digit($angkatanRaw) || (int) $angkatanRaw < 2000 || (int) $angkatanRaw > 2030) {
        $errors[] = 'Tahun angkatan harus antara 2000 sampai 2030.';
    }
    if (!is_numeric($ipkRaw) || (float) $ipkRaw < 0.0 || (float) $ipkRaw > 4.0) {
        $errors[] = 'IPK harus berada pada rentang 0.00 sampai 4.00.';
    }
    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'Status akademik tidak valid.';
    }

    if ($errors === []) {
        if (!$isUpdate) {
            $stmtNim = $koneksi->prepare('SELECT nim FROM mahasiswa WHERE nim = ? LIMIT 1');
            $stmtNim->bind_param('s', $nim);
            $stmtNim->execute();
            $stmtNim->store_result();
            if ($stmtNim->num_rows > 0) {
                $errors[] = "NIM {$nim} sudah terdaftar.";
            }
            $stmtNim->close();
        }

        $stmtEmail = $isUpdate
            ? $koneksi->prepare('SELECT nim FROM mahasiswa WHERE email = ? AND nim <> ? LIMIT 1')
            : $koneksi->prepare('SELECT nim FROM mahasiswa WHERE email = ? LIMIT 1');
        if ($isUpdate) {
            $stmtEmail->bind_param('ss', $email, $nim);
        } else {
            $stmtEmail->bind_param('s', $email);
        }
        $stmtEmail->execute();
        $stmtEmail->store_result();
        if ($stmtEmail->num_rows > 0) {
            $errors[] = "Email {$email} sudah digunakan oleh mahasiswa lain.";
        }
        $stmtEmail->close();

        if ($noHp !== '') {
            $stmtHp = $isUpdate
                ? $koneksi->prepare('SELECT nim FROM mahasiswa WHERE no_hp = ? AND nim <> ? LIMIT 1')
                : $koneksi->prepare('SELECT nim FROM mahasiswa WHERE no_hp = ? LIMIT 1');
            if ($isUpdate) {
                $stmtHp->bind_param('ss', $noHp, $nim);
            } else {
                $stmtHp->bind_param('s', $noHp);
            }
            $stmtHp->execute();
            $stmtHp->store_result();
            if ($stmtHp->num_rows > 0) {
                $errors[] = "Nomor HP {$noHp} sudah terdaftar.";
            }
            $stmtHp->close();
        }
    }

    return [
        'errors' => $errors,
        'data' => [
            'nim' => $nim,
            'nama' => $nama,
            'email' => $email,
            'no_hp' => $noHp !== '' ? $noHp : null,
            'prodi' => $prodi,
            'angkatan' => (int) $angkatanRaw,
            'ipk' => round((float) $ipkRaw, 2),
            'status' => $status,
        ],
    ];
}
?>
