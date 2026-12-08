
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Tambah Peminjaman</h3>
        <p class="text-muted mb-0">
            Catat transaksi peminjaman buku anggota.
        </p>
    </div>

    <a href="/sirkulasi.php" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<?php if (isset($_GET['error'])): ?>
    <?php
    $errorMessages = [
        'invalid' => 'Data peminjaman belum lengkap atau tidak valid.',
        'out_of_stock' => 'Stok buku tidak tersedia. Silakan pilih buku lain.',
        'invalid_reference' => 'Anggota atau buku yang dipilih tidak ditemukan.',
        'failed' => 'Terjadi kesalahan saat menyimpan peminjaman.'
    ];

    $error = $_GET['error'];
    ?>

    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($errorMessages[$error] ?? 'Terjadi kesalahan.') ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Close"
        ></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="/sirkulasi.php?action=store" method="POST">

            <div class="mb-3">
                <label for="id_anggota" class="form-label">
                    Pilih Anggota
                </label>

                <select
                    class="form-select"
                    id="id_anggota"
                    name="id_anggota"
                    required
                >
                    <option value="">-- Pilih Anggota --</option>

                    <?php foreach ($daftarAnggota as $anggota): ?>
                        <option value="<?= htmlspecialchars($anggota['id_anggota']) ?>">
                            <?= htmlspecialchars($anggota['id_anggota']) ?>
                            - <?= htmlspecialchars($anggota['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="id_buku" class="form-label">
                    Pilih Buku
                </label>

                <select
                    class="form-select"
                    id="id_buku"
                    name="id_buku"
                    required
                >
                    <option value="">-- Pilih Buku --</option>

                    <?php foreach ($daftarBuku as $buku): ?>
                        <option value="<?= htmlspecialchars($buku['id_buku']) ?>">
                            <?= htmlspecialchars($buku['id_buku']) ?>
                            - <?= htmlspecialchars($buku['judul']) ?>
                            (Total: <?= (int)$buku['stok'] ?>
                            | Tersedia: <?= (int)$buku['tersedia'] ?>
                            | Dipinjam: <?= (int)$buku['total_dipinjam'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if (empty($daftarBuku)): ?>
                    <small class="text-danger">
                        Tidak ada buku dengan stok tersedia.
                    </small>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="tgl_pinjam" class="form-label">
                    Tanggal Peminjaman
                </label>

                <input
                    type="date"
                    class="form-control"
                    id="tgl_pinjam"
                    name="tgl_pinjam"
                    value="<?= date('Y-m-d') ?>"
                    max="<?= date('Y-m-d') ?>"
                    required
                >
            </div>

            <button
                type="submit"
                class="btn btn-primary"
                <?= empty($daftarAnggota) || empty($daftarBuku) ? 'disabled' : '' ?>
            >
                Simpan Peminjaman
            </button>

            <a href="/sirkulasi.php" class="btn btn-light">
                Batal
            </a>

        </form>

    </div>
</div>
