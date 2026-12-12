<?php
// admin/edit_pendaftaran.php
// Form ubah data pendaftar. Tampilan SEMENTARA (Tahap 6).
// Catatan: isian form ini mirip pendaftaran.php. Saat desain final dibuat
// (Tahap 5-6), keduanya digabung menjadi satu potongan form bersama.

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

cek_admin();

$id   = ambil_id_get();
$data = $id > 0 ? cari_pendaftaran($pdo, $id) : null;

if ($data === null) {
    set_flash('danger', 'Data pendaftar tidak ditemukan.');
    redirect('admin/pendaftaran.php');
}

// Error dan isian lama hanya dipakai jika memang berasal dari data yang sama
if (($_SESSION['edit_id'] ?? 0) === $id) {
    $error = $_SESSION['edit_error'] ?? [];
    $lama  = $_SESSION['edit_lama'] ?? $data;
} else {
    $error = [];
    $lama  = $data;
}
unset($_SESSION['edit_id'], $_SESSION['edit_error'], $_SESSION['edit_lama']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pendaftar - <?= e(NAMA_APLIKASI) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/admin_menu.php'; ?>

    <main>
        <h2>Edit Data Pendaftar</h2>

        <!-- novalidate: validasi browser dimatikan sementara agar validasi server bisa diuji -->
        <form method="post" action="<?= e(BASE_URL) ?>/proses/update_pendaftaran.php" novalidate>
            <?= input_csrf() ?>
            <input type="hidden" name="id" value="<?= (int) $id ?>">

            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?= nilai_lama($lama, 'nama_lengkap') ?>">
            <?= pesan_error_field($error, 'nama_lengkap') ?>

            <label for="nisn">NISN (10 digit)</label>
            <input type="text" id="nisn" name="nisn" maxlength="10" inputmode="numeric" value="<?= nilai_lama($lama, 'nisn') ?>">
            <?= pesan_error_field($error, 'nisn') ?>

            <label for="tempat_lahir">Tempat Lahir</label>
            <input type="text" id="tempat_lahir" name="tempat_lahir" maxlength="50" value="<?= nilai_lama($lama, 'tempat_lahir') ?>">
            <?= pesan_error_field($error, 'tempat_lahir') ?>

            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" max="<?= e(date('Y-m-d')) ?>" value="<?= nilai_lama($lama, 'tanggal_lahir') ?>">
            <?= pesan_error_field($error, 'tanggal_lahir') ?>

            <label>Jenis Kelamin</label>
            <label class="pilihan">
                <input type="radio" name="jenis_kelamin" value="L" <?= ($lama['jenis_kelamin'] ?? '') === 'L' ? 'checked' : '' ?>> Laki-laki
            </label>
            <label class="pilihan">
                <input type="radio" name="jenis_kelamin" value="P" <?= ($lama['jenis_kelamin'] ?? '') === 'P' ? 'checked' : '' ?>> Perempuan
            </label>
            <?= pesan_error_field($error, 'jenis_kelamin') ?>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="500"><?= nilai_lama($lama, 'alamat') ?></textarea>
            <?= pesan_error_field($error, 'alamat') ?>

            <label for="asal_sekolah">Asal Sekolah</label>
            <input type="text" id="asal_sekolah" name="asal_sekolah" maxlength="100" value="<?= nilai_lama($lama, 'asal_sekolah') ?>">
            <?= pesan_error_field($error, 'asal_sekolah') ?>

            <label for="no_hp">Nomor HP</label>
            <input type="tel" id="no_hp" name="no_hp" maxlength="20" value="<?= nilai_lama($lama, 'no_hp') ?>">
            <?= pesan_error_field($error, 'no_hp') ?>

            <label for="jurusan">Jurusan Pilihan</label>
            <select id="jurusan" name="jurusan">
                <option value="">-- Pilih jurusan --</option>
                <option value="RPL" <?= ($lama['jurusan'] ?? '') === 'RPL' ? 'selected' : '' ?>><?= e(nama_jurusan('RPL')) ?></option>
                <option value="TKJ" <?= ($lama['jurusan'] ?? '') === 'TKJ' ? 'selected' : '' ?>><?= e(nama_jurusan('TKJ')) ?></option>
            </select>
            <?= pesan_error_field($error, 'jurusan') ?>

            <p>
                <button type="submit">Simpan Perubahan</button>
                <a class="tombol" href="<?= e(BASE_URL) ?>/admin/detail_pendaftaran.php?id=<?= (int) $id ?>">Batal</a>
            </p>
        </form>
    </main>
</body>
</html>