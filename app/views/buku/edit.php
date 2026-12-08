
<div class="mb-4">
    <h2 class="fw-bold">Edit Buku</h2>
    <p class="text-muted">Perbarui informasi koleksi buku perpustakaan.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="/buku.php?action=update" method="POST">

            <input
                type="hidden"
                name="id_buku"
                value="<?= htmlspecialchars($dataBuku['id_buku']) ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">ID Buku</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?= htmlspecialchars($dataBuku['id_buku']) ?>"
                    disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    maxlength="100"
                    value="<?= htmlspecialchars($dataBuku['judul']) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Pengarang</label>
                <input
                    type="text"
                    name="pengarang"
                    class="form-control"
                    maxlength="50"
                    value="<?= htmlspecialchars($dataBuku['pengarang']) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Penerbit</label>
                <input
                    type="text"
                    name="penerbit"
                    class="form-control"
                    maxlength="50"
                    value="<?= htmlspecialchars($dataBuku['penerbit'] ?? '') ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tahun Terbit</label>
                    <input
                        type="number"
                        name="tahun_terbit"
                        class="form-control"
                        min="1"
                        value="<?= htmlspecialchars((string)($dataBuku['tahun_terbit'] ?? '')) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stok Buku</label>
                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        min="0"
                        value="<?= (int)$dataBuku['stok'] ?>"
                        required>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="/buku.php" class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
