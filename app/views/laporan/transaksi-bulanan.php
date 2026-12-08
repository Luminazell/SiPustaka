<?php
$daftarTahun  = $daftarTahun ?? [(int) date('Y')];
$tahunDipilih = $tahunDipilih ?? (int) date('Y');
$dataBulanan  = $dataBulanan ?? [];

$totalSetahun = 0;
$totalPinjam  = 0;
$totalKembali = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Bulanan - SiPustaka</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; padding: 24px; background: #f1f5f9; color: #1e293b; }
        .container { max-width: 1140px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .top-bar h2 { margin: 0; }
        .nav-laporan { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0; }
        .nav-link { padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600; background: #e2e8f0; color: #334155; }
        .nav-link.active { background: #2563eb; color: #fff; }
        .filter-box { display: flex; gap: 10px; align-items: center; background: #f8fafc; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        select { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .btn-print { padding: 8px 15px; border-radius: 6px; font-size: 14px; font-weight: 600; border: none; cursor: pointer; background: #059669; color: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; }
        th { background: #1e293b; color: #fff; }
        tr:nth-child(even) { background: #f8fafc; }
        tfoot td { background: #e2e8f0; font-weight: bold; }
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
        <h2>LAPORAN TRANSAKSI PEMINJAMAN BULANAN (TAHUN <?= (int) $tahunDipilih ?>)</h2>
        <p>Perpustakaan SiPustaka &bull; Dicetak pada: <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <div class="top-bar no-print">
        <h2>Laporan Transaksi Bulanan</h2>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / PDF</button>
    </div>

    <div class="nav-laporan no-print">
        <a href="laporan.php" class="nav-link">Ringkasan & Sirkulasi</a>
        <a href="laporan.php?page=buku-populer" class="nav-link">Buku Populer</a>
        <a href="laporan.php?page=penerbit" class="nav-link">Laporan Penerbit</a>
        <a href="laporan.php?page=pengarang" class="nav-link">Laporan Pengarang</a>
        <a href="laporan.php?page=transaksi-bulanan" class="nav-link active">Transaksi Bulanan</a>
    </div>

    <form method="GET" action="laporan.php" class="filter-box no-print">
        <input type="hidden" name="page" value="transaksi-bulanan">
        <label for="tahun"><strong>Pilih Tahun:</strong></label>
        <select name="tahun" id="tahun" onchange="this.form.submit()">
            <?php foreach ($daftarTahun as $thn): ?>
                <option value="<?= (int) $thn ?>" <?= (int) $thn === (int) $tahunDipilih ? 'selected' : '' ?>>
                    Tahun <?= (int) $thn ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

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
            <?php foreach ($dataBulanan as $row): ?>
                <?php
                $totalSetahun += (int) $row['total_transaksi'];
                $totalPinjam  += (int) $row['masih_dipinjam'];
                $totalKembali += (int) $row['sudah_kembali'];
                ?>
                <tr>
                    <td><?= (int) $row['bulan_angka'] ?></td>
                    <td><?= htmlspecialchars($row['nama_bulan'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><strong><?= (int) $row['total_transaksi'] ?> transaksi</strong></td>
                    <td><?= (int) $row['masih_dipinjam'] ?> buku</td>
                    <td><?= (int) $row['sudah_kembali'] ?> buku</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Total Keseluruhan Tahun <?= (int) $tahunDipilih ?></td>
                <td><?= $totalSetahun ?> transaksi</td>
                <td><?= $totalPinjam ?> buku</td>
                <td><?= $totalKembali ?> buku</td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd-cetak">
        <p>Petugas Perpustakaan,</p><br><br><br>
        <p>( _______________________ )</p>
    </div>
</div>
</body>
</html>
