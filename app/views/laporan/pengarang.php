<?php $dataPengarang = $dataPengarang ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Berdasarkan Pengarang - SiPustaka</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; padding: 24px; background: #f1f5f9; color: #1e293b; }
        .container { max-width: 1140px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .top-bar h2 { margin: 0; }
        .nav-laporan { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0; }
        .nav-link { padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600; background: #e2e8f0; color: #334155; }
        .nav-link.active { background: #2563eb; color: #fff; }
        .btn-print { padding: 8px 15px; border-radius: 6px; font-size: 14px; font-weight: 600; border: none; cursor: pointer; background: #059669; color: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; }
        th { background: #1e293b; color: #fff; }
        tr:nth-child(even) { background: #f8fafc; }
        .kop-cetak, .ttd-cetak { display: none; }
        @media print {
            body { background: #fff; padding: 0; }
            .container { box-shadow: none; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
            .kop-cetak { display: block; text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
            .ttd-cetak { display: block; margin-top: 36px; text-align: right; }
            th { background: #e2e8f0 !important; color: #000 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="kop-cetak">
        <h2>LAPORAN KOLEKSI BERDASARKAN PENGARANG - SIPUSTAKA</h2>
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <div class="top-bar no-print">
        <h2>Laporan Berdasarkan Pengarang</h2>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / PDF</button>
    </div>

    <div class="nav-laporan no-print">
        <a href="laporan.php" class="nav-link">Ringkasan & Sirkulasi</a>
        <a href="laporan.php?page=buku-populer" class="nav-link">Buku Populer</a>
        <a href="laporan.php?page=penerbit" class="nav-link">Laporan Penerbit</a>
        <a href="laporan.php?page=pengarang" class="nav-link active">Laporan Pengarang</a>
        <a href="laporan.php?page=transaksi-bulanan" class="nav-link">Transaksi Bulanan</a>
    </div>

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
                <tr><td colspan="6" style="text-align:center;">Data pengarang belum tersedia.</td></tr>
            <?php else: ?>
                <?php foreach ($dataPengarang as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= htmlspecialchars($row['pengarang'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td><?= (int) $row['jumlah_judul'] ?> judul</td>
                        <td><?= (int) $row['total_stok'] ?> eksemplar</td>
                        <td><?= (int) $row['sedang_dipinjam'] ?> buku</td>
                        <td><?= (int) $row['total_dipinjam'] ?> kali</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="ttd-cetak">
        <p>Petugas Perpustakaan,</p><br><br><br>
        <p>( _______________________ )</p>
    </div>
</div>
</body>
</html>
