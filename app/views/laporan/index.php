<?php
$tglAwal   = $tglAwal ?? '';
$tglAkhir  = $tglAkhir ?? '';
$status    = $status ?? 'semua';
$sirkulasi = $sirkulasi ?? [];
$ringkasan = $ringkasan ?? [
    'total_judul_buku' => 0, 'total_stok_tersedia' => 0,
    'total_anggota' => 0, 'total_transaksi' => 0, 'total_dipinjam' => 0
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perpustakaan - SiPustaka</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; padding: 24px; background: #f1f5f9; color: #1e293b; }
        .container { max-width: 1140px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .top-bar h2 { margin: 0; }
        .nav-laporan { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0; }
        .nav-link { padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600; background: #e2e8f0; color: #334155; }
        .nav-link.active { background: #2563eb; color: #fff; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 22px; }
        .card { background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; border-left: 4px solid #2563eb; }
        .card small { display: block; color: #64748b; font-size: 13px; margin-bottom: 4px; }
        .card strong { font-size: 22px; }
        .filter-box { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; background: #f8fafc; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
        .filter-group { display: flex; flex-direction: column; gap: 5px; }
        .filter-group label { font-size: 13px; font-weight: 600; color: #475569; }
        input[type="date"], select { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .btn { padding: 8px 15px; border-radius: 6px; font-size: 14px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #64748b; color: #fff; }
        .btn-print { background: #059669; color: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; }
        th { background: #1e293b; color: #fff; }
        tr:nth-child(even) { background: #f8fafc; }
        .badge { padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-pinjam { background: #fef3c7; color: #92400e; }
        .badge-kembali { background: #dcfce7; color: #166534; }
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
        <h2>LAPORAN SIRKULASI PERPUSTAKAAN SIPUSTAKA</h2>
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?> WIB</p>
    </div>

    <div class="top-bar no-print">
        <h2>Pusat Laporan SiPustaka</h2>
        <button type="button" class="btn btn-print" onclick="window.print()">Cetak / PDF</button>
    </div>

    <div class="nav-laporan no-print">
        <a href="laporan.php" class="nav-link active">Ringkasan & Sirkulasi</a>
        <a href="laporan.php?page=buku-populer" class="nav-link">Buku Populer</a>
        <a href="laporan.php?page=penerbit" class="nav-link">Laporan Penerbit</a>
        <a href="laporan.php?page=pengarang" class="nav-link">Laporan Pengarang</a>
        <a href="laporan.php?page=transaksi-bulanan" class="nav-link">Transaksi Bulanan</a>
    </div>

    <div class="cards no-print">
        <div class="card"><small>Judul / Total Stok Buku</small><strong><?= (int) $ringkasan['total_judul_buku'] ?> / <?= (int) $ringkasan['total_stok_tersedia'] ?></strong></div>
        <div class="card"><small>Total Anggota</small><strong><?= (int) $ringkasan['total_anggota'] ?></strong></div>
        <div class="card"><small>Total Transaksi</small><strong><?= (int) $ringkasan['total_transaksi'] ?></strong></div>
        <div class="card"><small>Sedang Dipinjam</small><strong><?= (int) $ringkasan['total_dipinjam'] ?></strong></div>
    </div>

    <form method="GET" action="laporan.php" class="filter-box no-print">
        <div class="filter-group">
            <label>Dari Tanggal</label>
            <input type="date" name="tgl_awal" value="<?= htmlspecialchars($tglAwal, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="filter-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" value="<?= htmlspecialchars($tglAkhir, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status">
                <option value="semua" <?= $status === 'semua' ? 'selected' : '' ?>>Semua Status</option>
                <option value="dipinjam" <?= $status === 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                <option value="kembali" <?= $status === 'kembali' ? 'selected' : '' ?>>Kembali</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="laporan.php" class="btn btn-secondary">Reset</a>
    </form>

    <h3>Data Sirkulasi Peminjaman</h3>
    <table>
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
                <tr><td colspan="8" style="text-align:center;">Tidak ada data peminjaman.</td></tr>
            <?php else: ?>
                <?php foreach ($sirkulasi as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>#<?= (int) $row['id_pinjam'] ?></td>
                        <td><?= htmlspecialchars($row['id_anggota'] . ' - ' . $row['nama_anggota'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['judul_buku'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['tgl_pinjam'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= !empty($row['tgl_kembali']) ? htmlspecialchars($row['tgl_kembali'], ENT_QUOTES, 'UTF-8') : '-' ?></td>
                        <td><?= (int) $row['lama_pinjam'] ?> hari</td>
                        <td>
                            <span class="badge <?= $row['status'] === 'dipinjam' ? 'badge-pinjam' : 'badge-kembali' ?>">
                                <?= ucfirst(htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8')) ?>
                            </span>
                        </td>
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
