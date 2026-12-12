<?php
// konfirmasi.php
// Ringkasan data sebelum disimpan.

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

$data = $_SESSION['data_pendaftaran'] ?? null;

// Halaman ini hanya bisa dibuka setelah form valid dikirim
if (!is_array($data)) {
    set_flash('warning', 'Silakan isi formulir pendaftaran terlebih dahulu.');
    redirect('pendaftaran.php');
}

$judul_halaman = 'Konfirmasi Pendaftaran';
$halaman_aktif = 'daftar';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container halaman">
    <div class="halaman-sempit">
        <div class="judul-halaman">
            <h1>Konfirmasi Data Pendaftaran</h1>
            <p>Periksa kembali data Anda. Data belum tersimpan sebelum Anda menekan tombol konfirmasi.</p>
        </div>

        <?php tampilkan_flash(); ?>

        <div class="form-kartu">
            <div class="tabel-gulir">
                <table class="tabel-data">
                    <tr><th>Nama Lengkap</th><td><?= e($data['nama_lengkap']) ?></td></tr>
                    <tr><th>NISN</th><td><?= e($data['nisn']) ?></td></tr>
                    <tr><th>Tempat, Tanggal Lahir</th><td><?= e($data['tempat_lahir']) ?>, <?= e(format_tanggal($data['tanggal_lahir'])) ?></td></tr>
                    <tr><th>Jenis Kelamin</th><td><?= e(nama_jenis_kelamin($data['jenis_kelamin'])) ?></td></tr>
                    <tr><th>Alamat</th><td><?= nl2br(e($data['alamat'])) ?></td></tr>
                    <tr><th>Asal Sekolah</th><td><?= e($data['asal_sekolah']) ?></td></tr>
                    <tr><th>Nomor HP</th><td><?= e($data['no_hp']) ?></td></tr>
                    <tr><th>Jurusan Pilihan</th><td><?= e(nama_jurusan($data['jurusan'])) ?></td></tr>
                </table>
            </div>

            <div class="catatan">Pastikan NISN dan nomor HP sudah benar. Panitia akan menghubungi Anda melalui nomor tersebut.</div>

            <div class="form-aksi">
                <form method="post" action="<?= e(BASE_URL) ?>/proses/simpan_pendaftaran.php" data-sekali-kirim>
                    <?= input_csrf() ?>
                    <button type="submit" class="btn btn-utama">Konfirmasi Pendaftaran</button>
                </form>
                <a class="btn btn-garis" href="<?= e(BASE_URL) ?>/pendaftaran.php">Kembali dan Ubah Data</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
