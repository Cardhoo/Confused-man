<?php
/**
 * dashboard.php
 * ---------------------------------------------------------------
 * Halaman wajib login:
 *   1. Cek $_SESSION['user_id'] (belum login -> redirect login.php)
 *   2. Kartu profil pengguna + tombol Logout
 *   3. Form tambah project (POST -> INSERT karya)
 *   4. Tabel data project (while -> <tr>)
 * ---------------------------------------------------------------
 */

require_once __DIR__ . '/koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$hasil_user = mysqli_query($conn, "SELECT id, nama, username, created_at FROM users WHERE id = $user_id LIMIT 1");
$user = $hasil_user ? mysqli_fetch_assoc($hasil_user) : null;

// Session tidak valid (mis. akun sudah dihapus) -> paksa login ulang
if (!$user) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

// Data anggota untuk pilihan pemilik project
$hasil_anggota = mysqli_query($conn, 'SELECT id, nama FROM anggota ORDER BY id ASC');
if (!$hasil_anggota) {
    die('Gagal mengambil data anggota: ' . e(mysqli_error($conn)));
}

$anggota = [];
while ($baris = mysqli_fetch_assoc($hasil_anggota)) {
    $anggota[] = $baris;
}

$errors     = [];
$judul      = '';
$deskripsi  = '';
$teknologi  = '';
$tipe       = 'GitHub';
$link       = '';
$anggota_id = '';

// Proses form tambah project
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul      = trim($_POST['judul'] ?? '');
    $deskripsi  = trim($_POST['deskripsi'] ?? '');
    $teknologi  = trim($_POST['teknologi'] ?? '');
    $tipe       = trim($_POST['tipe'] ?? '');
    $link       = trim($_POST['link'] ?? '');
    $anggota_id = trim($_POST['anggota_id'] ?? '');

    if ($judul === '') {
        $errors[] = 'Judul project wajib diisi.';
    } elseif (strlen($judul) > 150) {
        $errors[] = 'Judul project maksimal 150 karakter.';
    }

    if ($deskripsi === '') {
        $errors[] = 'Deskripsi project wajib diisi.';
    }

    if ($teknologi === '') {
        $errors[] = 'Teknologi wajib diisi.';
    } elseif (strlen($teknologi) > 255) {
        $errors[] = 'Teknologi maksimal 255 karakter.';
    }

    if ($tipe !== 'GitHub' && $tipe !== 'Web') {
        $errors[] = 'Tipe project harus GitHub atau Web.';
    }

    if ($link === '') {
        $errors[] = 'Link project wajib diisi.';
    } elseif (filter_var($link, FILTER_VALIDATE_URL) === false
        || (str_starts_with($link, 'http://') === false && str_starts_with($link, 'https://') === false)) {
        $errors[] = 'Link project harus diawali http:// atau https://.';
    } else {
        $host       = strtolower((string) parse_url($link, PHP_URL_HOST));
        $linkGithub = $host === 'github.com' || $host === 'www.github.com' || $host === 'gist.github.com';

        if ($tipe === 'GitHub' && !$linkGithub) {
            $errors[] = 'Link project GitHub harus memakai domain github.com.';
        }

        if ($tipe === 'Web' && $linkGithub) {
            $errors[] = 'Project Web tidak boleh memakai link github.com.';
        }
    }

    $id_anggota = 0;
    if ($anggota_id !== '') {
        $id_anggota = (int) $anggota_id;
        $pemilik_ada = false;

        foreach ($anggota as $a) {
            if ((int) $a['id'] === $id_anggota) {
                $pemilik_ada = true;
                break;
            }
        }

        if (!$pemilik_ada) {
            $errors[] = 'Pemilik project tidak valid.';
        }
    }

    if (empty($errors)) {
        $judul_aman     = mysqli_real_escape_string($conn, $judul);
        $deskripsi_aman = mysqli_real_escape_string($conn, $deskripsi);
        $teknologi_aman = mysqli_real_escape_string($conn, $teknologi);
        $tipe_aman      = mysqli_real_escape_string($conn, $tipe);
        $link_aman      = mysqli_real_escape_string($conn, $link);
        $pemilik_sql    = $id_anggota > 0 ? (string) $id_anggota : 'NULL';

        $sql = "INSERT INTO karya (anggota_id, judul, deskripsi, teknologi, tipe, link)
                VALUES ($pemilik_sql, '$judul_aman', '$deskripsi_aman', '$teknologi_aman', '$tipe_aman', '$link_aman')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['pesan_sukses'] = 'Project "' . $judul . '" berhasil ditambahkan.';
            header('Location: dashboard.php');
            exit;
        }

        $errors[] = 'Project gagal disimpan: ' . mysqli_error($conn);
    }
}

$pesan = $_SESSION['pesan_sukses'] ?? '';
unset($_SESSION['pesan_sukses']);

// Data project untuk tabel dashboard
$hasil_karya = mysqli_query(
    $conn,
    'SELECT k.id, k.judul, k.tipe, k.link, a.nama AS nama_anggota
       FROM karya k
       LEFT JOIN anggota a ON a.id = k.anggota_id
      ORDER BY k.id DESC'
);
if (!$hasil_karya) {
    die('Gagal mengambil data project: ' . e(mysqli_error($conn)));
}

$pageTitle = 'Dashboard — Confused man';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="container py-5">
    <div class="mb-4">
        <p class="text-uppercase small fw-semibold text-accent mb-1">Dashboard</p>
        <h1 class="h3 fw-bold mb-0">Selamat datang, <?= e($user['nama']) ?></h1>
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

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card panel-porto shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-uppercase small fw-semibold text-accent mb-3">Profil Pengguna</p>
                    <h2 class="h5 mb-1"><?= e($user['nama']) ?></h2>
                    <p class="text-muted mb-3">@<?= e($user['username']) ?></p>

                    <dl class="row small mb-4">
                        <dt class="col-5 text-muted fw-normal">Terdaftar</dt>
                        <dd class="col-7 mb-1"><?= e(date('d-m-Y', strtotime($user['created_at']))) ?></dd>
                        <dt class="col-5 text-muted fw-normal">Status</dt>
                        <dd class="col-7 mb-0">Sudah login</dd>
                    </dl>

                    <a href="logout.php" class="btn btn-outline-dark w-100">Logout</a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card panel-porto shadow-sm h-100">
                <div class="card-body p-4">
                    <p class="text-uppercase small fw-semibold text-accent mb-1">Tambah Data</p>
                    <h2 class="h5 mb-3">Form Tambah Project</h2>

                    <form method="post" action="dashboard.php" id="formProject" onsubmit="return validasiProject();">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Project</label>
                            <input type="text"
                                   class="form-control"
                                   id="judul"
                                   name="judul"
                                   maxlength="150"
                                   value="<?= e($judul) ?>">
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control"
                                      id="deskripsi"
                                      name="deskripsi"
                                      rows="3"><?= e($deskripsi) ?></textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="teknologi" class="form-label">Teknologi</label>
                                <input type="text"
                                       class="form-control"
                                       id="teknologi"
                                       name="teknologi"
                                       maxlength="255"
                                       placeholder="PHP, MySQL, Bootstrap"
                                       value="<?= e($teknologi) ?>">
                                <div class="form-text">Pisahkan dengan koma.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="tipe" class="form-label">Tipe Project</label>
                                <select class="form-select" id="tipe" name="tipe">
                                    <option value="GitHub" <?= $tipe === 'GitHub' ? 'selected' : '' ?>>GitHub</option>
                                    <option value="Web" <?= $tipe === 'Web' ? 'selected' : '' ?>>Web</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label for="link" class="form-label">Link Project</label>
                            <input type="text"
                                   class="form-control"
                                   id="link"
                                   name="link"
                                   maxlength="255"
                                   placeholder="https://github.com/username/project"
                                   value="<?= e($link) ?>">
                            <div class="form-text">
                                GitHub: <code>https://github.com/...</code> &middot;
                                Web: <code>https://domain.com</code>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="anggota_id" class="form-label">Pemilik Project</label>
                            <select class="form-select" id="anggota_id" name="anggota_id">
                                <option value="">Karya Tim</option>
                                <?php foreach ($anggota as $a): ?>
                                    <option value="<?= (int) $a['id'] ?>" <?= (string) $anggota_id === (string) $a['id'] ? 'selected' : '' ?>>
                                        <?= e($a['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Tambah Project</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card panel-porto shadow-sm mt-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Data Project</h2>
                <span class="badge text-bg-light border fw-normal"><?= mysqli_num_rows($hasil_karya) ?> data</span>
            </div>

            <?php if (mysqli_num_rows($hasil_karya) === 0): ?>
                <p class="text-muted mb-0">Belum ada project. Tambahkan project pertama lewat form di atas.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Judul</th>
                                <th scope="col">Pemilik</th>
                                <th scope="col">Tipe</th>
                                <th scope="col">Link</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil_karya)): ?>
                                <?php
                                if ($baris['tipe'] === 'Web') {
                                    $tipeClass = 'text-bg-info';
                                } else {
                                    $tipeClass = 'text-bg-dark';
                                }
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= e($baris['judul']) ?></td>
                                    <td><?= e($baris['nama_anggota'] ?? 'Karya Tim') ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= $tipeClass ?>">
                                            <?= e($baris['tipe']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= e($baris['link']) ?>"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="small fw-semibold text-accent">
                                            Buka
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
