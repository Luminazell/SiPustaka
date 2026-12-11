<?php

class Buku
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mengambil seluruh data buku dengan pencarian, filter tahun terbit, dan perhitungan stok
    public function getAll(string $keyword = '', ?int $tahunSetelah = null): array
    {
        $sql = "
            SELECT
                b.id_buku,
                b.judul,
                b.pengarang,
                b.penerbit,
                b.tahun_terbit,
                b.stok,
                COUNT(p.id_pinjam) AS dipinjam,
                COALESCE(
                    SUM(
                        CASE
                            WHEN p.status = 'dipinjam' THEN 1
                            ELSE 0
                        END
                    ), 0
                ) AS sedang_dipinjam,
                b.stok - COALESCE(
                    SUM(
                        CASE
                            WHEN p.status = 'dipinjam' THEN 1
                            ELSE 0
                        END
                    ), 0
                ) AS tersedia
            FROM buku b
            LEFT JOIN peminjaman p
                ON b.id_buku = p.id_buku
        ";

        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = "(b.judul LIKE ? OR b.pengarang LIKE ? OR b.penerbit LIKE ?)";
            $search = '%' . $keyword . '%';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }

        if ($tahunSetelah !== null && $tahunSetelah > 0) {
            $conditions[] = "b.tahun_terbit > ?";
            $params[] = $tahunSetelah;
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= "
            GROUP BY
                b.id_buku,
                b.judul,
                b.pengarang,
                b.penerbit,
                b.tahun_terbit,
                b.stok
            ORDER BY b.tahun_terbit DESC, b.id_buku ASC
        ";

        $query = $this->pdo->prepare($sql);
        $query->execute($params);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil buku berdasarkan ID
    public function getById(string $id): array|false
    {
        $query = $this->pdo->prepare(
            "SELECT * FROM buku WHERE id_buku = ?"
        );

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan buku
    public function create(array $data): bool
    {
        try {
            $this->pdo->beginTransaction();

            $query = $this->pdo->prepare("
                INSERT INTO buku
                (id_buku, judul, pengarang, penerbit, tahun_terbit, stok)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $result = $query->execute([
                $data['id_buku'],
                $data['judul'],
                $data['pengarang'],
                $data['penerbit'],
                $data['tahun_terbit'],
                $data['stok']
            ]);

            $this->pdo->commit();

            return $result;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Mengubah data buku
    public function update(string $id, array $data): bool
    {
        try {
            $this->pdo->beginTransaction();

            $query = $this->pdo->prepare("
                UPDATE buku SET
                    judul = ?,
                    pengarang = ?,
                    penerbit = ?,
                    tahun_terbit = ?,
                    stok = ?
                WHERE id_buku = ?
            ");

            $result = $query->execute([
                $data['judul'],
                $data['pengarang'],
                $data['penerbit'],
                $data['tahun_terbit'],
                $data['stok'],
                $id
            ]);

            $this->pdo->commit();

            return $result;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Menghapus buku
    public function delete(string $id): bool
    {
        try {
            $this->pdo->beginTransaction();

            $query = $this->pdo->prepare(
                "DELETE FROM buku WHERE id_buku = ?"
            );

            $result = $query->execute([$id]);

            $this->pdo->commit();

            return $result;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
