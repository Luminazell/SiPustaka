
<?php

class Peminjaman
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mengambil seluruh data peminjaman
    public function getAll(): array
    {
        $query = $this->pdo->query("
            SELECT
                p.id_pinjam,
                p.id_anggota,
                a.nama AS nama_anggota,
                p.id_buku,
                b.judul AS judul_buku,
                p.tgl_pinjam,
                p.tgl_kembali,
                p.status
            FROM peminjaman p
            INNER JOIN anggota a
                ON p.id_anggota = a.id_anggota
            INNER JOIN buku b
                ON p.id_buku = b.id_buku
            ORDER BY p.id_pinjam DESC
        ");

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil peminjaman berdasarkan ID
    public function getById(int $id): ?array
    {
        $query = $this->pdo->prepare("
            SELECT *
            FROM peminjaman
            WHERE id_pinjam = ?
        ");

        $query->execute([$id]);

        $data = $query->fetch(PDO::FETCH_ASSOC);

        return $data ?: null;
    }

    // Mencatat peminjaman tanpa mengubah stok total
    public function create(array $data): bool
    {
        try {
            $this->pdo->beginTransaction();

            // Mengunci data buku agar pemeriksaan ketersediaan
            // aman ketika ada transaksi bersamaan.
            $cekBuku = $this->pdo->prepare("
                SELECT stok
                FROM buku
                WHERE id_buku = ?
                FOR UPDATE
            ");

            $cekBuku->execute([$data['id_buku']]);
            $buku = $cekBuku->fetch(PDO::FETCH_ASSOC);

            if (!$buku) {
                throw new RuntimeException('Buku tidak ditemukan.');
            }

            // Menghitung jumlah transaksi yang masih dipinjam
            $cekDipinjam = $this->pdo->prepare("
                SELECT COUNT(*) AS total_dipinjam
                FROM peminjaman
                WHERE id_buku = ?
                  AND status = 'dipinjam'
            ");

            $cekDipinjam->execute([$data['id_buku']]);
            $jumlahDipinjam = (int) $cekDipinjam->fetchColumn();

            $stokTotal = (int) $buku['stok'];
            $stokTersedia = $stokTotal - $jumlahDipinjam;

            if ($stokTersedia <= 0) {
                throw new RuntimeException('Stok buku tidak tersedia.');
            }

            // Menyimpan transaksi peminjaman
            $query = $this->pdo->prepare("
                INSERT INTO peminjaman
                (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status)
                VALUES (?, ?, ?, NULL, 'dipinjam')
            ");

            $query->execute([
                $data['id_anggota'],
                $data['id_buku'],
                $data['tgl_pinjam']
            ]);

            // Stok total buku tidak diubah
            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Memproses pengembalian tanpa mengubah stok total
    public function returnBook(int $id): bool
    {
        try {
            $this->pdo->beginTransaction();

            $query = $this->pdo->prepare("
                SELECT id_buku, status
                FROM peminjaman
                WHERE id_pinjam = ?
                FOR UPDATE
            ");

            $query->execute([$id]);
            $peminjaman = $query->fetch(PDO::FETCH_ASSOC);

            if (!$peminjaman || $peminjaman['status'] !== 'dipinjam') {
                throw new RuntimeException(
                    'Peminjaman tidak ditemukan atau sudah dikembalikan.'
                );
            }

            // Mengubah status dan tanggal pengembalian
            $updatePinjam = $this->pdo->prepare("
                UPDATE peminjaman
                SET status = 'kembali',
                    tgl_kembali = CURDATE()
                WHERE id_pinjam = ?
            ");

            $updatePinjam->execute([$id]);

            // Stok total buku tidak diubah
            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Mengambil peminjaman yang masih aktif
    public function getActive(): array
    {
        $query = $this->pdo->query("
            SELECT
                p.id_pinjam,
                a.nama AS nama_anggota,
                b.judul AS judul_buku,
                p.tgl_pinjam,
                p.status
            FROM peminjaman p
            INNER JOIN anggota a
                ON p.id_anggota = a.id_anggota
            INNER JOIN buku b
                ON p.id_buku = b.id_buku
            WHERE p.status = 'dipinjam'
            ORDER BY p.tgl_pinjam ASC
        ");

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil peminjaman yang terlambat
    // Batas peminjaman 7 hari sesuai ketentuan tugas
    public function getOverdue(): array
    {
        $query = $this->pdo->query("
            SELECT
                p.id_pinjam,
                a.nama AS nama_anggota,
                b.judul AS judul_buku,
                p.tgl_pinjam,
                DATEDIFF(CURDATE(), p.tgl_pinjam) - 7 AS hari_terlambat
            FROM peminjaman p
            INNER JOIN anggota a
                ON p.id_anggota = a.id_anggota
            INNER JOIN buku b
                ON p.id_buku = b.id_buku
            WHERE p.status = 'dipinjam'
              AND DATEDIFF(CURDATE(), p.tgl_pinjam) > 7
            ORDER BY p.tgl_pinjam ASC
        ");

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil daftar anggota untuk form peminjaman
    public function getAnggotaOptions(): array
    {
        $query = $this->pdo->query("
            SELECT id_anggota, nama
            FROM anggota
            ORDER BY nama ASC
        ");

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil buku yang masih tersedia
    public function getBukuOptions(): array
    {
        $query = $this->pdo->query("
            SELECT
                b.id_buku,
                b.judul,
                b.stok,
                COUNT(
                    CASE
                        WHEN p.status = 'dipinjam' THEN 1
                    END
                ) AS total_dipinjam,
                b.stok - COUNT(
                    CASE
                        WHEN p.status = 'dipinjam' THEN 1
                    END
                ) AS tersedia
            FROM buku b
            LEFT JOIN peminjaman p
                ON b.id_buku = p.id_buku
            GROUP BY
                b.id_buku,
                b.judul,
                b.stok
            HAVING tersedia > 0
            ORDER BY b.judul ASC
        ");

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
