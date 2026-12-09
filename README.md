# SiPustaka – Sistem Informasi Perpustakaan Kampus

SiPustaka adalah aplikasi berbasis web untuk membantu pengelolaan data perpustakaan kampus, mulai dari data buku, anggota, peminjaman, pengembalian, hingga laporan perpustakaan.

## Teknologi yang Digunakan

- PHP Native
- MySQL
- PDO (PHP Data Objects)
- HTML, CSS, dan JavaScript
- Bootstrap 5
- Chart.js

## Fitur Aplikasi

### 1. Login dan Autentikasi
- Login administrator.
- Logout.
- Perlindungan halaman agar hanya pengguna yang sudah login dapat mengakses sistem.

### 2. Dashboard
- Menampilkan total judul buku.
- Menampilkan total stok buku.
- Menampilkan jumlah anggota.
- Menampilkan jumlah peminjaman aktif.
- Menampilkan lima transaksi terbaru.

### 3. Manajemen Buku
- Menampilkan data buku.
- Menambahkan buku.
- Mengubah data buku.
- Menghapus buku.
- Pencarian dan filter buku.

### 4. Manajemen Anggota
- Menampilkan data anggota.
- Menambahkan anggota.
- Mengubah data anggota.
- Menghapus anggota.
- Filter anggota yang pernah dan belum pernah meminjam.

### 5. Sirkulasi Peminjaman
- Mencatat transaksi peminjaman.
- Melakukan pengembalian buku.
- Menampilkan peminjaman aktif.
- Menampilkan keterlambatan.
- Menampilkan riwayat peminjaman.

### 6. Laporan
- Ringkasan dan sirkulasi peminjaman.
- Laporan buku populer.
- Laporan berdasarkan penerbit.
- Laporan berdasarkan pengarang.
- Laporan transaksi bulanan.
- Cetak laporan dan ekspor melalui fitur Print to PDF browser.

## Struktur Folder

```text
sipustaka/
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── helpers/
├── config/
│   ├── database.php
│   └── database.example.php
├── database/
│   └── db_perpustakaan.sql
├── public/
│   ├── assets/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── buku.php
│   ├── anggota.php
│   ├── sirkulasi.php
│   └── laporan.php
├── routes/
├── .gitignore
└── README.md
```

## Persyaratan Sistem

- PHP 8 atau versi yang kompatibel dengan proyek.
- MySQL Server 8.
- Web browser.
- Visual Studio Code atau editor kode lainnya.

## Cara Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/Luminazell/SiPustaka.git
cd SiPustaka
```

### 2. Import Database

1. Buka MySQL Workbench.
2. Buat database bernama `db_perpustakaan`.
3. Import file `database/db_perpustakaan.sql`.
4. Jalankan proses import hingga selesai.

### 3. Konfigurasi Database

Buka folder `config` dan buat file bernama `database.php` berdasarkan `database.example.php`.

Sesuaikan konfigurasi koneksi database dengan pengaturan MySQL lokal:

- Host: `127.0.0.1`
- Port: sesuaikan dengan port MySQL lokal.
- Database: `db_perpustakaan`
- Username: sesuaikan dengan akun MySQL.
- Password: sesuaikan dengan password MySQL.

### 4. Menjalankan Aplikasi

Buka terminal pada folder proyek, kemudian jalankan:

```bash
php -S localhost:8000 -t public
```

Pastikan terminal tetap berjalan selama aplikasi digunakan.

### 5. Membuka Aplikasi

Buka browser dan akses:

```text
http://localhost:8000/login.php
```

## Keamanan

- Menggunakan PDO prepared statements untuk akses database.
- Menggunakan session untuk autentikasi pengguna.
- Halaman sistem dilindungi dengan pemeriksaan login.
- File konfigurasi database lokal tidak disertakan dalam repository.

## Repository

GitHub: https://github.com/Luminazell/SiPustaka

---

## Tim Pengembang

### CodeCrafters

| No. |        Nama Anggota           |     NIM     |                  Peran                 |
|-----|-------------------------------|-------------|----------------------------------------|
|  1  |   Muhammad Dava Desvilano     | 25091397048 | Project Foundation & Integration       |
|  2  | Muhammad Alfaras Aditya Rizky | 25091397065 | Book, Member & Circulation Management  |
|  3  |     Vanhan Rheda Wardana      | 25091397071 | Reporting & Documentation              |


**SiPustaka – Sistem Informasi Perpustakaan Kampus**