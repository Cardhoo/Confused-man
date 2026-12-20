portofolio_timportofolio_tim-- =====================================================================
-- database.sql — Portofolio Tim (Web Programming 1)
-- Database: portofolio_tim — 3 tabel: users, anggota, karya
-- Import lewat phpMyAdmin (tab SQL) atau: mysql -u root < database.sql
-- PERHATIAN: perintah DROP DATABASE akan menghapus database lama.
-- =====================================================================

DROP DATABASE IF EXISTS portofolio_tim;
CREATE DATABASE portofolio_tim DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portofolio_tim;

-- ---------------------------------------------------------------------
-- 1. users — akun pengguna hasil registrasi (password di-hash)
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  username   VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,          -- hasil password_hash()
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. anggota — data anggota tim yang tampil di beranda & dashboard
--    foto: nama file di uploads/members/ (NULL = pakai inisial)
-- ---------------------------------------------------------------------
CREATE TABLE anggota (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nama   VARCHAR(100) NOT NULL,
  peran  VARCHAR(100) NOT NULL,
  bio    TEXT         NOT NULL,
  status ENUM('Mahasiswa','Bekerja','Freelance') NOT NULL DEFAULT 'Mahasiswa',
  foto   VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. karya — karya/project tim (anggota_id NULL) & individual
--    tipe: GitHub (link ke repo/profil GitHub) | Web (link ke domain web)
-- ---------------------------------------------------------------------
CREATE TABLE karya (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  anggota_id INT          DEFAULT NULL,      -- NULL = karya tim
  judul      VARCHAR(150) NOT NULL,
  deskripsi  TEXT         NOT NULL,
  teknologi  VARCHAR(255) NOT NULL,
  tipe       ENUM('GitHub','Web') NOT NULL DEFAULT 'GitHub',
  link       VARCHAR(255) NOT NULL,
  CONSTRAINT fk_karya_anggota FOREIGN KEY (anggota_id) REFERENCES anggota(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA
-- =====================================================================

-- 4 anggota kelompok (foto memakai file yang sudah ada di uploads/members/)
-- Job desk disamakan dengan file kode yang dipegang masing-masing anggota
INSERT INTO anggota (id, nama, peran, bio, status, foto) VALUES
(1, 'Ricky Ganteng', 'Beranda, CSS & Validasi',
 'Menyusun halaman beranda, CSS eksternal, navbar, serta validasi form dengan JavaScript dasar.',
 'Mahasiswa', 'ricky.jpg'),
(2, 'Zaki Ganteng', 'Database & Auth Developer',
 'Merancang tabel MySQL, koneksi database, serta sistem registrasi dan login pengguna dengan password ter-hash.',
 'Freelance', 'zaki.jpg'),
(3, 'Mong Ganteng', 'Komponen Dasar & Logout',
 'Menyusun header, footer, dan fitur logout agar setiap halaman punya kerangka tampilan yang konsisten.',
 'Bekerja', 'mong.jpg'),
(4, 'Faiz Ganteng', 'Dashboard & CRUD Developer',
 'Membangun dashboard pengguna, form tambah project, validasi data, serta tabel daftar project.',
 'Mahasiswa', 'faiz.jpg');

-- Contoh karya: 1 karya tim + 3 karya individual (campuran tipe GitHub & Web)
INSERT INTO karya (anggota_id, judul, deskripsi, teknologi, tipe, link) VALUES
(NULL, 'Website Portofolio Tim',
 'Website profil dan showcase karya kelompok yang dibangun dengan PHP native, MySQL, Bootstrap, dan CSS eksternal.',
 'PHP, MySQL, Bootstrap', 'GitHub', 'https://github.com'),
(1, 'Aplikasi Kasir Sederhana',
 'Aplikasi pencatatan transaksi dan stok barang sederhana untuk latihan query database.',
 'PHP, MySQL', 'GitHub', 'https://github.com/Cardhoo'),
(2, 'Landing Page Company Profile',
 'Halaman profil perusahaan yang responsif dengan navbar, hero, dan kartu layanan.',
 'HTML, CSS, Bootstrap', 'Web', 'https://example.com'),
(4, 'Sistem Peminjaman Buku',
 'Sistem pencatatan peminjaman dan pengembalian buku berbasis web dengan validasi form.',
 'PHP, MySQL, JavaScript', 'GitHub', 'https://github.com/faizganteng');
(5, 'Sistem Peminjaman Alat Camping.',
  'Aplikasi web sederhana berbasis PHP dan MySQL untuk mengelola penyewaan perlengkapan camping—mulai dari pendataan barang, pelanggan, transaksi sewa, pengembalian, hingga pencetakan invoice.'
  'PHP, MySQL', 'GitHub', 'https://github.com/zakifannani22/sewa-camping')