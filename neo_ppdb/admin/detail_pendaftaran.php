<?php
// admin/detail_pendaftaran.php
// Detail satu pendaftar. Tampilan SEMENTARA (Tahap 6).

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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pendaftar - <?= e(NAMA_APLIKASI) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/admin_menu.php'; ?>

    <main>
        <h2>Detail Pendaftar</h2>

        <table class="data">
            <tr><td class="label">Nama Lengkap</td><td><?= e($data['nama_lengkap']) ?></td></tr>
            <tr><td class="label">NISN</td><td><?= e($data['nisn']) ?></td></tr>
            <tr><td class="label">Tempat, Tanggal Lahir</td><td><?= e($data['tempat_lahir']) ?>, <?= e(format_tanggal($data['tanggal_lahir'])) ?></td></tr>
            <tr><td class="label">Jenis Kelamin</td><td><?= e(nama_jenis_kelamin($data['jenis_kelamin'])) ?></td></tr>
            <tr><td class="label">Alamat</td><td><?= nl2br(e($data['alamat'])) ?></td></tr>
            <tr><td class="label">Asal Sekolah</td><td><?= e($data['asal_sekolah']) ?></td></tr>
            <tr><td class="label">Nomor HP</td><td><?= e($data['no_hp']) ?></td></tr>
            <tr><td class="label">Jurusan Pilihan</td><td><?= e(nama_jurusan($data['jurusan'])) ?></td></tr>
            <tr><td class="label">Waktu Daftar</td><td><?= e(format_waktu($data['created_at'])) ?></td></tr>
            <tr><td class="label">Terakhir Diubah</td><td><?= e(format_waktu($data['updated_at'])) ?></td></tr>
        </table>

        <p>
            <a class="tombol" href="<?= e(BASE_URL) ?>/admin/pendaftaran.php">Kembali</a>
            <a class="tombol" href="<?= e(BASE_URL) ?>/admin/edit_pendaftaran.php?id=<?= (int) $data['id'] ?>">Edit</a>
            <form method="post" action="<?= e(BASE_URL) ?>/proses/hapus_pendaftaran.php" class="inline"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                <?= input_csrf() ?>
                <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
                <button type="submit">Hapus</button>
            </form>
        </p>
    </main>
</body>
</html>