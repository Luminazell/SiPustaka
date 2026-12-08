-- =========================================================
-- SiPustaka - Database Mini Project Basis Data Lanjut
-- Database: db_perpustakaan
-- Aman dijalankan ulang: tidak menggunakan DROP DATABASE/TABLE.
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_perpustakaan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_0900_ai_ci;

USE db_perpustakaan;

-- ---------------------------------------------------------
-- 1. Struktur tabel
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS anggota (
    id_anggota CHAR(4) NOT NULL,
    nama VARCHAR(50) NOT NULL,
    alamat VARCHAR(100) DEFAULT NULL,
    tgl_daftar DATE NOT NULL,
    PRIMARY KEY (id_anggota)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS buku (
    id_buku CHAR(4) NOT NULL,
    judul VARCHAR(100) NOT NULL,
    pengarang VARCHAR(50) NOT NULL,
    penerbit VARCHAR(50) DEFAULT NULL,
    tahun_terbit INT DEFAULT NULL,
    stok INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id_buku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS peminjaman (
    id_pinjam INT NOT NULL AUTO_INCREMENT,
    id_anggota CHAR(4) NOT NULL,
    id_buku CHAR(4) NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE DEFAULT NULL,
    status ENUM('dipinjam', 'kembali') NOT NULL DEFAULT 'dipinjam',
    PRIMARY KEY (id_pinjam),
    KEY id_anggota (id_anggota),
    KEY id_buku (id_buku),
    CONSTRAINT peminjaman_ibfk_1
        FOREIGN KEY (id_anggota) REFERENCES anggota (id_anggota),
    CONSTRAINT peminjaman_ibfk_2
        FOREIGN KEY (id_buku) REFERENCES buku (id_buku)
) ENGINE=InnoDB AUTO_INCREMENT=15
  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ---------------------------------------------------------
-- 2. Data anggota
-- INSERT IGNORE mencegah duplikasi jika skrip dijalankan ulang.
-- ---------------------------------------------------------

INSERT IGNORE INTO anggota (id_anggota, nama, alamat, tgl_daftar) VALUES
('A001', 'Andi Pratama', 'Jl. Kenanga 12', '2025-08-15'),
('A002', 'Siti Rahmawati', 'Jl. Melati 5', '2025-08-20'),
('A003', 'Rizky Maulana', 'Jl. Mawar 21', '2025-09-01'),
('A004', 'Dewi Lestari', 'Jl. Anggrek 7', '2025-09-10'),
('A005', 'Fajar Nugroho', 'Jl. Dahlia 3', '2026-01-05'),
('A006', 'Nadia Putri', 'Jl. Flamboyan 9', '2026-02-14');

-- ---------------------------------------------------------
-- 3. Data buku
-- ---------------------------------------------------------

INSERT IGNORE INTO buku
(id_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES
('B001', 'Sistem Basis Data', 'Abraham Silberschatz', 'McGraw-Hill', 2019, 4),
('B002', 'Pemrograman Python Dasar', 'Budi Raharjo', 'Informatika', 2021, 6),
('B003', 'Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika', 2020, 5),
('B004', 'Rekayasa Perangkat Lunak', 'Roger Pressman', 'McGraw-Hill', 2022, 3),
('B005', 'Jaringan Komputer', 'Andrew Tanenbaum', 'Pearson', 2023, 4),
('B006', 'Kecerdasan Buatan', 'Suyanto', 'Informatika', 2024, 2),
('B007', 'Matematika Diskrit', 'Rinaldi Munir', 'Informatika', 2018, 7);

-- ---------------------------------------------------------
-- 4. Data peminjaman awal
-- ---------------------------------------------------------

INSERT IGNORE INTO peminjaman
(id_pinjam, id_anggota, id_buku, tgl_pinjam, tgl_kembali, status) VALUES
(1,  'A001', 'B001', '2026-01-10', '2026-01-17', 'kembali'),
(2,  'A002', 'B001', '2026-02-03', '2026-02-09', 'kembali'),
(3,  'A003', 'B001', '2026-03-12', '2026-03-18', 'kembali'),
(4,  'A004', 'B001', '2026-05-20', '2026-05-27', 'kembali'),
(5,  'A005', 'B001', '2026-10-02', '2026-10-08', 'kembali'),
(6,  'A001', 'B002', '2026-03-01', '2026-03-08', 'kembali'),
(7,  'A001', 'B003', '2026-06-15', '2026-06-22', 'kembali'),
(8,  'A001', 'B004', '2026-10-25', NULL, 'dipinjam'),
(9,  'A001', 'B005', '2026-11-08', NULL, 'dipinjam'),
(10, 'A002', 'B003', '2026-07-11', '2026-07-16', 'kembali'),
(11, 'A003', 'B006', '2026-10-30', NULL, 'dipinjam'),
(12, 'A004', 'B002', '2026-11-10', NULL, 'dipinjam');

-- Pertahankan nomor transaksi berikutnya sesuai database saat ini.
ALTER TABLE peminjaman AUTO_INCREMENT = 15;

-- ---------------------------------------------------------
-- 5. Pemeriksaan data setelah import
-- ---------------------------------------------------------

SELECT * FROM anggota ORDER BY id_anggota;
SELECT * FROM buku ORDER BY id_buku;
SELECT * FROM peminjaman ORDER BY id_pinjam;
