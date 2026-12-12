<?php
// hasil_pendaftaran.php
// Bukti pendaftaran. Data diambil dari session (bukan dari URL) agar data pribadi
// orang lain tidak bisa dilihat dengan menebak nomor ID.

require_once __DIR__ . '/includes/auth.php';

$hasil = $_SESSION['hasil_pendaftaran'] ?? null;

if (!is_array($hasil)) {
    set_flash('warning', 'Belum ada data pendaftaran yang tersimpan pada sesi ini.');
    redirect('pendaftaran.php');
}

$judul_halaman = 'Pendaftaran Berhasil';
$halaman_aktif = 'daftar';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container halaman">
    <div class="halaman-sempit">
        <div class="sukses-kepala">
            <div class="ikon-sukses" aria-hidden="true">&#10003;</div>
            <h1>Pendaftaran Berhasil</h1>
            <p>Data pendaftaran Anda sudah tersimpan. Panitia PPDB akan memproses data Anda.</p>
        </div>

        <div class="form-kartu">
            <h2>Bukti Pendaftaran PPDB <?= e(TAHUN_AJARAN) ?></h2>
            <p><?= e(NAMA_SEKOLAH) ?></p>

            <div class="tabel-gulir">
                <table class="tabel-data">
                    <tr><th>Nama Calon Siswa</th><td><?= e($hasil['nama_lengkap']) ?></td></tr>
                    <tr><th>NISN</th><td><?= e($hasil['nisn']) ?></td></tr>
                    <tr><th>Jurusan Pilihan</th><td><?= e(nama_jurusan($hasil['jurusan'])) ?></td></tr>
                    <tr><th>Waktu Pendaftaran</th><td><?= e($hasil['waktu']) ?></td></tr>
                </table>
            </div>

            <div class="catatan no-cetak">Simpan atau cetak bukti ini. Data hanya ditampilkan pada sesi browser ini.</div>

            <div class="form-aksi no-cetak">
                <button type="button" class="btn btn-biru" data-cetak>Cetak Bukti</button>
                <a class="btn btn-garis" href="<?= e(BASE_URL) ?>/pendaftaran.php">Daftarkan Calon Siswa Lain</a>
                <a class="btn btn-garis" href="<?= e(BASE_URL) ?>/index.php">Ke Beranda</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
