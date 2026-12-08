
<?php
$totalAnggota = count($daftarAnggota);
$filter = $filter ?? 'all';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1">Data Anggota</h2>
        <p class="text-muted mb-0">
            Kelola seluruh data anggota perpustakaan.
        </p>
    </div>

    <a href="/anggota.php?action=create" class="btn btn-primary">
        + Tambah Anggota
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        $messages = [
            'created' => 'Anggota berhasil ditambahkan.',
            'updated' => 'Data anggota berhasil diperbarui.',
            'deleted' => 'Anggota berhasil dihapus.'
        ];

        echo htmlspecialchars(
            $messages[$_GET['success']] ?? 'Operasi berhasil.'
        );
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <?php
    $errorMessages = [
        'invalid' => 'Data anggota tidak valid.',
        'has_loans' => 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.',
        'failed' => 'Terjadi kesalahan saat memproses data anggota.'
    ];
    ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($errorMessages[$_GET['error']] ?? 'Terjadi kesalahan.') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Jumlah Hasil Filter</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format($totalAnggota) ?>
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-bold mb-3">Filter Anggota</h6>

        <div class="d-flex flex-wrap gap-2">
            <a href="/anggota.php"
               class="btn <?= $filter === 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">
                Semua Anggota
            </a>

            <a href="/anggota.php?filter=never"
               class="btn <?= $filter === 'never' ? 'btn-primary' : 'btn-outline-primary' ?>">
                Belum Pernah Meminjam
            </a>

            <a href="/anggota.php?filter=active"
               class="btn <?= $filter === 'active' ? 'btn-primary' : 'btn-outline-primary' ?>">
                Pernah Meminjam
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Daftar Anggota</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>ID Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Alamat</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarAnggota)): ?>
                        <?php foreach ($daftarAnggota as $index => $anggota): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="badge bg-secondary">
                                        <?= htmlspecialchars($anggota['id_anggota']) ?>
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($anggota['nama']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($anggota['alamat'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($anggota['tgl_daftar']) ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a
                                            href="/anggota.php?action=edit&id=<?= urlencode($anggota['id_anggota']) ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="/anggota.php?action=delete"
                                            onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">

                                            <input
                                                type="hidden"
                                                name="id_anggota"
                                                value="<?= htmlspecialchars($anggota['id_anggota']) ?>">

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
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada anggota pada kategori ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
