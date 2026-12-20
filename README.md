# Portofolio Tim — Confused man

Website portofolio kelompok mata kuliah **Web Pemrograman** berbasis **PHP native (prosedural)**, **MySQLi**, **Bootstrap 5 lokal**, CSS eksternal, dan JavaScript dasar.

Tidak memakai Tailwind, PDO, framework, CDN, AJAX, atau API pihak ketiga.

## Fitur

- **Beranda** (`index.php`): navbar, jumbotron, 4 kartu anggota, dan kartu project/karya.
- **Kartu project** bisa diklik langsung menuju link project: GitHub untuk tipe `GitHub`, atau domain web untuk tipe `Web`.
- **Registrasi** (`registrasi.php`) dan **Login** (`login.php`): password disimpan dengan `password_hash()` dan dicek dengan `password_verify()`.
- **Dashboard** (`dashboard.php`, wajib login): profil pengguna, form tambah project, tabel data project, dan tombol Logout.
- **Validasi form** di sisi browser (`assets/validasi.js`) dan di sisi server (PHP).

## Cara Menjalankan di Lokal (Laragon)

1. Salin folder project ke `C:\laragon\www\portofolioweb`.
2. Nyalakan **Apache** dan **MySQL** di Laragon.
3. Buka phpMyAdmin, pilih tab **SQL**, lalu impor file `database.sql`.
   - File ini membuat database `portofolio_tim` berisi 3 tabel: `users`, `anggota`, `karya`.
   - **Perhatian:** `database.sql` menjalankan `DROP DATABASE IF EXISTS portofolio_tim`, jadi data lama di database tersebut akan dihapus.
4. Cek `koneksi.php` bila konfigurasi MySQL berbeda (default Laragon: user `root`, password kosong).
5. Buka `http://localhost/portofolioweb/` di browser.
6. Klik **Registrasi**, buat akun, lalu **Login** untuk masuk ke dashboard.
7. Di dashboard, isi form **Tambah Project**:
   - Tipe **GitHub** → link harus dari domain `github.com`, misalnya `https://github.com/username/repo`.
   - Tipe **Web** → link domain web biasa, misalnya `https://example.com`.
   - Pilih **Karya Tim** atau salah satu anggota sebagai pemilik project.

## Struktur Folder

```text
portofolioweb/
├── koneksi.php            # mysqli_connect + fungsi e()
├── index.php              # Beranda: jumbotron, kartu anggota, kartu project
├── registrasi.php         # Form registrasi -> INSERT users
├── login.php              # Form login -> SELECT users -> session
├── logout.php             # Hapus session -> redirect login
├── dashboard.php          # Wajib login: profil, form tambah project, tabel project
├── database.sql           # 3 tabel + seed 4 anggota & 4 project
├── includes/
│   ├── header.php         # <head>, Bootstrap lokal, assets/style.css
│   ├── navbar.php         # Navbar Bootstrap (menu berubah sesuai status login)
│   └── footer.php         # Footer + Bootstrap JS lokal + assets/validasi.js
├── assets/
│   ├── style.css          # CSS eksternal
│   └── validasi.js        # Validasi form (getElementById + alert)
├── bootstrap/             # Bootstrap 5.3.3 lokal (tanpa CDN)
└── uploads/members/       # 4 foto anggota
```

## Panduan Kolaborasi Tim (Git Workflow)

1. **Pull** perubahan terbaru dari `main` sebelum mulai bekerja:
   ```bash
   git pull origin main
   ```
2. **Buat branch baru** untuk fitur/perbaikan masing-masing:
   ```bash
   git checkout -b fitur/nama-fitur
   ```
3. **Commit & Push** ke branch tersebut:
   ```bash
   git add .
   git commit -m "Deskripsi singkat perubahan"
   git push -u origin fitur/nama-fitur
   ```
4. Buat **Pull Request (PR)** di GitHub ke branch `main` untuk direview bersama sebelum di-merge.
