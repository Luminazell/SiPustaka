
<?php
$totalBuku = count($daftarBuku);
$keyword = $keyword ?? '';
$totalStok = array_sum(array_column($daftarBuku, 'stok'));
$totalTersedia = array_sum(array_column($daftarBuku, 'tersedia'));
$totalDipinjam = array_sum(array_column($daftarBuku, 'sedang_dipinjam'));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Data Buku</h2>
        <p class="text-muted mb-0">
            Kelola seluruh koleksi buku perpustakaan.
        </p>
    </div>

    <a href="/buku.php?action=create" class="btn btn-primary">
        + Tambah Buku
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
    <?php
    $messages = [
        'created' => 'Buku berhasil ditambahkan.',
        'updated' => 'Data buku berhasil diperbarui.',
        'deleted' => 'Buku berhasil dihapus.'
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
        'invalid' => 'Data buku tidak valid. Periksa kembali input.',
        'duplicate' => 'ID buku sudah digunakan. Gunakan ID lain.',
        'has_loans' => 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.',
        'failed' => 'Terjadi kesalahan saat memproses data buku.'
    ];

    $error = $_GET['error'];
    ?>

    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($errorMessages[$error] ?? 'Terjadi kesalahan.') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Total Judul Buku</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalBuku) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Total Stok</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalStok) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Buku Tersedia</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalTersedia) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Sedang Dipinjam</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalDipinjam) ?>
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Daftar Koleksi Buku</h5>
    </div>

    <div class="card-body">

        <!-- Form Pencarian -->
        <form action="/buku.php" method="GET" class="mb-4">
            <div class="input-group">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Cari judul, pengarang, atau penerbit buku..."
                    value="<?= htmlspecialchars($keyword) ?>"
                >

                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                <?php if ($keyword !== ''): ?>
                    <a href="/buku.php" class="btn btn-outline-secondary">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($keyword !== ''): ?>
            <p class="text-muted small mb-3">
                Hasil pencarian untuk:
                <strong><?= htmlspecialchars($keyword) ?></strong>
                (<?= $totalBuku ?> buku ditemukan)
            </p>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>ID Buku</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Total</th>
                        <th>Tersedia</th>
                        <th>Dipinjam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarBuku)): ?>
                        <?php foreach ($daftarBuku as $index => $buku): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="badge bg-secondary">
                                        <?= htmlspecialchars($buku['id_buku']) ?>
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($buku['judul']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($buku['pengarang']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($buku['penerbit'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string)($buku['tahun_terbit'] ?? '-')) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= number_format((int)$buku['stok']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        <?= number_format((int)$buku['tersedia']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <?= number_format((int)$buku['dipinjam']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a
                                            href="/buku.php?action=edit&id=<?= urlencode($buku['id_buku']) ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="/buku.php?action=delete"
                                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                            <input
                                                type="hidden"
                                                name="id_buku"
                                                value="<?= htmlspecialchars($buku['id_buku']) ?>">

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <?php if ($keyword !== ''): ?>
                                    Buku dengan kata kunci tersebut tidak ditemukan.
                                <?php else: ?>
                                    Belum ada data buku.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
