<?php
/**
 * includes/navbar.php
 * ---------------------------------------------------------------
 * Navigasi utama (Bootstrap 5).
 * - Saat belum login : menu Beranda, Tim, Karya, Login, Registrasi.
 * - Saat sudah login : menu Beranda, Tim, Karya, Dashboard, Logout.
 * ---------------------------------------------------------------
 */

$menu = [
    ['label' => 'Beranda', 'href' => '#hero'],
    ['label' => 'Tim',     'href' => '#team'],
    ['label' => 'Karya',   'href' => '#karya'],
];

// Di halaman selain index.php, anchor diarahkan balik ke index.php#...
$halaman_ini = basename($_SERVER['PHP_SELF']);
$awalan      = $halaman_ini === 'index.php' ? '' : 'index.php';
?>
<header>
    <nav class="navbar navbar-expand-lg fixed-top navbar-porto shadow-sm" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?= e($awalan) ?>#hero">
                Confused&nbsp;man<span class="brand-dot">.</span>
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuUtama"
                    aria-controls="menuUtama"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <?php foreach ($menu as $item): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= e($awalan . $item['href']) ?>">
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a class="btn btn-dark btn-sm w-100" href="registrasi.php">Registrasi</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
