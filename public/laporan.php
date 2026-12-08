<?php
// public/laporan.php

// Sesuaikan nama file jika di folder config/ bernama lain (misal: config.php)
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Laporan.php';

$laporanModel = new Laporan($pdo);
$page = $_GET['page'] ?? 'index';

switch ($page) {
    case 'buku-populer':
        $dataBuku = $laporanModel->getBukuPopuler();
        require __DIR__ . '/../app/views/laporan/buku-populer.php';
        break;

    case 'penerbit':
        $dataPenerbit = $laporanModel->getLaporanPenerbit();
        require __DIR__ . '/../app/views/laporan/penerbit.php';
        break;

    case 'pengarang':
        $dataPengarang = $laporanModel->getLaporanPengarang();
        require __DIR__ . '/../app/views/laporan/pengarang.php';
        break;

    case 'transaksi-bulanan':
        $daftarTahun  = $laporanModel->getDaftarTahun();
        $tahunDipilih = isset($_GET['tahun']) ? (int) $_GET['tahun'] : $daftarTahun[0];
        $dataBulanan  = $laporanModel->getTransaksiBulanan($tahunDipilih);
        require __DIR__ . '/../app/views/laporan/transaksi-bulanan.php';
        break;

    case 'grafik':
        header('Content-Type: application/json');
        $tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');
        echo json_encode([
            'bulanan'   => $laporanModel->getTransaksiBulanan($tahun),
            'populer'   => $laporanModel->getGrafikBukuTerpopuler(5),
            'ringkasan' => $laporanModel->getRingkasan()
        ]);
        break;

    default:
        $tglAwal   = $_GET['tgl_awal'] ?? '';
        $tglAkhir  = $_GET['tgl_akhir'] ?? '';
        $status    = $_GET['status'] ?? 'semua';
        $ringkasan = $laporanModel->getRingkasan();
        $sirkulasi = $laporanModel->getLaporanSirkulasi($tglAwal, $tglAkhir, $status);
        require __DIR__ . '/../app/views/laporan/index.php';
        break;
}
