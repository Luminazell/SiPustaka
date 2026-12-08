
<?php

require_once __DIR__ . '/../models/Peminjaman.php';

class SirkulasiController
{
    private Peminjaman $peminjaman;

    public function __construct(PDO $pdo)
    {
        $this->peminjaman = new Peminjaman($pdo);
    }

    // Menampilkan seluruh data sirkulasi
    public function index(): void
    {
        $daftarPeminjaman = $this->peminjaman->getAll();
        $daftarAktif = $this->peminjaman->getActive();
        $daftarTerlambat = $this->peminjaman->getOverdue();

        $title = 'Sirkulasi | SiPustaka';
        $pageHeading = 'Sirkulasi Peminjaman';

        ob_start();
        require __DIR__ . '/../views/sirkulasi/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Menampilkan form peminjaman
    public function create(): void
    {
        $daftarAnggota = $this->peminjaman->getAnggotaOptions();
        $daftarBuku = $this->peminjaman->getBukuOptions();

        $title = 'Tambah Peminjaman | SiPustaka';
        $pageHeading = 'Tambah Peminjaman';

        ob_start();
        require __DIR__ . '/../views/sirkulasi/create.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Menyimpan transaksi peminjaman
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /sirkulasi.php');
            exit;
        }

        $data = [
            'id_anggota' => trim($_POST['id_anggota'] ?? ''),
            'id_buku' => trim($_POST['id_buku'] ?? ''),
            'tgl_pinjam' => trim($_POST['tgl_pinjam'] ?? '')
        ];

        if (
            $data['id_anggota'] === '' ||
            $data['id_buku'] === '' ||
            $data['tgl_pinjam'] === ''
        ) {
            header('Location: /sirkulasi.php?action=create&error=invalid');
            exit;
        }

        try {
            $this->peminjaman->create($data);

            header('Location: /sirkulasi.php?success=created');
        } catch (RuntimeException $e) {
            if ($e->getMessage() === 'Stok buku tidak tersedia.') {
                header('Location: /sirkulasi.php?action=create&error=out_of_stock');
            } else {
                header('Location: /sirkulasi.php?action=create&error=failed');
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: /sirkulasi.php?action=create&error=invalid_reference');
            } else {
                header('Location: /sirkulasi.php?action=create&error=failed');
            }
        } catch (Throwable $e) {
            header('Location: /sirkulasi.php?action=create&error=failed');
        }

        exit;
    }

    // Memproses pengembalian buku
    public function returnBook(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /sirkulasi.php');
            exit;
        }

        $id = filter_input(INPUT_POST, 'id_pinjam', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /sirkulasi.php?error=invalid');
            exit;
        }

        try {
            $this->peminjaman->returnBook($id);

            header('Location: /sirkulasi.php?success=returned');
        } catch (RuntimeException $e) {
            header('Location: /sirkulasi.php?error=not_returnable');
        } catch (Throwable $e) {
            header('Location: /sirkulasi.php?error=failed');
        }

        exit;
    }
}
