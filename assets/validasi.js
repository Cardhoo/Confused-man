/*
 * assets/validasi.js
 * ---------------------------------------------------------------
 * Validasi form sisi klien dengan JavaScript dasar:
 *   - document.getElementById
 *   - if / else
 *   - alert() dan focus()
 *   - return false untuk membatalkan submit
 *
 * Fungsi dipanggil lewat atribut onsubmit pada masing-masing form.
 * Validasi PHP di server tetap berjalan sebagai lapis kedua.
 * ---------------------------------------------------------------
 */

function validasiRegistrasi() {
    var nama = document.getElementById('nama');
    var username = document.getElementById('username');
    var password = document.getElementById('password');
    var konfirmasi = document.getElementById('konfirmasi');

    if (nama.value.trim() === '') {
        alert('Nama lengkap wajib diisi.');
        nama.focus();
        return false;
    }

    if (username.value.trim().length < 3) {
        alert('Username minimal 3 karakter.');
        username.focus();
        return false;
    }

    if (password.value.length < 6) {
        alert('Password minimal 6 karakter.');
        password.focus();
        return false;
    }

    if (konfirmasi.value.length < 6) {
        alert('Konfirmasi password wajib diisi minimal 6 karakter.');
        konfirmasi.focus();
        return false;
    }

    if (password.value !== konfirmasi.value) {
        alert('Konfirmasi password tidak sama dengan password.');
        konfirmasi.focus();
        return false;
    }

    return true;
}

function validasiLogin() {
    var username = document.getElementById('username');
    var password = document.getElementById('password');

    if (username.value.trim() === '') {
        alert('Username wajib diisi.');
        username.focus();
        return false;
    }

    if (password.value === '') {
        alert('Password wajib diisi.');
        password.focus();
        return false;
    }

    return true;
}

function validasiProject() {
    var judul = document.getElementById('judul');
    var deskripsi = document.getElementById('deskripsi');
    var teknologi = document.getElementById('teknologi');
    var tipe = document.getElementById('tipe');
    var link = document.getElementById('link');

    if (judul.value.trim() === '') {
        alert('Judul project wajib diisi.');
        judul.focus();
        return false;
    }

    if (deskripsi.value.trim() === '') {
        alert('Deskripsi project wajib diisi.');
        deskripsi.focus();
        return false;
    }

    if (teknologi.value.trim() === '') {
        alert('Teknologi wajib diisi.');
        teknologi.focus();
        return false;
    }

    var linkValue = link.value.trim();
    if (linkValue === '') {
        alert('Link project wajib diisi.');
        link.focus();
        return false;
    }

    if (linkValue.indexOf('http://') !== 0 && linkValue.indexOf('https://') !== 0) {
        alert('Link project harus diawali http:// atau https://.');
        link.focus();
        return false;
    }

    var linkKecil = linkValue.toLowerCase();
    var hostGithub = linkKecil.indexOf('://github.com') !== -1
        || linkKecil.indexOf('://www.github.com') !== -1
        || linkKecil.indexOf('://gist.github.com') !== -1;

    if (tipe.value === 'GitHub' && !hostGithub) {
        alert('Link project GitHub harus memakai domain github.com.');
        link.focus();
        return false;
    }

    if (tipe.value === 'Web' && hostGithub) {
        alert('Project Web tidak boleh memakai link github.com.');
        link.focus();
        return false;
    }

    return true;
}
