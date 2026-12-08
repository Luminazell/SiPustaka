
<?php if (isset($_GET['error'])): ?>
    <?php
    $errorMessages = [
        'duplicate' => 'ID anggota sudah terdaftar. Gunakan ID lain.',
        'invalid' => 'Data anggota tidak valid.',
        'failed' => 'Gagal menambahkan data anggota.'
    ];
    ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($errorMessages[$_GET['error']] ?? 'Terjadi kesalahan.') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="/anggota.php?action=store" method="POST">

            <div class="mb-3">
                <label for="id_anggota" class="form-label">ID Anggota</label>
                <input
                    type="text"
                    class="form-control"
                    id="id_anggota"
                    name="id_anggota"
                    maxlength="4"
                    placeholder="Contoh: A007"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Anggota</label>
                <input
                    type="text"
                    class="form-control"
                    id="nama"
                    name="nama"
                    maxlength="50"
                    placeholder="Masukkan nama anggota"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea
                    class="form-control"
                    id="alamat"
                    name="alamat"
                    rows="3"
                    maxlength="100"
                    placeholder="Masukkan alamat anggota"
                ></textarea>
            </div>

            <div class="mb-4">
                <label for="tgl_daftar" class="form-label">Tanggal Daftar</label>
                <input
                    type="date"
                    class="form-control"
                    id="tgl_daftar"
                    name="tgl_daftar"
                    value="<?= htmlspecialchars($tanggalHariIni) ?>"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Anggota
            </button>

            <a href="/anggota.php" class="btn btn-light">
                Batal
            </a>

        </form>
    </div>
</div>
