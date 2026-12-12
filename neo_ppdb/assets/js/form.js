/* assets/js/form.js
   Validasi formulir pendaftaran di browser (kemudahan untuk pengguna).
   Aturannya SAMA dengan validasi server di includes/functions.php.
   Validasi server tetap yang utama: skrip ini bisa dimatikan atau dilewati penyerang.

   Untuk menguji validasi server tanpa halangan skrip ini, buka DevTools (F12) lalu
   hapus atribut data-validasi dari tag <form>. */
(function () {
    'use strict';

    var form = document.querySelector('form[data-validasi]');
    if (!form) { return; }

    var POLA_NAMA = /^[\p{L}\s.'\-]+$/u;
    var POLA_HP = /^(\+62|62|0)8[1-9][0-9]{7,10}$/;

    function panjang(teks) { return Array.from(teks).length; }

    function hariIni() {
        var d = new Date();
        var bulan = ('0' + (d.getMonth() + 1)).slice(-2);
        var hari = ('0' + d.getDate()).slice(-2);
        return d.getFullYear() + '-' + bulan + '-' + hari;
    }

    function tanggalAda(teks) {
        var cocok = /^(\d{4})-(\d{2})-(\d{2})$/.exec(teks);
        if (!cocok) { return false; }
        var tahun = parseInt(cocok[1], 10), bulan = parseInt(cocok[2], 10), hari = parseInt(cocok[3], 10);
        if (tahun < 1900) { return false; }
        var d = new Date(tahun, bulan - 1, hari);
        return d.getFullYear() === tahun && d.getMonth() === bulan - 1 && d.getDate() === hari;
    }

    // Tiap aturan mengembalikan pesan error, atau '' jika valid.
    var aturan = {
        nama_lengkap: function (v) {
            var n = panjang(v);
            if (v === '') { return 'Nama lengkap wajib diisi.'; }
            if (n < 3 || n > 100) { return 'Nama lengkap harus 3 sampai 100 karakter.'; }
            if (!POLA_NAMA.test(v)) { return 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.'; }
            return '';
        },
        nisn: function (v) {
            if (v === '') { return 'NISN wajib diisi.'; }
            if (!/^[0-9]{10}$/.test(v)) { return 'NISN harus terdiri dari 10 digit angka.'; }
            return '';
        },
        tempat_lahir: function (v) {
            var n = panjang(v);
            if (v === '') { return 'Tempat lahir wajib diisi.'; }
            if (n < 2 || n > 50) { return 'Tempat lahir harus 2 sampai 50 karakter.'; }
            if (!POLA_NAMA.test(v)) { return 'Tempat lahir hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.'; }
            return '';
        },
        tanggal_lahir: function (v) {
            if (v === '') { return 'Tanggal lahir wajib diisi.'; }
            if (!tanggalAda(v) || v > hariIni()) { return 'Tanggal lahir tidak valid.'; }
            return '';
        },
        jenis_kelamin: function (v) {
            if (v === '') { return 'Jenis kelamin wajib dipilih.'; }
            if (v !== 'L' && v !== 'P') { return 'Jenis kelamin tidak valid.'; }
            return '';
        },
        alamat: function (v) {
            var n = panjang(v);
            if (v === '') { return 'Alamat wajib diisi.'; }
            if (n < 5 || n > 500) { return 'Alamat harus 5 sampai 500 karakter.'; }
            return '';
        },
        asal_sekolah: function (v) {
            var n = panjang(v);
            if (v === '') { return 'Asal sekolah wajib diisi.'; }
            if (n < 3 || n > 100) { return 'Asal sekolah harus 3 sampai 100 karakter.'; }
            return '';
        },
        no_hp: function (v) {
            var bersih = v.replace(/[ \-]/g, '');
            if (bersih === '') { return 'Nomor HP wajib diisi.'; }
            if (!POLA_HP.test(bersih)) { return 'Nomor HP tidak valid. Contoh: 081234567890.'; }
            return '';
        },
        jurusan: function (v) {
            if (v === '') { return 'Jurusan wajib dipilih.'; }
            if (v !== 'RPL' && v !== 'TKJ') { return 'Jurusan tidak valid.'; }
            return '';
        }
    };

    function ambilNilai(nama) {
        var el = form.elements[nama];
        if (!el) { return ''; }
        return String(el.value || '').trim();
    }

    // Tampilkan atau hapus pesan error di bawah field
    function tampilkanError(nama, pesan) {
        var pembungkus = form.querySelector('.field[data-field="' + nama + '"]');
        if (!pembungkus) { return; }

        var kotakError = pembungkus.querySelector('.error');
        var kontrol = pembungkus.querySelectorAll('input, select, textarea');

        if (pesan) {
            if (!kotakError) {
                kotakError = document.createElement('div');
                kotakError.className = 'error';
                kotakError.setAttribute('role', 'alert');
                pembungkus.appendChild(kotakError);
            }
            kotakError.textContent = pesan;
            kontrol.forEach(function (el) {
                el.classList.add('is-invalid');
                el.setAttribute('aria-invalid', 'true');
            });
        } else {
            if (kotakError) { kotakError.remove(); }
            kontrol.forEach(function (el) {
                el.classList.remove('is-invalid');
                el.removeAttribute('aria-invalid');
            });
        }
    }

    function periksaField(nama) {
        var pesan = aturan[nama](ambilNilai(nama));
        tampilkanError(nama, pesan);
        return pesan === '';
    }

    // ---- Penyaring ketikan ----
    var inputNisn = form.elements['nisn'];
    if (inputNisn) {
        inputNisn.addEventListener('input', function () {
            inputNisn.value = inputNisn.value.replace(/[^0-9]/g, '');
        });
    }
    var inputHp = form.elements['no_hp'];
    if (inputHp) {
        inputHp.addEventListener('input', function () {
            inputHp.value = inputHp.value.replace(/[^0-9+ \-]/g, '');
        });
    }

    // ---- Periksa saat meninggalkan field, dan saat mengetik jika sudah ada error ----
    Object.keys(aturan).forEach(function (nama) {
        var pembungkus = form.querySelector('.field[data-field="' + nama + '"]');
        if (!pembungkus) { return; }

        pembungkus.addEventListener('focusout', function () { periksaField(nama); });

        var perbarui = function () {
            if (pembungkus.querySelector('.error')) { periksaField(nama); }
        };
        pembungkus.addEventListener('input', perbarui);
        pembungkus.addEventListener('change', perbarui);
    });

    // ---- Periksa semua field saat form dikirim ----
    form.addEventListener('submit', function (event) {
        var pertamaSalah = null;

        Object.keys(aturan).forEach(function (nama) {
            if (!periksaField(nama) && pertamaSalah === null) {
                pertamaSalah = nama;
            }
        });

        if (pertamaSalah !== null) {
            event.preventDefault();
            var target = form.querySelector('[name="' + pertamaSalah + '"]');
            if (target) {
                target.focus();
                target.scrollIntoView({ block: 'center', behavior: 'smooth' });
            }
        }
    });
})();
