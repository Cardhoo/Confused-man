# Job Desk & Analisa Kebutuhan

**Project:** Website Portofolio Tim "Confused man" — PHP native, MySQLi, Bootstrap lokal, CSS eksternal, JavaScript dasar.

## 1. Job Desk 4 Anggota

| Anggota | Peran | File kode | Tugas |
| --- | --- | --- | --- |
| Ricky Ganteng | Beranda, CSS & Validasi | `index.php`, `includes/navbar.php`, `assets/style.css`, `assets/validasi.js` | Beranda & kartu project yang bisa diklik, navbar responsif, CSS eksternal, validasi form JavaScript |
| Zaki Ganteng | Database & Auth | `koneksi.php`, `database.sql`, `registrasi.php`, `login.php` | Skema 3 tabel + seed, koneksi MySQLi, registrasi (`password_hash`), login (`password_verify`) |
| Mong Ganteng | Komponen Dasar & Logout | `includes/header.php`, `includes/footer.php`, `logout.php` | `<head>` + aset lokal, footer + script, hapus session saat logout |
| Faiz Ganteng | Dashboard & CRUD Project | `dashboard.php` | Guard login, profil, form tambah project, validasi server, INSERT, tabel project |

Total 12 file kode (9 PHP + 1 CSS + 1 JS + 1 SQL). Bootstrap lokal di `bootstrap/` dirawat Ricky.

## 2. Analisa Kebutuhan per Aktor

### Pengunjung (belum login)

- Melihat beranda: hero, 4 kartu anggota, kartu project.
- Melihat kartu anggota (foto, nama, peran, status, bio) dan kartu project (pemilik, badge GitHub/Web, teknologi).
- Klik kartu project membuka link GitHub / domain web di tab baru.
- Navigasi ke Login dan Registrasi.
- Tidak bisa membuka dashboard tanpa login (diarahkan ke `login.php`).

### Pendaftar (pengunjung yang registrasi)

- Mengisi form: nama, username, password, konfirmasi password.
- Form divalidasi JavaScript (`alert`) lalu divalidasi ulang di server.
- Username harus unik.
- Password disimpan sebagai hash (`password_hash`).
- Registrasi berhasil diarahkan ke `login.php`.

### Pengguna (sudah login)

- Login dan logout; dashboard tidak bisa diakses setelah logout.
- Melihat profil: nama, username, tanggal daftar, status login.
- Melihat tabel Data Project (No, Judul, Pemilik, Tipe, link Buka).
- Menambah project: judul, deskripsi, teknologi, tipe GitHub/Web, link, pemilik.
- Link GitHub wajib domain github.com; link Web tidak boleh github.com.
- Project baru langsung tampil di tabel dashboard dan kartu beranda.

### Sistem (pendukung)

- Koneksi MySQLi + charset utf8mb4.
- Escape output (`e()`) dan escape input query (`mysqli_real_escape_string`).
- Session untuk login dan proteksi dashboard.
- Semua aset (Bootstrap, CSS, JS, foto) dari folder lokal.
