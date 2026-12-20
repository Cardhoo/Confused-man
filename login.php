<?php
/**
 * login.php
 * ---------------------------------------------------------------
 * Form login (POST) -> SELECT users -> password_verify() ->
 * simpan $_SESSION -> redirect dashboard.php.
 * ---------------------------------------------------------------
 */

require_once __DIR__ . '/koneksi.php';
session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors   = [];
$username = '';
$pesan    = $_SESSION['pesan_sukses'] ?? '';
unset($_SESSION['pesan_sukses']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username dan password wajib diisi.';
    } else {
        $username_aman = mysqli_real_escape_string($conn, $username);
        $hasil = mysqli_query(
            $conn,
            "SELECT id, nama, username, password FROM users WHERE username = '$username_aman' LIMIT 1"
        );

        if (!$hasil) {
            $errors[] = 'Gagal membaca data pengguna: ' . mysqli_error($conn);
        } elseif (mysqli_num_rows($hasil) !== 1) {
            $errors[] = 'Username tidak ditemukan.';
        } else {
            $user = mysqli_fetch_assoc($hasil);

            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']  = (int) $user['id'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['username'] = $user['username'];

                header('Location: dashboard.php');
                exit;
            }

            $errors[] = 'Password salah.';
        }
    }
}

$pageTitle = 'Login — Confused man';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="container py-5">
    <div class="auth-box">
        <div class="text-center mb-4">
            <p class="text-uppercase small fw-semibold text-accent mb-1">Selamat Datang</p>
            <h1 class="h3 fw-bold mb-1">Login Pengguna</h1>
            <p class="text-muted mb-0">Masuk untuk melihat dashboard dan data anggota.</p>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-success"><?= e($pesan) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card panel-porto shadow-sm">
            <div class="card-body p-4">
                <form method="post" action="login.php" id="formLogin" onsubmit="return validasiLogin();">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text"
                               class="form-control"
                               id="username"
                               name="username"
                               maxlength="50"
                               value="<?= e($username) ?>">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password">
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Login</button>
                </form>
            </div>
        </div>

        <p class="text-center small text-muted mt-3 mb-0">
            Belum punya akun? <a href="registrasi.php" class="fw-semibold text-accent">Registrasi di sini</a>.
        </p>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
