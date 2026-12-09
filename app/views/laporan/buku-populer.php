
<?php $dataBuku = $dataBuku ?? []; ?>

<style>
    .laporan-buku-populer {
        width: 100%;
    }

    .laporan-buku-populer .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .laporan-buku-populer .report-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
    }

    .laporan-buku-populer .report-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .laporan-buku-populer .report-nav a {
        display: inline-block;
        padding: 9px 13px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        background: #e2e8f0;
        color: #334155;
    }

    .laporan-buku-populer .report-nav a.active {
        background: #263b50;
        color: #fff;
    }

    .laporan-buku-populer .btn-print {
        padding: 9px 15px;
        border: none;
        border-radius: 6px;
        background: #059669;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .laporan-buku-populer .report-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .laporan-buku-populer table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        background: #fff;
    }

    .laporan-buku-populer th,
    .laporan-buku-populer td {
        border: 1px solid #dce3e9;
        padding: 11px 10px;
        text-align: left;
    }

    .laporan-buku-populer th {
        background: #263b50;
        color: #fff;
        font-weight: 600;
    }

    .laporan-buku-populer tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .laporan-buku-populer .kop-cetak,
    .laporan-buku-populer .ttd-cetak {
        display: none;
    }

    @media print {
        .laporan-buku-populer .no-print {
            display: none !important;
        }

        .laporan-buku-populer .kop-cetak {
            display: block;
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .laporan-buku-populer .ttd-cetak {
            display: block;
            margin-top: 36px;
            text-align: right;
        }

        .laporan-buku-populer th {
            background: #e2e8f0 !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .laporan-buku-populer table {
            font-size: 11px;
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

<div class="laporan-buku-populer">

    <div class="kop-cetak">
        <h2>LAPORAN BUKU TERPOPULER - SIPUSTAKA</h2>
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <div class="report-header no-print">
        <h2>Laporan Buku Populer</h2>
        <button type="button" class="btn-print" onclick="window.print()">
            Cetak / PDF
        </button>
    </div>

    <div class="report-nav no-print">
        <a href="/laporan.php">Ringkasan & Sirkulasi</a>
        <a href="/laporan.php?page=buku-populer" class="active">Buku Populer</a>
        <a href="/laporan.php?page=penerbit">Laporan Penerbit</a>
        <a href="/laporan.php?page=pengarang">Laporan Pengarang</a>
        <a href="/laporan.php?page=transaksi-bulanan">Transaksi Bulanan</a>
    </div>

    <div class="report-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>ID Buku</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Stok Tersedia</th>
                    <th>Total Dipinjam</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($dataBuku)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Data buku belum tersedia.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dataBuku as $i => $row): ?>
                        <tr>
                            <td><strong>#<?= $i + 1 ?></strong></td>
                            <td><?= htmlspecialchars($row['id_buku'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['pengarang'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['penerbit'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $row['stok'] ?></td>
                            <td><strong><?= (int) $row['total_dipinjam'] ?> kali</strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="ttd-cetak">
        <p>Petugas Perpustakaan,</p>
        <br><br><br>
        <p>( _______________________ )</p>
    </div>

</div>
