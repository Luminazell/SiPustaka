
<div class="mb-4">
    <h2 class="fw-bold">Tambah Buku</h2>
    <p class="text-muted">Masukkan informasi buku baru ke dalam koleksi perpustakaan.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="/buku.php?action=store" method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold">ID Buku</label>
                <input
                    type="text"
                    name="id_buku"
                    class="form-control"
                    maxlength="4"
                    placeholder="Contoh: B008"
                    required>
                <small class="text-muted">Maksimal 4 karakter.</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    maxlength="100"
                    placeholder="Masukkan judul buku"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Pengarang</label>
                <input
                    type="text"
                    name="pengarang"
                    class="form-control"
                    maxlength="50"
                    placeholder="Masukkan nama pengarang"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Penerbit</label>
                <input
                    type="text"
                    name="penerbit"
                    class="form-control"
                    maxlength="50"
                    placeholder="Masukkan nama penerbit">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tahun Terbit</label>
                    <input
                        type="number"
                        name="tahun_terbit"
                        class="form-control"
                        min="1"
                        placeholder="Contoh: 2026">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stok Buku</label>
                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        min="0"
                        value="0"
                        required>
                </div>
            </div>

            <hr>

            <div class="d-flex gap-2 justify-content-end">
                <a href="/buku.php" class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Buku
                </button>
            </div>

        </form>
    </div>
</div>
