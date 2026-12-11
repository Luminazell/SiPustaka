<?php

require_once __DIR__ . '/../models/Buku.php';

class BukuController
{
    private Buku $buku;

    public function __construct(PDO $pdo)
    {
        $this->buku = new Buku($pdo);
    }

    // Menampilkan daftar buku, pencarian, dan filter tahun terbit (Soal 1a & 1j)
    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $tahunInput = trim($_GET['tahun'] ?? '');
        $tahunSetelah = ($tahunInput !== '' && ctype_digit($tahunInput) && (int)$tahunInput > 0)
            ? (int)$tahunInput
            : null;

        $daftarBuku = $this->buku->getAll($keyword, $tahunSetelah);

        $title = 'Data Buku | SiPustaka';
        $pageHeading = 'Data Buku';

        ob_start();
        require __DIR__ . '/../views/buku/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Menampilkan form tambah buku
    public function create(): void
    {
        $title = 'Tambah Buku | SiPustaka';
        $pageHeading = 'Tambah Buku';

        ob_start();
        require __DIR__ . '/../views/buku/create.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Menyimpan buku baru
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /buku.php');
            exit;
        }

        $data = [
            'id_buku' => trim($_POST['id_buku'] ?? ''),
            'judul' => trim($_POST['judul'] ?? ''),
            'pengarang' => trim($_POST['pengarang'] ?? ''),
            'penerbit' => trim($_POST['penerbit'] ?? ''),
            'tahun_terbit' => trim($_POST['tahun_terbit'] ?? ''),
            'stok' => trim($_POST['stok'] ?? '')
        ];

        if (
            $data['id_buku'] === '' ||
            $data['judul'] === '' ||
            $data['pengarang'] === '' ||
            strlen($data['id_buku']) > 4 ||
            !ctype_digit($data['stok']) ||
            (int)$data['stok'] < 0 ||
            ($data['tahun_terbit'] !== '' &&
                !ctype_digit($data['tahun_terbit']))
        ) {
            header('Location: /buku.php?error=invalid');
            exit;
        }

        $data['penerbit'] = $data['penerbit'] ?: null;

        $data['tahun_terbit'] = $data['tahun_terbit'] !== ''
            ? (int)$data['tahun_terbit']
            : null;

        $data['stok'] = (int)$data['stok'];

        try {
            $this->buku->create($data);
            header('Location: /buku.php?success=created');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: /buku.php?error=duplicate');
            } else {
                header('Location: /buku.php?error=failed');
            }
        }

        exit;
    }

    // Menampilkan form edit
    public function edit(): void
    {
        $id = trim($_GET['id'] ?? '');
        $dataBuku = $this->buku->getById($id);

        if (!$dataBuku) {
            http_response_code(404);
            exit('Data buku tidak ditemukan.');
        }

        $title = 'Edit Buku | SiPustaka';
        $pageHeading = 'Edit Buku';

        ob_start();
        require __DIR__ . '/../views/buku/edit.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Memperbarui data buku
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /buku.php');
            exit;
        }

        $id = trim($_POST['id_buku'] ?? '');

        $data = [
            'judul' => trim($_POST['judul'] ?? ''),
            'pengarang' => trim($_POST['pengarang'] ?? ''),
            'penerbit' => trim($_POST['penerbit'] ?? ''),
            'tahun_terbit' => trim($_POST['tahun_terbit'] ?? ''),
            'stok' => trim($_POST['stok'] ?? '')
        ];

        if (
            $id === '' ||
            $data['judul'] === '' ||
            $data['pengarang'] === '' ||
            !ctype_digit($data['stok']) ||
            (int)$data['stok'] < 0 ||
            ($data['tahun_terbit'] !== '' &&
                !ctype_digit($data['tahun_terbit']))
        ) {
            header('Location: /buku.php?error=invalid');
            exit;
        }

        $data['penerbit'] = $data['penerbit'] ?: null;

        $data['tahun_terbit'] = $data['tahun_terbit'] !== ''
            ? (int)$data['tahun_terbit']
            : null;

        $data['stok'] = (int)$data['stok'];

        try {
            $this->buku->update($id, $data);
            header('Location: /buku.php?success=updated');

        } catch (PDOException $e) {
            header('Location: /buku.php?error=failed');
        }

        exit;
    }

    // Menghapus buku
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /buku.php');
            exit;
        }

        $id = trim($_POST['id_buku'] ?? '');

        if ($id === '') {
            header('Location: /buku.php?error=invalid');
            exit;
        }

        try {
            $this->buku->delete($id);
            header('Location: /buku.php?success=deleted');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: /buku.php?error=has_loans');
            } else {
                header('Location: /buku.php?error=failed');
            }
        }

        exit;
    }
}
