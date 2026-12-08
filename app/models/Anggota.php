
<?php

class Anggota
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mengambil seluruh data anggota
    public function getAll(): array
    {
        $query = $this->pdo->query(
            "SELECT * FROM anggota ORDER BY id_anggota ASC"
        );

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil anggota berdasarkan ID
    public function getById(string $id): ?array
    {
        $query = $this->pdo->prepare(
            "SELECT * FROM anggota WHERE id_anggota = ?"
        );

        $query->execute([$id]);

        $data = $query->fetch(PDO::FETCH_ASSOC);

        return $data ?: null;
    }

    // Menambahkan anggota baru
    public function create(array $data): bool
    {
        try {
            $this->pdo->beginTransaction();

            $query = $this->pdo->prepare(
                "INSERT INTO anggota
                (id_anggota, nama, alamat, tgl_daftar)
                VALUES (?, ?, ?, ?)"
            );

            $result = $query->execute([
                $data['id_anggota'],
                $data['nama'],
                $data['alamat'] !== '' ? $data['alamat'] : null,
                $data['tgl_daftar']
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

    // Memperbarui data anggota
    public function update(string $id, array $data): bool
    {
        try {
            $this->pdo->beginTransaction();

            $query = $this->pdo->prepare(
                "UPDATE anggota
                SET nama = ?, alamat = ?, tgl_daftar = ?
                WHERE id_anggota = ?"
            );

            $result = $query->execute([
                $data['nama'],
                $data['alamat'] !== '' ? $data['alamat'] : null,
                $data['tgl_daftar'],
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

    // Menghapus anggota
    public function delete(string $id): bool
    {
        try {
            $this->pdo->beginTransaction();

            $query = $this->pdo->prepare(
                "DELETE FROM anggota WHERE id_anggota = ?"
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

    // Mengambil anggota yang belum pernah meminjam
    public function getNeverBorrowed(): array
    {
        $query = $this->pdo->query("
            SELECT a.*
            FROM anggota a
            LEFT JOIN peminjaman p
                ON a.id_anggota = p.id_anggota
            WHERE p.id_anggota IS NULL
            ORDER BY a.id_anggota ASC
        ");

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil anggota yang pernah meminjam
    public function getActive(): array
    {
        $query = $this->pdo->query("
            SELECT DISTINCT a.*
            FROM anggota a
            INNER JOIN peminjaman p
                ON a.id_anggota = p.id_anggota
            ORDER BY a.id_anggota ASC
        ");

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

}
