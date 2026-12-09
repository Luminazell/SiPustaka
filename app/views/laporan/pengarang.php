
<?php $dataPengarang = $dataPengarang ?? []; ?>

<style>
    .laporan-pengarang {
        width: 100%;
    }

    .laporan-pengarang .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .laporan-pengarang .report-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
    }

    .laporan-pengarang .report-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .laporan-pengarang .report-nav a {
        display: inline-block;
        padding: 9px 13px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        background: #e2e8f0;
        color: #334155;
    }

    .laporan-pengarang .report-nav a.active {
        background: #263b50;
        color: #fff;
    }

    .laporan-pengarang .btn-print {
        padding: 9px 15px;
        border: none;
        border-radius: 6px;
        background: #059669;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .laporan-pengarang .report-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .laporan-pengarang table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        background: #fff;
    }

    .laporan-pengarang th,
    .laporan-pengarang td {
        border: 1px solid #dce3e9;
        padding: 11px 10px;
        text-align: left;
    }

    .laporan-pengarang th {
        background: #263b50;
        color: #fff;
        font-weight: 600;
    }

    .laporan-pengarang tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .laporan-pengarang .kop-cetak,
    .laporan-pengarang .ttd-cetak {
        display: none;
    }

    @media print {
        .laporan-pengarang .no-print {
            display: none !important;
        }

        .laporan-pengarang .kop-cetak {
            display: block;
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .laporan-pengarang .ttd-cetak {
            display: block;
            margin-top: 36px;
            text-align: right;
        }

        .laporan-pengarang th {
            background: #e2e8f0 !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .laporan-pengarang table {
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

<div class="laporan-pengarang">

    <div class="kop-cetak">
        <h2>LAPORAN KOLEKSI BERDASARKAN PENGARANG - SIPUSTAKA</h2>
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <div class="report-header no-print">
        <h2>Laporan Berdasarkan Pengarang</h2>
        <button type="button" class="btn-print" onclick="window.print()">
            Cetak / PDF
        </button>
    </div>

    <div class="report-nav no-print">
        <a href="/laporan.php">Ringkasan & Sirkulasi</a>
        <a href="/laporan.php?page=buku-populer">Buku Populer</a>
        <a href="/laporan.php?page=penerbit">Laporan Penerbit</a>
        <a href="/laporan.php?page=pengarang" class="active">Laporan Pengarang</a>
        <a href="/laporan.php?page=transaksi-bulanan">Transaksi Bulanan</a>
    </div>

    <div class="report-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengarang</th>
                    <th>Jumlah Judul Buku</th>
                    <th>Total Stok Tersedia</th>
                    <th>Sedang Dipinjam</th>
                    <th>Total Riwayat Peminjaman</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($dataPengarang)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Data pengarang belum tersedia.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($dataPengarang as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['pengarang'], ENT_QUOTES, 'UTF-8') ?></strong>
                            </td>
                            <td><?= (int) $row['jumlah_judul'] ?> judul</td>
                            <td><?= (int) $row['total_stok'] ?> eksemplar</td>
                            <td><?= (int) $row['sedang_dipinjam'] ?> buku</td>
                            <td><?= (int) $row['total_dipinjam'] ?> kali</td>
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
