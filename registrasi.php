<?php
/**
 * registrasi.php
 * ---------------------------------------------------------------
 * Form registrasi pengguna (POST) -> validasi if/else ->
 * INSERT ke tabel users dengan password_hash() -> redirect login.php.
 * ---------------------------------------------------------------
 */

require_once __DIR__ . '/koneksi.php';
session_start();

$errors   = [];
$nama     = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    // Validasi sisi server
    if ($nama === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    } elseif (strlen($nama) > 100) {
        $errors[] = 'Nama lengkap maksimal 100 karakter.';
    }

    if ($username === '') {
        $errors[] = 'Username wajib diisi.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username minimal 3 karakter.';
    } elseif (strlen($username) > 50) {
        $errors[] = 'Username maksimal 50 karakter.';
    }

    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if ($konfirmasi === '') {
        $errors[] = 'Konfirmasi password wajib diisi.';
    } elseif ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak sama dengan password.';
    }

    if (empty($errors)) {
        $username_aman = mysqli_real_escape_string($conn, $username);

        // Cek username sudah dipakai atau belum
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username_aman'");
        if (!$cek) {
            $errors[] = 'Gagal memeriksa username: ' . mysqli_error($conn);
        } elseif (mysqli_num_rows($cek) > 0) {
            $errors[] = 'Username sudah dipakai, silakan gunakan username lain.';
        } else {
            $nama_aman = mysqli_real_escape_string($conn, $nama);
            $hash      = password_hash($password, PASSWORD_DEFAULT);
            $hash_aman = mysqli_real_escape_string($conn, $hash);

            $sql = "INSERT INTO users (nama, username, password)
                    VALUES ('$nama_aman', '$username_aman', '$hash_aman')";

            if (mysqli_query($conn, $sql)) {
                $_SESSION['pesan_sukses'] = 'Registrasi berhasil. Silakan login dengan akun baru Anda.';
                header('Location: login.php');
                exit;
            }

            $errors[] = 'Registrasi gagal disimpan: ' . mysqli_error($conn);
        }
    }
}

$pageTitle = 'Registrasi — Confused man';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="container py-5">
    <div class="auth-box">
        <div class="text-center mb-4">
            <p class="text-uppercase small fw-semibold text-accent mb-1">Buat Akun</p>
            <h1 class="h3 fw-bold mb-1">Registrasi Pengguna</h1>
            <p class="text-muted mb-0">Daftar untuk masuk ke dashboard portofolio.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $pesan): ?>
                        <li><?= e($pesan) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card panel-porto shadow-sm">
            <div class="card-body p-4">
                <form method="post" action="registrasi.php" id="formRegistrasi" onsubmit="return validasiRegistrasi();">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text"
                               class="form-control"
                               id="nama"
                               name="nama"
                               maxlength="100"
                               value="<?= e($nama) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text"
                               class="form-control"
                               id="username"
                               name="username"
                               maxlength="50"
                               value="<?= e($username) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password">
                    </div>

                    <div class="mb-4">
                        <label for="konfirmasi" class="form-label">Konfirmasi Password</label>
                        <input type="password"
                               class="form-control"
                               id="konfirmasi"
                               name="konfirmasi">
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Daftar</button>
                </form>
            </div>
        </div>

        <p class="text-center small text-muted mt-3 mb-0">
            Sudah punya akun? <a href="login.php" class="fw-semibold text-accent">Login di sini</a>.
        </p>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
