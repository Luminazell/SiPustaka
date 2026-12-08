
<?php

require_once __DIR__ . '/../app/helpers/auth.php';

requireLogin();
require_once __DIR__ . '/../config/database.php';

// Mengambil jumlah data dari database
$totalBuku = $pdo->query(
    "SELECT COUNT(*) FROM buku"
)->fetchColumn();

$totalStok = $pdo->query(
    "SELECT COALESCE(SUM(stok), 0) FROM buku"
)->fetchColumn();

$totalAnggota = $pdo->query(
    "SELECT COUNT(*) FROM anggota"
)->fetchColumn();

$totalDipinjam = $pdo->query(
    "SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'"
)->fetchColumn();

// Mengambil 5 transaksi peminjaman terbaru
$queryTerbaru = $pdo->query("
    SELECT
        p.id_pinjam,
        a.nama AS nama_anggota,
        b.judul AS judul_buku,
        p.tgl_pinjam,
        p.status
    FROM peminjaman p
    INNER JOIN anggota a ON p.id_anggota = a.id_anggota
    INNER JOIN buku b ON p.id_buku = b.id_buku
    ORDER BY p.id_pinjam DESC
    LIMIT 5
");

$transaksiTerbaru = $queryTerbaru->fetchAll();

// Pengaturan halaman
$title = 'Dashboard | SiPustaka';
$pageHeading = 'Dashboard';

// Menyiapkan isi halaman
ob_start();
?>

<div class="dashboard-welcome">
    <div>
        <h2>Selamat Datang di SiPustaka!</h2>
        <p>Pantau aktivitas dan informasi perpustakaan kampus melalui dashboard ini.</p>
    </div>
    <div class="current-date"></div>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="card-icon icon-blue">▤</div>
                <p class="card-label">Total Judul Buku</p>
                <h3><?= number_format((int)$totalBuku, 0, ',', '.') ?></h3>
                <small>Koleksi buku terdaftar</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="card-icon icon-green">▣</div>
                <p class="card-label">Total Stok Buku</p>
                <h3><?= number_format((int)$totalStok, 0, ',', '.') ?></h3>
                <small>Jumlah seluruh stok buku</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="card-icon icon-orange">♙</div>
                <p class="card-label">Total Anggota</p>
                <h3><?= number_format((int)$totalAnggota, 0, ',', '.') ?></h3>
                <small>Anggota terdaftar</small>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <div class="card-icon icon-purple">⇄</div>
                <p class="card-label">Sedang Dipinjam</p>
                <h3><?= number_format((int)$totalDipinjam, 0, ',', '.') ?></h3>
                <small>Transaksi belum dikembalikan</small>
            </div>
        </div>
    </div>

</div>

<div class="card dashboard-table-card">
    <div class="card-header">
        <div>
            <h5>Transaksi Terbaru</h5>
            <p>Daftar lima transaksi peminjaman terakhir.</p>
        </div>
        <a href="/sirkulasi.php" class="btn btn-outline-primary btn-sm">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($transaksiTerbaru) > 0): ?>

                    <?php foreach ($transaksiTerbaru as $transaksi): ?>
                        <tr>
                            <td>#<?= htmlspecialchars((string)$transaksi['id_pinjam']) ?></td>

                            <td>
                                <?= htmlspecialchars($transaksi['nama_anggota']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($transaksi['judul_buku']) ?>
                            </td>

                            <td>
                                <?= date('d-m-Y', strtotime($transaksi['tgl_pinjam'])) ?>
                            </td>

                            <td>
                                <?php if ($transaksi['status'] === 'dipinjam'): ?>
                                    <span class="status-badge status-borrowed">
                                        Dipinjam
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge status-returned">
                                        Dikembalikan
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            Belum ada transaksi peminjaman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();

require_once __DIR__ . '/../app/views/layouts/main.php';
?>
