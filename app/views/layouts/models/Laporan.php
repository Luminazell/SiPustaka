<?php
// app/models/Laporan.php

class Laporan {
    private PDO $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }

    // Ringkasan statistik untuk halaman utama laporan (index.php)
    public function getRingkasan(): array {
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM buku) AS total_judul_buku,
                    (SELECT COALESCE(SUM(stok), 0) FROM buku) AS total_stok_tersedia,
                    (SELECT COUNT(*) FROM anggota) AS total_anggota,
                    (SELECT COUNT(*) FROM peminjaman) AS total_transaksi,
                    (SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam') AS total_dipinjam,
                    (SELECT COUNT(*) FROM peminjaman WHERE status = 'kembali') AS total_kembali";

        return $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    // Data sirkulasi terbaru / filter untuk index.php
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

    // 1. Data untuk app/views/laporan/buku-populer.php
    public function getBukuPopuler(): array {
        $sql = "SELECT 
                    b.id_buku,
                    b.judul,
                    b.pengarang,
                    b.penerbit,
                    b.tahun_terbit,
                    b.stok,
                    COUNT(p.id_pinjam) AS total_dipinjam,
                    COALESCE(SUM(CASE WHEN p.status = 'dipinjam' THEN 1 ELSE 0 END), 0) AS sedang_dipinjam
                FROM buku b
                LEFT JOIN peminjaman p ON b.id_buku = p.id_buku
                GROUP BY b.id_buku, b.judul, b.pengarang, b.penerbit, b.tahun_terbit, b.stok
                ORDER BY total_dipinjam DESC, b.judul ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Data untuk app/views/laporan/penerbit.php
    public function getLaporanPenerbit(): array {
        $sql = "SELECT 
                    COALESCE(NULLIF(TRIM(b.penerbit), ''), 'Tidak Diketahui') AS penerbit,
                    COUNT(b.id_buku) AS jumlah_judul,
                    COALESCE(SUM(b.stok), 0) AS total_stok,
                    COALESCE(SUM(p_stat.total_pinjam), 0) AS total_dipinjam,
                    COALESCE(SUM(p_stat.sedang_dipinjam), 0) AS sedang_dipinjam
                FROM buku b
                LEFT JOIN (
                    SELECT 
                        id_buku,
                        COUNT(id_pinjam) AS total_pinjam,
                        SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS sedang_dipinjam
                    FROM peminjaman
                    GROUP BY id_buku
                ) p_stat ON b.id_buku = p_stat.id_buku
                GROUP BY COALESCE(NULLIF(TRIM(b.penerbit), ''), 'Tidak Diketahui')
                ORDER BY total_dipinjam DESC, jumlah_judul DESC, penerbit ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Data untuk app/views/laporan/pengarang.php
    public function getLaporanPengarang(): array {
        $sql = "SELECT 
                    b.pengarang,
                    COUNT(b.id_buku) AS jumlah_judul,
                    COALESCE(SUM(b.stok), 0) AS total_stok,
                    COALESCE(SUM(p_stat.total_pinjam), 0) AS total_dipinjam,
                    COALESCE(SUM(p_stat.sedang_dipinjam), 0) AS sedang_dipinjam
                FROM buku b
                LEFT JOIN (
                    SELECT 
                        id_buku,
                        COUNT(id_pinjam) AS total_pinjam,
                        SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS sedang_dipinjam
                    FROM peminjaman
                    GROUP BY id_buku
                ) p_stat ON b.id_buku = p_stat.id_buku
                GROUP BY b.pengarang
                ORDER BY total_dipinjam DESC, jumlah_judul DESC, b.pengarang ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Data untuk app/views/laporan/transaksi-bulanan.php (12 bulan lengkap)
    public function getTransaksiBulanan(int $tahun): array {
        $sql = "SELECT 
                    MONTH(tgl_pinjam) AS bulan,
                    COUNT(id_pinjam) AS total_transaksi,
                    SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS masih_dipinjam,
                    SUM(CASE WHEN status = 'kembali' THEN 1 ELSE 0 END) AS sudah_kembali
                FROM peminjaman
                WHERE YEAR(tgl_pinjam) = :tahun
                GROUP BY MONTH(tgl_pinjam)
                ORDER BY bulan ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':tahun' => $tahun]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $mapBulan = [];
        foreach ($rows as $r) {
            $mapBulan[(int) $r['bulan']] = $r;
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $hasil = [];
        foreach ($namaBulan as $num => $nama) {
            $hasil[] = [
                'bulan_angka'     => $num,
                'nama_bulan'      => $nama,
                'total_transaksi' => isset($mapBulan[$num]) ? (int) $mapBulan[$num]['total_transaksi'] : 0,
                'masih_dipinjam'  => isset($mapBulan[$num]) ? (int) $mapBulan[$num]['masih_dipinjam'] : 0,
                'sudah_kembali'   => isset($mapBulan[$num]) ? (int) $mapBulan[$num]['sudah_kembali'] : 0,
            ];
        }

        return $hasil;
    }

    // Daftar tahun yang tersedia di tabel peminjaman untuk dropdown filter
    public function getDaftarTahun(): array {
        $sql = "SELECT DISTINCT YEAR(tgl_pinjam) AS tahun FROM peminjaman ORDER BY tahun DESC";
        $tahunList = $this->db->query($sql)->fetchAll(PDO::FETCH_COLUMN);

        if (empty($tahunList)) {
            return [(int) date('Y')];
        }
        return array_map('intval', $tahunList);
    }

    // Endpoint JSON untuk grafik dashboard.js
    public function getGrafikBukuTerpopuler(int $limit = 5): array {
        $sql = "SELECT b.judul, COUNT(p.id_pinjam) AS total_dipinjam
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
