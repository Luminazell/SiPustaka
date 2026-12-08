<?php $dataBuku = $dataBuku ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Populer - SiPustaka</title>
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
        <h2>LAPORAN BUKU TERPOPULER - SIPUSTAKA</h2>
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <div class="top-bar no-print">
        <h2>Laporan Buku Populer</h2>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / PDF</button>
    </div>

    <div class="nav-laporan no-print">
        <a href="laporan.php" class="nav-link">Ringkasan & Sirkulasi</a>
        <a href="laporan.php?page=buku-populer" class="nav-link active">Buku Populer</a>
        <a href="laporan.php?page=penerbit" class="nav-link">Laporan Penerbit</a>
        <a href="laporan.php?page=pengarang" class="nav-link">Laporan Pengarang</a>
        <a href="laporan.php?page=transaksi-bulanan" class="nav-link">Transaksi Bulanan</a>
    </div>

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
                <tr><td colspan="7" style="text-align:center;">Data buku belum tersedia.</td></tr>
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

    <div class="ttd-cetak">
        <p>Petugas Perpustakaan,</p><br><br><br>
        <p>( _______________________ )</p>
    </div>
</div>
</body>
</html>
