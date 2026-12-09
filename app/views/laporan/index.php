
<?php
$tglAwal   = $tglAwal ?? '';
$tglAkhir  = $tglAkhir ?? '';
$status    = $status ?? 'semua';
$sirkulasi = $sirkulasi ?? [];

$ringkasan = $ringkasan ?? [
    'total_judul_buku' => 0,
    'total_stok_tersedia' => 0,
    'total_anggota' => 0,
    'total_transaksi' => 0,
    'total_dipinjam' => 0
];
?>

<style>
    .report-page {
        width: 100%;
    }

    .report-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .report-heading h2 {
        font-size: 22px;
        font-weight: 700;
        margin: 0;
    }

    .report-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
    }

    .report-nav a {
        padding: 9px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
    }

    .report-nav a.active {
        background: #263b50;
        color: #fff;
    }

    .report-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .report-summary-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,.03);
    }

    .report-summary-card small {
        display: block;
        color: #64748b;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .report-summary-card strong {
        font-size: 25px;
        font-weight: 700;
        color: #263b50;
    }

    .report-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 14px;
        padding: 18px;
        margin-bottom: 24px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .report-filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .report-filter-group label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
    }

    .report-filter-group input,
    .report-filter-group select {
        min-width: 150px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 13px;
    }

    .report-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        overflow: hidden;
    }

    .report-section h3 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .report-table th,
    .report-table td {
        padding: 12px;
        border: 1px solid #e2e8f0;
        text-align: left;
    }

    .report-table th {
        background: #263b50;
        color: #fff;
        font-weight: 600;
    }

    .report-table tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .report-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .report-badge-pinjam {
        background: #fef3c7;
        color: #92400e;
    }

    .report-badge-kembali {
        background: #dcfce7;
        color: #166534;
    }

    .report-print-header,
    .report-signature {
        display: none;
    }

    @media (max-width: 768px) {
        .report-section {
            padding: 12px;
        }

        .report-table {
            min-width: 750px;
        }
    }

    @media print {
        .sidebar,
        .topbar,
        .no-print {
            display: none !important;
        }

        .main-content {
            margin: 0 !important;
            width: 100% !important;
        }

        .page-content {
            padding: 0 !important;
        }

        .report-print-header {
            display: block;
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .report-signature {
            display: block;
            text-align: right;
            margin-top: 40px;
        }

        .report-section {
            box-shadow: none;
            border: none;
        }

        .report-table th {
            background: #e2e8f0 !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="report-page">

    <div class="report-print-header">
        <h2>LAPORAN SIRKULASI PERPUSTAKAAN SIPUSTAKA</h2>
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <div class="report-heading no-print">
        <h2>Pusat Laporan SiPustaka</h2>

        <button
            type="button"
            class="btn btn-success btn-sm"
            onclick="window.print()">
            Cetak / PDF
        </button>
    </div>

    <div class="report-nav no-print">
        <a href="/laporan.php" class="active">Ringkasan & Sirkulasi</a>
        <a href="/laporan.php?page=buku-populer">Buku Populer</a>
        <a href="/laporan.php?page=penerbit">Laporan Penerbit</a>
        <a href="/laporan.php?page=pengarang">Laporan Pengarang</a>
        <a href="/laporan.php?page=transaksi-bulanan">Transaksi Bulanan</a>
    </div>

    <div class="report-summary no-print">

        <div class="report-summary-card">
            <small>Judul / Total Stok Buku</small>
            <strong>
                <?= (int) $ringkasan['total_judul_buku'] ?>
                /
                <?= (int) $ringkasan['total_stok_tersedia'] ?>
            </strong>
        </div>

        <div class="report-summary-card">
            <small>Total Anggota</small>
            <strong><?= (int) $ringkasan['total_anggota'] ?></strong>
        </div>

        <div class="report-summary-card">
            <small>Total Transaksi</small>
            <strong><?= (int) $ringkasan['total_transaksi'] ?></strong>
        </div>

        <div class="report-summary-card">
            <small>Sedang Dipinjam</small>
            <strong><?= (int) $ringkasan['total_dipinjam'] ?></strong>
        </div>

    </div>

    <form method="GET" action="/laporan.php" class="report-filter no-print">

        <div class="report-filter-group">
            <label>Dari Tanggal</label>
            <input
                type="date"
                name="tgl_awal"
                value="<?= htmlspecialchars($tglAwal, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="report-filter-group">
            <label>Sampai Tanggal</label>
            <input
                type="date"
                name="tgl_akhir"
                value="<?= htmlspecialchars($tglAkhir, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="report-filter-group">
            <label>Status</label>
            <select name="status">
                <option value="semua" <?= $status === 'semua' ? 'selected' : '' ?>>
                    Semua Status
                </option>

                <option value="dipinjam" <?= $status === 'dipinjam' ? 'selected' : '' ?>>
                    Dipinjam
                </option>

                <option value="kembali" <?= $status === 'kembali' ? 'selected' : '' ?>>
                    Kembali
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-sm">
            Filter
        </button>

        <a href="/laporan.php" class="btn btn-secondary btn-sm">
            Reset
        </a>

    </form>

    <div class="report-section">

        <h3>Data Sirkulasi Peminjaman</h3>

        <div class="table-responsive">
            <table class="report-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pinjam</th>
                        <th>Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Lama</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($sirkulasi)): ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                Tidak ada data peminjaman.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($sirkulasi as $i => $row): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    #<?= (int) $row['id_pinjam'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row['id_anggota'] . ' - ' . $row['nama_anggota'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row['judul_buku'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['tgl_pinjam'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= !empty($row['tgl_kembali'])
                                        ? htmlspecialchars($row['tgl_kembali'], ENT_QUOTES, 'UTF-8')
                                        : '-' ?>
                                </td>

                                <td>
                                    <?= (int) $row['lama_pinjam'] ?> hari
                                </td>

                                <td>
                                    <span class="report-badge <?= $row['status'] === 'dipinjam'
                                        ? 'report-badge-pinjam'
                                        : 'report-badge-kembali' ?>">

                                        <?= ucfirst(htmlspecialchars(
                                            $row['status'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        )) ?>

                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

    <div class="report-signature">
        <p>Petugas Perpustakaan,</p>
        <br><br><br>
        <p>( _______________________ )</p>
    </div>

</div>
