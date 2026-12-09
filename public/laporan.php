
<?php
// public/laporan.php

require_once __DIR__ . '/../app/helpers/auth.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Laporan.php';

$laporanModel = new Laporan($pdo);
$page = $_GET['page'] ?? 'index';

// Grafik tetap mengembalikan JSON, bukan layout HTML.
if ($page === 'grafik') {
    header('Content-Type: application/json');

    $tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');

    echo json_encode([
        'bulanan'   => $laporanModel->getTransaksiBulanan($tahun),
        'populer'   => $laporanModel->getGrafikBukuTerpopuler(5),
        'ringkasan' => $laporanModel->getRingkasan()
    ]);

    exit;
}

// Tentukan halaman laporan yang akan ditampilkan.
switch ($page) {
    case 'buku-populer':
        $dataBuku = $laporanModel->getBukuPopuler();
        $viewFile = __DIR__ . '/../app/views/laporan/buku-populer.php';
        break;

    case 'penerbit':
        $dataPenerbit = $laporanModel->getLaporanPenerbit();
        $viewFile = __DIR__ . '/../app/views/laporan/penerbit.php';
        break;

    case 'pengarang':
        $dataPengarang = $laporanModel->getLaporanPengarang();
        $viewFile = __DIR__ . '/../app/views/laporan/pengarang.php';
        break;

    case 'transaksi-bulanan':
        $daftarTahun = $laporanModel->getDaftarTahun();
        $tahunDipilih = isset($_GET['tahun'])
            ? (int) $_GET['tahun']
            : (int) ($daftarTahun[0] ?? date('Y'));

        $dataBulanan = $laporanModel->getTransaksiBulanan($tahunDipilih);
        $viewFile = __DIR__ . '/../app/views/laporan/transaksi-bulanan.php';
        break;

    default:
        $tglAwal = $_GET['tgl_awal'] ?? '';
        $tglAkhir = $_GET['tgl_akhir'] ?? '';
        $status = $_GET['status'] ?? 'semua';

        $ringkasan = $laporanModel->getRingkasan();
        $sirkulasi = $laporanModel->getLaporanSirkulasi(
            $tglAwal,
            $tglAkhir,
            $status
        );

        $viewFile = __DIR__ . '/../app/views/laporan/index.php';
        break;
}

// Ambil isi halaman laporan sebagai content.
ob_start();
require $viewFile;
$content = ob_get_clean();

// Gunakan layout utama SiPustaka.
$title = 'Laporan';
$pageHeading = 'Pusat Laporan';

require __DIR__ . '/../app/views/layouts/main.php';
