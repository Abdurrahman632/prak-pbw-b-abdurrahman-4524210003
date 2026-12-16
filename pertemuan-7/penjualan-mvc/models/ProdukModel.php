<?php
// models/ProdukModel.php
class ProdukModel
{
    private mysqli $koneksi;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function getAll(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $stmt = $this->koneksi->prepare(
                'SELECT id, kode_produk, nama_produk, kategori, harga, stok
                 FROM produk
                 WHERE kode_produk LIKE ? OR nama_produk LIKE ? OR kategori LIKE ?
                 ORDER BY id ASC'
            );
            $stmt->bind_param('sss', $like, $like, $like);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $rows;
        }

        return $this->koneksi
            ->query('SELECT id, kode_produk, nama_produk, kategori, harga, stok FROM produk ORDER BY id ASC')
            ->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->koneksi->prepare(
            'SELECT id, kode_produk, nama_produk, kategori, harga, stok FROM produk WHERE id = ? LIMIT 1'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function existsKode(string $kode, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->koneksi->prepare(
                'SELECT id FROM produk WHERE kode_produk = ? AND id <> ? LIMIT 1'
            );
            $stmt->bind_param('si', $kode, $excludeId);
        } else {
            $stmt = $this->koneksi->prepare(
                'SELECT id FROM produk WHERE kode_produk = ? LIMIT 1'
            );
            $stmt->bind_param('s', $kode);
        }
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function create(array $data): bool
    {
        $stmt = $this->koneksi->prepare(
            'INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'sssdi',
            $data['kode_produk'],
            $data['nama_produk'],
            $data['kategori'],
            $data['harga'],
            $data['stok']
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->koneksi->prepare(
            'UPDATE produk
             SET kode_produk = ?, nama_produk = ?, kategori = ?, harga = ?, stok = ?
             WHERE id = ?'
        );
        $stmt->bind_param(
            'sssdii',
            $data['kode_produk'],
            $data['nama_produk'],
            $data['kategori'],
            $data['harga'],
            $data['stok'],
            $id
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->koneksi->prepare('DELETE FROM produk WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected > 0;
    }

    public function getSummary(): array
    {
        $row = $this->koneksi->query(
            'SELECT COUNT(*) AS total_produk,
                    COALESCE(SUM(stok), 0) AS total_stok,
                    COALESCE(SUM(harga * stok), 0) AS nilai_inventaris
             FROM produk'
        )->fetch_assoc();
        return $row ?: ['total_produk' => 0, 'total_stok' => 0, 'nilai_inventaris' => 0];
    }
}
?>
