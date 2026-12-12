<?php
// informasi.php
// Informasi PPDB: jadwal, syarat, kuota, dan kontak.
//
// PENTING: isi di bagian "DATA INFORMASI" di bawah adalah CONTOH.
// Ganti dengan data resmi sekolah sebelum aplikasi dipakai.

require_once __DIR__ . '/includes/auth.php';

// ---------------- DATA INFORMASI (GANTI SESUAI SEKOLAH) ----------------
$jadwal = [
    ['Gelombang 1', '4 Januari 2027 - 26 Februari 2027', 'Pendaftaran online'],
    ['Gelombang 2', '1 Maret 2027 - 30 April 2027',      'Pendaftaran online'],
    ['Pengumuman',  '10 Mei 2027',                       'Diumumkan oleh panitia'],
    ['Daftar ulang', '11 Mei 2027 - 21 Mei 2027',        'Datang langsung ke sekolah'],
];

$syarat = [
    'Lulusan SMP/MTs atau sederajat.',
    'Memiliki NISN (10 digit).',
    'Berusia maksimal 21 tahun pada 1 Juli 2027.',
    'Memiliki nomor HP aktif yang dapat dihubungi.',
    'Mengisi formulir pendaftaran online dengan data yang benar.',
];

$kuota = [
    'RPL' => 72,
    'TKJ' => 72,
];

$kontak = [
    'Telepon' => '0812-0000-0000',
    'Email'   => 'ppdb@namasekolah.sch.id',
    'Alamat'  => 'Jl. Contoh No. 1, Kota Anda',
    'Layanan' => 'Senin - Jumat, 08.00 - 15.00 WIB',
];
// -----------------------------------------------------------------------

$judul_halaman = 'Informasi PPDB';
$halaman_aktif = 'informasi';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container halaman">
    <div class="judul-halaman">
        <h1>Informasi PPDB <?= e(TAHUN_AJARAN) ?></h1>
        <p>Baca informasi berikut sebelum mengisi formulir pendaftaran.</p>
    </div>

    <?php tampilkan_flash(); ?>

    <section class="reveal" style="margin-bottom: 32px;">
        <h2>Jadwal Pendaftaran</h2>
        <div class="tabel-gulir">
            <table class="tabel-data tabel-jadwal">
                <thead>
                    <tr><th>Kegiatan</th><th>Tanggal</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                <?php foreach ($jadwal as $baris): ?>
                    <tr>
                        <td><?= e($baris[0]) ?></td>
                        <td><?= e($baris[1]) ?></td>
                        <td><?= e($baris[2]) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="grid-2" style="margin-bottom: 32px;">
        <section class="kartu reveal">
            <h2>Syarat Pendaftaran</h2>
            <ul class="daftar-centang">
                <?php foreach ($syarat as $butir): ?>
                    <li><?= e($butir) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="kartu reveal">
            <h2>Jurusan dan Kuota</h2>
            <?php foreach ($kuota as $kode => $jumlah): ?>
                <p>
                    <strong><?= e(nama_jurusan($kode)) ?></strong><br>
                    Kuota: <?= e($jumlah) ?> siswa
                </p>
            <?php endforeach; ?>
        </section>
    </div>

    <section class="kartu reveal" style="margin-bottom: 32px;">
        <h2>Kontak Panitia</h2>
        <div class="tabel-gulir">
            <table class="tabel-data">
                <?php foreach ($kontak as $nama => $isi): ?>
                    <tr><th><?= e($nama) ?></th><td><?= e($isi) ?></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>

    <div style="text-align: center;">
        <a class="btn btn-utama" href="<?= e(BASE_URL) ?>/pendaftaran.php">Lanjut ke Formulir Pendaftaran</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
