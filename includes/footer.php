<?php
/**
 * includes/footer.php
 * ---------------------------------------------------------------
 * Penutup halaman publik: footer teks + script Bootstrap lokal.
 * ---------------------------------------------------------------
 */
?>
<footer class="footer-porto border-top py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <div>
            <p class="fw-semibold mb-1">
                Confused&nbsp;man<span class="brand-dot">.</span>
            </p>
            <p class="small text-muted mb-0">
                Portofolio kelompok mata kuliah Web Pemrograman. Dibangun dengan PHP native dan MySQL.
            </p>
        </div>
        <div class="small text-muted text-md-end">
            <div>&copy; <?= date('Y') ?> Confused man</div>
            <div>Empat anggota &middot; satu ruang kerja</div>
        </div>
    </div>
</footer>

<script src="bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/validasi.js"></script>
</body>
</html>
