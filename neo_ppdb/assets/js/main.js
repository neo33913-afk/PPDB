/* assets/js/main.js
   Fungsi umum halaman publik: menu mobile, animasi gulir, tombol lihat password,
   pencegahan kirim ganda, dan tombol cetak. */
(function () {
    'use strict';

    // ---- Menu mobile ----
    var tombolMenu = document.querySelector('.nav-toggle');
    var menu = document.getElementById('menu-utama');
    if (tombolMenu && menu) {
        tombolMenu.addEventListener('click', function () {
            var terbuka = menu.classList.toggle('terbuka');
            tombolMenu.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
            tombolMenu.setAttribute('aria-label', terbuka ? 'Tutup menu' : 'Buka menu');
        });
    }

    // ---- Animasi muncul saat digulir ----
    var elemen = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var pengamat = new IntersectionObserver(function (daftar) {
            daftar.forEach(function (item) {
                if (item.isIntersecting) {
                    item.target.classList.add('tampak');
                    pengamat.unobserve(item.target);
                }
            });
        }, { threshold: 0.12 });
        elemen.forEach(function (el) { pengamat.observe(el); });
    } else {
        elemen.forEach(function (el) { el.classList.add('tampak'); });
    }

    // ---- Tombol lihat/sembunyikan password ----
    document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var input = document.getElementById(tombol.getAttribute('data-toggle-password'));
            if (!input) { return; }
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.textContent = tampil ? 'Sembunyi' : 'Lihat';
        });
    });

    // ---- Cegah kirim ganda: form dengan atribut data-sekali-kirim ----
    document.querySelectorAll('form[data-sekali-kirim]').forEach(function (form) {
        var tombol = form.querySelector('button[type="submit"]');
        if (!tombol) { return; }
        var teksAsli = tombol.textContent;

        form.addEventListener('submit', function (event) {
            // Tunggu sebentar: jika skrip validasi membatalkan pengiriman, tombol jangan dikunci.
            setTimeout(function () {
                if (!event.defaultPrevented) {
                    tombol.disabled = true;
                    tombol.textContent = 'Memproses...';
                }
            }, 0);
        });

        // Tombol "Back" browser bisa memulihkan halaman dari cache dalam keadaan terkunci
        window.addEventListener('pageshow', function () {
            tombol.disabled = false;
            tombol.textContent = teksAsli;
        });
    });

    // ---- Tombol cetak ----
    document.querySelectorAll('[data-cetak]').forEach(function (tombol) {
        tombol.addEventListener('click', function () { window.print(); });
    });
})();
