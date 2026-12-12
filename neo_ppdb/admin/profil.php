<?php
// admin/profil.php
// Data admin yang sedang login + form ubah password. Tampilan SEMENTARA (Tahap 6).

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

cek_admin();

$stmt = $pdo->prepare('SELECT username, nama_lengkap, role, created_at FROM users WHERE id = :id');
$stmt->execute([':id' => (int) $_SESSION['user_id']]);
$user = $stmt->fetch();

// Akun sudah tidak ada di database: akhiri sesi
if (!$user) {
    hapus_data_login();
    set_flash('danger', 'Akun tidak ditemukan. Silakan login kembali.');
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Admin - <?= e(NAMA_APLIKASI) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/admin_menu.php'; ?>

    <main>
        <h2>Profil Admin</h2>

        <table class="data">
            <tr><td class="label">Nama Lengkap</td><td><?= e($user['nama_lengkap']) ?></td></tr>
            <tr><td class="label">Username</td><td><?= e($user['username']) ?></td></tr>
            <tr><td class="label">Role</td><td><?= e($user['role']) ?></td></tr>
            <tr><td class="label">Akun Dibuat</td><td><?= e(format_waktu($user['created_at'])) ?></td></tr>
        </table>

        <div class="kartu">
            <h3>Ubah Password</h3>
            <form method="post" action="<?= e(BASE_URL) ?>/proses/ubah_password.php">
                <?= input_csrf() ?>

                <label for="password_lama">Password Lama</label>
                <input type="password" id="password_lama" name="password_lama" autocomplete="current-password">

                <label for="password_baru">Password Baru (8-72 karakter)</label>
                <input type="password" id="password_baru" name="password_baru" autocomplete="new-password">

                <label for="konfirmasi">Ulangi Password Baru</label>
                <input type="password" id="konfirmasi" name="konfirmasi" autocomplete="new-password">

                <p><button type="submit">Simpan Password</button></p>
            </form>
        </div>
    </main>
</body>
</html>