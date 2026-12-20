<?php
/**
 * index.php
 * ---------------------------------------------------------------
 * Halaman publik portofolio (Bootstrap 5 + CSS eksternal).
 * Data diambil dari tabel anggota & karya memakai MySQLi.
 *
 * Urutan bagian:
 *   1. #hero  — Pengenalan tim (jumbotron)
 *   2. #team  — Grid 4 kartu anggota
 *   3. #karya — Grid kartu karya tim & individual
 * ---------------------------------------------------------------
 */

require_once __DIR__ . '/koneksi.php';

$pageTitle  = 'Confused man — Portofolio Web Pemrograman';
$activePage = 'hero';

// 1. Data anggota
$hasil_anggota = mysqli_query($conn, 'SELECT id, nama, peran, bio, status, foto FROM anggota ORDER BY id ASC');
if (!$hasil_anggota) {
    die('Gagal mengambil data anggota: ' . e(mysqli_error($conn)));
}
$anggota = [];
while ($baris = mysqli_fetch_assoc($hasil_anggota)) {
    $anggota[] = $baris;
}

// 2. Data karya (tim + individual) beserta nama anggotanya
$hasil_karya = mysqli_query(
    $conn,
    'SELECT k.id, k.anggota_id, k.judul, k.deskripsi, k.teknologi, k.tipe, k.link,
            a.nama AS nama_anggota
       FROM karya k
       LEFT JOIN anggota a ON a.id = k.anggota_id
      ORDER BY (k.anggota_id IS NULL) DESC, k.id ASC'
);
if (!$hasil_karya) {
    die('Gagal mengambil data karya: ' . e(mysqli_error($conn)));
}
$karya = [];
while ($baris = mysqli_fetch_assoc($hasil_karya)) {
    $karya[] = $baris;
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main>
    <!-- ===========================================================
         BAGIAN 1 — HERO (JUMBOTRON)
         =========================================================== -->
    <section id="hero" class="hero-section">
        <div class="container">
            <div class="jumbotron-porto p-4 p-md-5 rounded-3 border">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <p class="text-uppercase small fw-semibold text-accent mb-2">Portofolio Tim</p>
                        <h1 class="display-5 fw-bold mb-3">
                            Empat pria bingung, satu <span class="text-accent">ruang kerja</span> digital.
                        </h1>
                        <p class="lead text-muted mb-4">
                            Portofolio kolaboratif yang merangkum karya tim maupun karya individual kami—dibangun
                            dengan PHP native dan MySQL.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#team" class="btn btn-dark btn-lg">Kenali Tim Kami</a>
                            <a href="#karya" class="btn btn-outline-dark btn-lg">Lihat Katalog Karya</a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="stat-box rounded-3 p-3 h-100">
                                    <div class="small text-muted text-uppercase">Anggota</div>
                                    <div class="fs-3 fw-bold"><?= count($anggota) ?></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-box rounded-3 p-3 h-100">
                                    <div class="small text-muted text-uppercase">Karya</div>
                                    <div class="fs-3 fw-bold"><?= count($karya) ?></div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-box rounded-3 p-3 h-100">
                                    <div class="small text-muted text-uppercase">Stack</div>
                                    <div class="fs-3 fw-bold text-accent">PHP</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===========================================================
         BAGIAN 2 — TIM KAMI
         =========================================================== -->
    <section id="team" class="section-team">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-md-6">
                    <p class="text-uppercase small fw-semibold text-accent mb-1">Tim Kami</p>
                    <h2 class="fw-bold mb-0">Empat Peran, Satu Tujuan</h2>
                </div>
                <div class="col-md-6">
                    <p class="text-muted mb-0">
                        Empat anggota dengan peran masing-masing yang saling melengkapi dalam membangun website portofolio ini.
                    </p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php foreach ($anggota as $a): ?>
                    <?php
                    $foto    = $a['foto'] ?? '';
                    $adaFoto = $foto !== '' && is_file(__DIR__ . '/uploads/members/' . $foto);

                    // Warna badge status memakai kelas Bootstrap
                    if ($a['status'] === 'Bekerja') {
                        $statusClass = 'text-bg-success';
                    } elseif ($a['status'] === 'Freelance') {
                        $statusClass = 'text-bg-warning';
                    } elseif ($a['status'] === 'Mahasiswa') {
                        $statusClass = 'text-bg-primary';
                    } else {
                        $statusClass = 'text-bg-secondary';
                    }
                    ?>
                    <div class="col">
                        <div class="card h-100 member-card">
                            <?php if ($adaFoto): ?>
                                <img src="uploads/members/<?= e($foto) ?>"
                                     alt="Foto <?= e($a['nama']) ?>"
                                     class="card-img-top member-photo"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="card-img-top member-photo member-placeholder d-flex flex-column align-items-center justify-content-center">
                                    <span class="display-6 fw-bold text-accent"><?= e(strtoupper(substr($a['nama'], 0, 1))) ?></span>
                                    <span class="small text-muted">Anggota Tim</span>
                                </div>
                            <?php endif; ?>

                            <div class="card-body">
                                <span class="badge rounded-pill <?= $statusClass ?> mb-2"><?= e($a['status']) ?></span>
                                <h3 class="h5 card-title mb-1"><?= e($a['nama']) ?></h3>
                                <p class="card-text small text-muted mb-0"><?= e($a['peran']) ?></p>
                                <p class="card-text small text-muted mt-2 mb-0"><?= e($a['bio']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===========================================================
         BAGIAN 3 — SHOWCASE KARYA
         =========================================================== -->
    <section id="karya" class="section-projects">
        <div class="container">
            <div class="mb-4">
                <p class="text-uppercase small fw-semibold text-accent mb-1">Showcase Karya</p>
                <h2 class="fw-bold mb-0">Karya Tim &amp; Individual</h2>
            </div>

            <?php if (empty($karya)): ?>
                <div class="alert alert-light border text-center py-5 mb-0">
                    <h3 class="h5">Belum ada karya yang ditampilkan</h3>
                    <p class="mb-0 text-muted">Tambahkan data karya pada tabel <code>karya</code> untuk menampilkannya di sini.</p>
                </div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <?php foreach ($karya as $k): ?>
                        <?php
                        $link       = trim($k['link'] ?? '');
                        $linkValid  = $link !== ''
                            && filter_var($link, FILTER_VALIDATE_URL) !== false
                            && (str_starts_with($link, 'http://') || str_starts_with($link, 'https://'));
                        $ownerLabel = $k['anggota_id'] === null ? 'Karya Tim' : ($k['nama_anggota'] ?? 'Anggota');
                        $jenisLabel = $k['anggota_id'] === null ? 'Tim' : 'Individual';
                        $jenisClass = $k['anggota_id'] === null ? 'text-bg-success' : 'text-bg-primary';

                        $tipe      = $k['tipe'] ?? 'GitHub';
                        $tipeClass = $tipe === 'Web' ? 'text-bg-info' : 'text-bg-dark';
                        $labelLink = $tipe === 'Web' ? 'Kunjungi Website' : 'Buka GitHub';
                        ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm project-card position-relative">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <span class="small text-muted"><?= e($ownerLabel) ?></span>
                                        <div class="d-flex gap-1">
                                            <span class="badge rounded-pill <?= $tipeClass ?>"><?= e($tipe) ?></span>
                                            <span class="badge rounded-pill <?= $jenisClass ?>"><?= e($jenisLabel) ?></span>
                                        </div>
                                    </div>

                                    <?php if ($linkValid): ?>
                                        <h3 class="h5 card-title">
                                            <a href="<?= e($link) ?>"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="stretched-link text-reset text-decoration-none">
                                                <?= e($k['judul']) ?>
                                            </a>
                                        </h3>
                                    <?php else: ?>
                                        <h3 class="h5 card-title"><?= e($k['judul']) ?></h3>
                                    <?php endif; ?>

                                    <p class="card-text small text-muted flex-grow-1"><?= e($k['deskripsi']) ?></p>

                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        <?php foreach (array_slice(array_map('trim', explode(',', $k['teknologi'])), 0, 3) as $teknologi): ?>
                                            <?php if ($teknologi !== ''): ?>
                                                <span class="badge text-bg-light border fw-normal"><?= e($teknologi) ?></span>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <?php if ($linkValid): ?>
                                    <div class="card-footer bg-transparent border-top-0 pt-0 d-flex justify-content-end">
                                        <span class="small fw-semibold text-accent"><?= e($labelLink) ?> &nearr;</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
