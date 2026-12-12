<?php
// pendaftaran.php
// Formulir pendaftaran calon siswa.

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

// Error dan isian lama (jika validasi gagal) dibaca sekali lalu dihapus.
// Jika tidak ada, pakai data dari halaman konfirmasi (tombol "Kembali").
$error = $_SESSION['form_error'] ?? [];
$lama  = $_SESSION['form_lama'] ?? ($_SESSION['data_pendaftaran'] ?? []);
unset($_SESSION['form_error'], $_SESSION['form_lama']);

// Kelas CSS untuk field yang gagal validasi di server
function kelas_invalid(array $error, string $field): string
{
    return isset($error[$field]) ? ' is-invalid' : '';
}

$judul_halaman = 'Formulir Pendaftaran';
$halaman_aktif = 'daftar';
$js_tambahan   = ['form.js'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="container halaman">
    <div class="halaman-sempit" style="max-width: 820px;">
        <div class="judul-halaman">
            <h1>Formulir Pendaftaran PPDB</h1>
            <p>Isi data dengan benar sesuai dokumen resmi. Kolom bertanda <span class="wajib" style="color:#b00020">*</span> wajib diisi.</p>
        </div>

        <?php tampilkan_flash(); ?>

        <!-- novalidate: pesan error ditangani form.js dan server, bukan bubble bawaan browser.
             data-validasi: aktifkan form.js. Hapus atribut ini lewat F12 untuk menguji validasi server. -->
        <form class="form-kartu" method="post" action="<?= e(BASE_URL) ?>/proses/daftar.php" novalidate data-validasi>
            <?= input_csrf() ?>

            <div class="form-grid">
                <div class="field penuh" data-field="nama_lengkap">
                    <label for="nama_lengkap">Nama Lengkap <span class="wajib">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" autocomplete="name"
                           class="<?= trim(kelas_invalid($error, 'nama_lengkap')) ?>"
                           value="<?= nilai_lama($lama, 'nama_lengkap') ?>">
                    <?= pesan_error_field($error, 'nama_lengkap') ?>
                </div>

                <div class="field" data-field="nisn">
                    <label for="nisn">NISN <span class="wajib">*</span></label>
                    <input type="text" id="nisn" name="nisn" maxlength="10" inputmode="numeric"
                           class="<?= trim(kelas_invalid($error, 'nisn')) ?>"
                           value="<?= nilai_lama($lama, 'nisn') ?>">
                    <div class="bantuan">10 digit angka.</div>
                    <?= pesan_error_field($error, 'nisn') ?>
                </div>

                <div class="field" data-field="no_hp">
                    <label for="no_hp">Nomor HP <span class="wajib">*</span></label>
                    <input type="tel" id="no_hp" name="no_hp" maxlength="20" placeholder="081234567890" autocomplete="tel"
                           class="<?= trim(kelas_invalid($error, 'no_hp')) ?>"
                           value="<?= nilai_lama($lama, 'no_hp') ?>">
                    <?= pesan_error_field($error, 'no_hp') ?>
                </div>

                <div class="field" data-field="tempat_lahir">
                    <label for="tempat_lahir">Tempat Lahir <span class="wajib">*</span></label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" maxlength="50"
                           class="<?= trim(kelas_invalid($error, 'tempat_lahir')) ?>"
                           value="<?= nilai_lama($lama, 'tempat_lahir') ?>">
                    <?= pesan_error_field($error, 'tempat_lahir') ?>
                </div>

                <div class="field" data-field="tanggal_lahir">
                    <label for="tanggal_lahir">Tanggal Lahir <span class="wajib">*</span></label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" max="<?= e(date('Y-m-d')) ?>"
                           class="<?= trim(kelas_invalid($error, 'tanggal_lahir')) ?>"
                           value="<?= nilai_lama($lama, 'tanggal_lahir') ?>">
                    <?= pesan_error_field($error, 'tanggal_lahir') ?>
                </div>

                <div class="field penuh" data-field="jenis_kelamin">
                    <span class="label-grup" id="label-jk">Jenis Kelamin <span class="wajib">*</span></span>
                    <div class="pilihan-radio" role="radiogroup" aria-labelledby="label-jk">
                        <label>
                            <input type="radio" name="jenis_kelamin" value="L" <?= ($lama['jenis_kelamin'] ?? '') === 'L' ? 'checked' : '' ?>>
                            Laki-laki
                        </label>
                        <label>
                            <input type="radio" name="jenis_kelamin" value="P" <?= ($lama['jenis_kelamin'] ?? '') === 'P' ? 'checked' : '' ?>>
                            Perempuan
                        </label>
                    </div>
                    <?= pesan_error_field($error, 'jenis_kelamin') ?>
                </div>

                <div class="field penuh" data-field="alamat">
                    <label for="alamat">Alamat <span class="wajib">*</span></label>
                    <textarea id="alamat" name="alamat" rows="3" maxlength="500" autocomplete="street-address"
                              class="<?= trim(kelas_invalid($error, 'alamat')) ?>"><?= nilai_lama($lama, 'alamat') ?></textarea>
                    <?= pesan_error_field($error, 'alamat') ?>
                </div>

                <div class="field" data-field="asal_sekolah">
                    <label for="asal_sekolah">Asal Sekolah <span class="wajib">*</span></label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" maxlength="100"
                           class="<?= trim(kelas_invalid($error, 'asal_sekolah')) ?>"
                           value="<?= nilai_lama($lama, 'asal_sekolah') ?>">
                    <?= pesan_error_field($error, 'asal_sekolah') ?>
                </div>

                <div class="field" data-field="jurusan">
                    <label for="jurusan">Jurusan Pilihan <span class="wajib">*</span></label>
                    <select id="jurusan" name="jurusan" class="<?= trim(kelas_invalid($error, 'jurusan')) ?>">
                        <option value="">-- Pilih jurusan --</option>
                        <option value="RPL" <?= ($lama['jurusan'] ?? '') === 'RPL' ? 'selected' : '' ?>><?= e(nama_jurusan('RPL')) ?></option>
                        <option value="TKJ" <?= ($lama['jurusan'] ?? '') === 'TKJ' ? 'selected' : '' ?>><?= e(nama_jurusan('TKJ')) ?></option>
                    </select>
                    <?= pesan_error_field($error, 'jurusan') ?>
                </div>
            </div>

            <div class="form-aksi">
                <button type="submit" class="btn btn-utama">Lanjut ke Konfirmasi</button>
                <a class="btn btn-garis" href="<?= e(BASE_URL) ?>/informasi.php">Lihat Informasi</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
