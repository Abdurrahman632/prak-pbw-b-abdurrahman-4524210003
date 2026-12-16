<?php
// controllers/ProdukController.php
require_once __DIR__ . '/../models/ProdukModel.php';

class ProdukController
{
    private ProdukModel $model;

    public function __construct(mysqli $koneksi)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new ProdukModel($koneksi);
    }

    private function setFlash(string $type, array $messages, array $old = []): void
    {
        $_SESSION['mvc_flash'] = ['type' => $type, 'messages' => $messages];
        if ($old !== []) {
            $_SESSION['mvc_old'] = $old;
        }
    }

    private function getFlash(): ?array
    {
        if (!isset($_SESSION['mvc_flash'])) {
            return null;
        }
        $flash = $_SESSION['mvc_flash'];
        unset($_SESSION['mvc_flash']);
        return $flash;
    }

    private function getOld(): array
    {
        if (!isset($_SESSION['mvc_old'])) {
            return [];
        }
        $old = $_SESSION['mvc_old'];
        unset($_SESSION['mvc_old']);
        return $old;
    }

    private function validate(array $input, ?int $excludeId = null): array
    {
        $kode = strtoupper(trim((string) ($input['kode_produk'] ?? '')));
        $nama = trim((string) ($input['nama_produk'] ?? ''));
        $kategori = trim((string) ($input['kategori'] ?? ''));
        $hargaRaw = trim((string) ($input['harga'] ?? ''));
        $stokRaw = trim((string) ($input['stok'] ?? ''));

        $errors = [];

        if (!preg_match('/^[A-Z0-9-]{3,20}$/', $kode)) {
            $errors[] = 'Kode produk wajib 3-20 karakter huruf/angka (contoh: PRD005).';
        }
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
            $errors[] = 'Nama produk wajib 3-120 karakter.';
        }
        if (mb_strlen($kategori) < 2 || mb_strlen($kategori) > 60) {
            $errors[] = 'Kategori produk wajib diisi.';
        }
        if (!is_numeric($hargaRaw) || (float) $hargaRaw < 0) {
            $errors[] = 'Harga produk harus angka >= 0.';
        }
        if (!ctype_digit($stokRaw) || (int) $stokRaw < 0) {
            $errors[] = 'Stok harus berupa bilangan bulat >= 0.';
        }

        if ($errors === [] && $this->model->existsKode($kode, $excludeId)) {
            $errors[] = "Kode produk {$kode} sudah terdaftar.";
        }

        return [
            'errors' => $errors,
            'data' => [
                'kode_produk' => $kode,
                'nama_produk' => $nama,
                'kategori' => $kategori,
                'harga' => round((float) $hargaRaw, 2),
                'stok' => (int) $stokRaw,
            ],
        ];
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $daftarProduk = $this->model->getAll($keyword);
        $summary = $this->model->getSummary();
        $flash = $this->getFlash();

        include __DIR__ . '/../views/produk/index.php';
    }

    public function create(): void
    {
        $flash = $this->getFlash();
        $old = $this->getOld();

        include __DIR__ . '/../views/produk/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=create');
            exit;
        }

        $hasil = $this->validate($_POST);
        if ($hasil['errors'] !== []) {
            $this->setFlash('error', $hasil['errors'], $_POST);
            header('Location: index.php?action=create');
            exit;
        }

        $this->model->create($hasil['data']);
        $this->setFlash('success', ["Produk {$hasil['data']['kode_produk']} ({$hasil['data']['nama_produk']}) berhasil ditambahkan."]);
        header('Location: index.php');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $produk = $id > 0 ? $this->model->getById($id) : null;

        if (!$produk) {
            $this->setFlash('error', ['Produk tidak ditemukan.']);
            header('Location: index.php');
            exit;
        }

        $flash = $this->getFlash();
        $old = $this->getOld();
        $form = $old !== [] ? array_merge($produk, $old) : $produk;

        include __DIR__ . '/../views/produk/edit.php';
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->model->getById($id) : null;
        if (!$existing) {
            $this->setFlash('error', ['Data produk yang akan diubah tidak ditemukan.']);
            header('Location: index.php');
            exit;
        }

        $hasil = $this->validate($_POST, $id);
        if ($hasil['errors'] !== []) {
            $this->setFlash('error', $hasil['errors'], $_POST);
            header('Location: index.php?action=edit&id=' . $id);
            exit;
        }

        $this->model->update($id, $hasil['data']);
        $this->setFlash('success', ["Produk {$hasil['data']['kode_produk']} ({$hasil['data']['nama_produk']}) berhasil diperbarui."]);
        header('Location: index.php');
        exit;
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlash('error', ['Penghapusan produk wajib melalui metode POST.']);
            header('Location: index.php');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0 && $this->model->delete($id)) {
            $this->setFlash('success', ['Produk berhasil dihapus dari database.']);
        } else {
            $this->setFlash('error', ['Produk tidak ditemukan atau gagal dihapus.']);
        }

        header('Location: index.php');
        exit;
    }
}
?>
