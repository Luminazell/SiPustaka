<?php
// app/models/Laporan.php

class Laporan {
    private PDO $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }

    // Ringkasan statistik utama
    public function getRingkasan(): array {
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM buku) AS total_judul_buku,
                    (SELECT COALESCE(SUM(stok), 0) FROM buku) AS total_stok_tersedia,
                    (SELECT COUNT(*) FROM anggota) AS total_anggota,
                    (SELECT COUNT(*) FROM peminjaman) AS total_transaksi,
                    (SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam') AS total_dipinjam";

        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    // 1. Laporan Sirkulasi Peminjaman
    public function getLaporanSirkulasi(?string $tglAwal = null, ?string $tglAkhir = null, string $status = 'semua'): array {
        $sql = "SELECT 
                    p.id_pinjam,
                    a.id_anggota,
                    a.nama AS nama_anggota,
                    b.id_buku,
                    b.judul AS judul_buku,
                    p.tgl_pinjam,
                    p.tgl_kembali,
                    p.status,
                    DATEDIFF(COALESCE(p.tgl_kembali, CURDATE()), p.tgl_pinjam) AS lama_pinjam
                FROM peminjaman p
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                WHERE 1=1";

        $params = [];

        if (!empty($tglAwal) && !empty($tglAkhir)) {
            $sql .= " AND p.tgl_pinjam BETWEEN :tgl_awal AND :tgl_akhir";
            $params[':tgl_awal'] = $tglAwal;
            $params[':tgl_akhir'] = $tglAkhir;
        }

        if ($status === 'dipinjam' || $status === 'kembali') {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY p.tgl_pinjam DESC, p.id_pinjam DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Laporan Inventaris & Stok Buku
    public function getLaporanBuku(): array {
        $sql = "SELECT 
                    b.id_buku,
                    b.judul,
                    b.pengarang,
                    b.penerbit,
                    b.tahun_terbit,
                    b.stok AS stok_tersedia,
                    COUNT(p.id_pinjam) AS sedang_dipinjam
                FROM buku b
                LEFT JOIN peminjaman p 
                    ON b.id_buku = p.id_buku AND p.status = 'dipinjam'
                GROUP BY b.id_buku, b.judul, b.pengarang, b.penerbit, b.tahun_terbit, b.stok
                ORDER BY b.id_buku ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Laporan Keaktifan Anggota
    public function getLaporanAnggota(): array {
        $sql = "SELECT 
                    a.id_anggota,
                    a.nama,
                    a.alamat,
                    a.tgl_daftar,
                    COUNT(p.id_pinjam) AS total_peminjaman,
                    COALESCE(SUM(CASE WHEN p.status = 'dipinjam' THEN 1 ELSE 0 END), 0) AS sedang_dipinjam
                FROM anggota a
                LEFT JOIN peminjaman p ON a.id_anggota = p.id_anggota
                GROUP BY a.id_anggota, a.nama, a.alamat, a.tgl_daftar
                ORDER BY total_peminjaman DESC, a.id_anggota ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Data Grafik: Tren Peminjaman Bulanan
    public function getGrafikBulanan(int $tahun = 2026): array {
        $sql = "SELECT 
                    MONTH(tgl_pinjam) AS bulan,
                    COUNT(*) AS total
                FROM peminjaman
                WHERE YEAR(tgl_pinjam) = :tahun
                GROUP BY MONTH(tgl_pinjam)
                ORDER BY bulan ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':tahun' => $tahun]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Data Grafik: Buku Terpopuler
    public function getGrafikBukuTerpopuler(int $limit = 5): array {
        $sql = "SELECT 
                    b.judul,
                    COUNT(p.id_pinjam) AS total_dipinjam
                FROM buku b
                JOIN peminjaman p ON b.id_buku = p.id_buku
                GROUP BY b.id_buku, b.judul
                ORDER BY total_dipinjam DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
