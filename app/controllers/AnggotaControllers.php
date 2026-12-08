
<?php

require_once __DIR__ . '/../models/Anggota.php';

class AnggotaController
{
    private Anggota $anggota;

    public function __construct(PDO $pdo)
    {
        $this->anggota = new Anggota($pdo);
    }

    // Menampilkan daftar anggota dan filter
    public function index(): void
    {
        $filter = $_GET['filter'] ?? 'all';

        switch ($filter) {
            case 'never':
                $daftarAnggota = $this->anggota->getNeverBorrowed();
                break;

            case 'active':
                $daftarAnggota = $this->anggota->getActive();
                break;

            default:
                $filter = 'all';
                $daftarAnggota = $this->anggota->getAll();
                break;
        }

        $title = 'Data Anggota | SiPustaka';
        $pageHeading = 'Data Anggota';

        ob_start();
        require __DIR__ . '/../views/anggota/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Menampilkan form tambah anggota
    public function create(): void
    {
        $title = 'Tambah Anggota | SiPustaka';
        $pageHeading = 'Tambah Anggota';

        ob_start();
        require __DIR__ . '/../views/anggota/create.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Menyimpan anggota baru
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /anggota.php');
            exit;
        }

        $data = [
            'id_anggota' => strtoupper(trim($_POST['id_anggota'] ?? '')),
            'nama' => trim($_POST['nama'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? ''),
            'tgl_daftar' => trim($_POST['tgl_daftar'] ?? '')
        ];

        if (
            !preg_match('/^[A-Z0-9]{4}$/', $data['id_anggota']) ||
            $data['nama'] === '' ||
            strlen($data['nama']) > 50 ||
            strlen($data['alamat']) > 100 ||
            $data['tgl_daftar'] === ''
        ) {
            header('Location: /anggota.php?action=create&error=invalid');
            exit;
        }

        try {
            $this->anggota->create($data);
            header('Location: /anggota.php?success=created');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: /anggota.php?action=create&error=duplicate');
            } else {
                header('Location: /anggota.php?action=create&error=failed');
            }
        }

        exit;
    }

    // Menampilkan form edit anggota
    public function edit(): void
    {
        $id = trim($_GET['id'] ?? '');
        $anggota = $this->anggota->getById($id);

        if (!$anggota) {
            http_response_code(404);
            exit('Data anggota tidak ditemukan.');
        }

        $title = 'Edit Anggota | SiPustaka';
        $pageHeading = 'Edit Anggota';

        ob_start();
        require __DIR__ . '/../views/anggota/edit.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Memperbarui anggota
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /anggota.php');
            exit;
        }

        $id = trim($_POST['id_anggota'] ?? '');

        $data = [
            'nama' => trim($_POST['nama'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? ''),
            'tgl_daftar' => trim($_POST['tgl_daftar'] ?? '')
        ];

        if (
            $id === '' ||
            $data['nama'] === '' ||
            strlen($data['nama']) > 50 ||
            strlen($data['alamat']) > 100 ||
            $data['tgl_daftar'] === ''
        ) {
            header('Location: /anggota.php?error=invalid');
            exit;
        }

        try {
            $this->anggota->update($id, $data);
            header('Location: /anggota.php?success=updated');

        } catch (PDOException $e) {
            header('Location: /anggota.php?error=failed');
        }

        exit;
    }

    // Menghapus anggota
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /anggota.php');
            exit;
        }

        $id = trim($_POST['id_anggota'] ?? '');

        if ($id === '') {
            header('Location: /anggota.php?error=invalid');
            exit;
        }

        try {
            $this->anggota->delete($id);
            header('Location: /anggota.php?success=deleted');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header('Location: /anggota.php?error=has_loans');
            } else {
                header('Location: /anggota.php?error=failed');
            }
        }

        exit;
    }
}
