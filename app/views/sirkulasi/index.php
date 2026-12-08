
<?php
$totalPeminjaman = count($daftarPeminjaman);
$totalAktif = count($daftarAktif);
$totalTerlambat = count($daftarTerlambat);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Sirkulasi Peminjaman</h2>
        <p class="text-muted mb-0">
            Kelola transaksi peminjaman dan pengembalian buku.
        </p>
    </div>

    <a href="/sirkulasi.php?action=create" class="btn btn-primary">
        + Tambah Peminjaman
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
    <?php
    $messages = [
        'created' => 'Peminjaman berhasil dicatat.',
        'returned' => 'Buku berhasil dikembalikan.'
    ];
    ?>

    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($messages[$_GET['success']] ?? 'Operasi berhasil.') ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <?php
    $errorMessages = [
        'invalid' => 'Data pengembalian tidak valid.',
        'not_returnable' => 'Peminjaman tidak ditemukan atau buku sudah dikembalikan.',
        'failed' => 'Terjadi kesalahan saat memproses transaksi.',
    ];

    $error = $_GET['error'];
    ?>

    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($errorMessages[$error] ?? 'Transaksi gagal. Silakan coba kembali.') ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Peminjaman</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalPeminjaman) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Peminjaman Aktif</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalAktif) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Terlambat</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalTerlambat) ?>
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Peminjaman Aktif -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Peminjaman Aktif</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID Pinjam</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarAktif)): ?>
                        <?php foreach ($daftarAktif as $pinjam): ?>
                            <tr>
                                <td><?= (int)$pinjam['id_pinjam'] ?></td>
                                <td><?= htmlspecialchars($pinjam['nama_anggota']) ?></td>
                                <td><?= htmlspecialchars($pinjam['judul_buku']) ?></td>
                                <td><?= htmlspecialchars($pinjam['tgl_pinjam']) ?></td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        Dipinjam
                                    </span>
                                </td>
                                <td>
                                    <form
                                        method="POST"
                                        action="/sirkulasi.php?action=return"
                                        onsubmit="return confirm('Proses pengembalian buku ini?')">

                                        <input
                                            type="hidden"
                                            name="id_pinjam"
                                            value="<?= (int)$pinjam['id_pinjam'] ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-success">
                                            Kembalikan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada peminjaman aktif.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Daftar Keterlambatan -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Daftar Keterlambatan</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID Pinjam</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Hari Terlambat</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarTerlambat)): ?>
                        <?php foreach ($daftarTerlambat as $pinjam): ?>
                            <tr>
                                <td><?= (int)$pinjam['id_pinjam'] ?></td>
                                <td><?= htmlspecialchars($pinjam['nama_anggota']) ?></td>
                                <td><?= htmlspecialchars($pinjam['judul_buku']) ?></td>
                                <td><?= htmlspecialchars($pinjam['tgl_pinjam']) ?></td>
                                <td>
                                    <span class="badge bg-danger">
                                        <?= (int)$pinjam['hari_terlambat'] ?> hari
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada peminjaman terlambat.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Seluruh Riwayat Peminjaman -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Riwayat Peminjaman</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID Pinjam</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarPeminjaman)): ?>
                        <?php foreach ($daftarPeminjaman as $pinjam): ?>
                            <tr>
                                <td><?= (int)$pinjam['id_pinjam'] ?></td>
                                <td><?= htmlspecialchars($pinjam['nama_anggota']) ?></td>
                                <td><?= htmlspecialchars($pinjam['judul_buku']) ?></td>
                                <td><?= htmlspecialchars($pinjam['tgl_pinjam']) ?></td>
                                <td>
                                    <?= htmlspecialchars($pinjam['tgl_kembali'] ?? '-') ?>
                                </td>
                                <td>
                                    <?php if ($pinjam['status'] === 'dipinjam'): ?>
                                        <span class="badge bg-warning text-dark">
                                            Dipinjam
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            Kembali
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada riwayat peminjaman.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
