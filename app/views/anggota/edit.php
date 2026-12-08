
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Edit Anggota</h3>
        <p class="text-muted mb-0">Perbarui informasi anggota perpustakaan.</p>
    </div>
    <a href="/anggota.php" class="btn btn-outline-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="/anggota.php?action=update" method="POST">

            <input
                type="hidden"
                name="id_anggota"
                value="<?= htmlspecialchars($anggota['id_anggota']) ?>"
            >

            <div class="mb-3">
                <label class="form-label">ID Anggota</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?= htmlspecialchars($anggota['id_anggota']) ?>"
                    disabled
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
                    value="<?= htmlspecialchars($anggota['nama']) ?>"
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
                ><?= htmlspecialchars($anggota['alamat'] ?? '') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="tgl_daftar" class="form-label">Tanggal Daftar</label>
                <input
                    type="date"
                    class="form-control"
                    id="tgl_daftar"
                    name="tgl_daftar"
                    value="<?= htmlspecialchars($anggota['tgl_daftar']) ?>"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="/anggota.php" class="btn btn-light">
                Batal
            </a>

        </form>
    </div>
</div>
