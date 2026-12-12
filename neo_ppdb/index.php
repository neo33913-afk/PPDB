<?php
// index.php
// Beranda: ringkasan PPDB, pilihan jurusan, dan alur pendaftaran.

require_once __DIR__ . '/includes/auth.php';

$judul_halaman = 'Beranda';
$halaman_aktif = 'beranda';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <span class="label">Pendaftaran Dibuka &middot; Tahun Ajaran <?= e(TAHUN_AJARAN) ?></span>
        <h1>Penerimaan Peserta Didik Baru<br><?= e(NAMA_SEKOLAH) ?></h1>
        <p>Daftarkan diri Anda secara online. Isi formulir, periksa data, lalu kirim. Prosesnya hanya beberapa menit.</p>
        <div class="hero-aksi">
            <a class="btn btn-utama" href="<?= e(BASE_URL) ?>/pendaftaran.php">Daftar Sekarang</a>
            <a class="btn btn-garis-terang" href="<?= e(BASE_URL) ?>/informasi.php">Lihat Informasi</a>
        </div>
    </div>
</section>

<section class="seksi">
    <div class="container">
        <div class="judul-seksi reveal">
            <h2>Pilihan Jurusan</h2>
            <p>Dua program keahlian di bidang teknologi informasi dan komunikasi.</p>
        </div>
        <div class="grid-2">
            <article class="kartu reveal">
                <span class="kode">RPL</span>
                <h3>Rekayasa Perangkat Lunak</h3>
                <p>Belajar membuat aplikasi web, aplikasi mobile, dan basis data, mulai dari merancang hingga menguji program.</p>
            </article>
            <article class="kartu reveal">
                <span class="kode">TKJ</span>
                <h3>Teknik Komputer dan Jaringan</h3>
                <p>Belajar merakit dan merawat komputer, membangun jaringan, mengelola server, dan menjaga keamanan jaringan.</p>
            </article>
        </div>
    </div>
</section>

<section class="seksi seksi-putih">
    <div class="container">
        <div class="judul-seksi reveal">
            <h2>Alur Pendaftaran</h2>
            <p>Empat langkah mudah untuk mendaftar.</p>
        </div>
        <div class="grid-4">
            <div class="kartu langkah reveal">
                <span class="nomor">1</span>
                <h3>Baca Informasi</h3>
                <p>Pelajari syarat dan jadwal pendaftaran.</p>
            </div>
            <div class="kartu langkah reveal">
                <span class="nomor">2</span>
                <h3>Isi Formulir</h3>
                <p>Lengkapi data diri, asal sekolah, dan pilih jurusan.</p>
            </div>
            <div class="kartu langkah reveal">
                <span class="nomor">3</span>
                <h3>Periksa Data</h3>
                <p>Cek ringkasan data, lalu tekan konfirmasi.</p>
            </div>
            <div class="kartu langkah reveal">
                <span class="nomor">4</span>
                <h3>Simpan Bukti</h3>
                <p>Cetak bukti pendaftaran sebagai arsip Anda.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container reveal">
        <h2>Siap bergabung?</h2>
        <p>Pastikan NISN dan nomor HP Anda sudah benar sebelum mendaftar.</p>
        <a class="btn btn-biru" href="<?= e(BASE_URL) ?>/pendaftaran.php">Mulai Mendaftar</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
