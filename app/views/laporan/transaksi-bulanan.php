
<?php
$daftarTahun  = $daftarTahun ?? [(int) date('Y')];
$tahunDipilih = $tahunDipilih ?? (int) date('Y');
$dataBulanan  = $dataBulanan ?? [];

$totalSetahun = 0;
$totalPinjam  = 0;
$totalKembali = 0;
?>

<style>
    .laporan-bulanan {
        width: 100%;
    }

    .laporan-bulanan .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .laporan-bulanan .report-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
    }

    .laporan-bulanan .report-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .laporan-bulanan .report-nav a {
        display: inline-block;
        padding: 9px 13px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        background: #e2e8f0;
        color: #334155;
    }

    .laporan-bulanan .report-nav a.active {
        background: #263b50;
        color: #fff;
    }

    .laporan-bulanan .btn-print {
        padding: 9px 15px;
        border: none;
        border-radius: 6px;
        background: #059669;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .laporan-bulanan .filter-box {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px;
        margin-bottom: 20px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .laporan-bulanan .filter-box select {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        background: #fff;
    }

    .laporan-bulanan .report-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .laporan-bulanan table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        background: #fff;
    }

    .laporan-bulanan th,
    .laporan-bulanan td {
        border: 1px solid #dce3e9;
        padding: 11px 10px;
        text-align: left;
    }

    .laporan-bulanan th {
        background: #263b50;
        color: #fff;
        font-weight: 600;
    }

    .laporan-bulanan tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .laporan-bulanan tfoot td {
        background: #e2e8f0;
        font-weight: 700;
    }

    .laporan-bulanan .kop-cetak,
    .laporan-bulanan .ttd-cetak {
        display: none;
    }

    @media print {
        .laporan-bulanan .no-print {
            display: none !important;
        }

        .laporan-bulanan .kop-cetak {
            display: block;
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .laporan-bulanan .ttd-cetak {
            display: block;
            margin-top: 36px;
            text-align: right;
        }

        .laporan-bulanan th {
            background: #e2e8f0 !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .sidebar,
        .topbar,
        .no-print {
            display: none !important;
        }

        .main-content {
            margin: 0 !important;
            width: 100% !important;
        }
    }
</style>

<div class="laporan-bulanan">

    <div class="kop-cetak">
        <h2>LAPORAN TRANSAKSI PEMINJAMAN BULANAN (TAHUN <?= (int) $tahunDipilih ?>)</h2>
        <p>
            Perpustakaan SiPustaka &bull;
            Dicetak pada: <?= date('d-m-Y H:i') ?> WIB
        </p>
    </div>

    <div class="report-header no-print">
        <h2>Laporan Transaksi Bulanan</h2>
        <button type="button" class="btn-print" onclick="window.print()">
            Cetak / PDF
        </button>
    </div>

    <div class="report-nav no-print">
        <a href="/laporan.php">Ringkasan & Sirkulasi</a>
        <a href="/laporan.php?page=buku-populer">Buku Populer</a>
        <a href="/laporan.php?page=penerbit">Laporan Penerbit</a>
        <a href="/laporan.php?page=pengarang">Laporan Pengarang</a>
        <a href="/laporan.php?page=transaksi-bulanan" class="active">
            Transaksi Bulanan
        </a>
    </div>

    <form method="GET" action="/laporan.php" class="filter-box no-print">
        <input type="hidden" name="page" value="transaksi-bulanan">

        <label for="tahun">
            <strong>Pilih Tahun:</strong>
        </label>

        <select name="tahun" id="tahun" onchange="this.form.submit()">
            <?php foreach ($daftarTahun as $thn): ?>
                <option
                    value="<?= (int) $thn ?>"
                    <?= (int) $thn === (int) $tahunDipilih ? 'selected' : '' ?>
                >
                    Tahun <?= (int) $thn ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <div class="report-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Bulan</th>
                    <th>Total Transaksi</th>
                    <th>Masih Dipinjam</th>
                    <th>Sudah Dikembalikan</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($dataBulanan)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Data transaksi pada tahun ini belum tersedia.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dataBulanan as $row): ?>
                        <?php
                        $totalSetahun += (int) $row['total_transaksi'];
                        $totalPinjam  += (int) $row['masih_dipinjam'];
                        $totalKembali += (int) $row['sudah_kembali'];
                        ?>

                        <tr>
                            <td><?= (int) $row['bulan_angka'] ?></td>
                            <td>
                                <?= htmlspecialchars($row['nama_bulan'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td>
                                <strong><?= (int) $row['total_transaksi'] ?> transaksi</strong>
                            </td>
                            <td><?= (int) $row['masih_dipinjam'] ?> buku</td>
                            <td><?= (int) $row['sudah_kembali'] ?> buku</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="2">
                        Total Keseluruhan Tahun <?= (int) $tahunDipilih ?>
                    </td>
                    <td><?= $totalSetahun ?> transaksi</td>
                    <td><?= $totalPinjam ?> buku</td>
                    <td><?= $totalKembali ?> buku</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="ttd-cetak">
        <p>Petugas Perpustakaan,</p>
        <br><br><br>
        <p>( _______________________ )</p>
    </div>

</div>
