<?php
// login.php
// Halaman login admin. Tampilan sederhana, dipoles lebih lanjut di Tahap 6.

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

// Admin yang sudah login tidak perlu melihat form login lagi
if (sudah_login()) {
    redirect('admin/dashboard.php');
}

$terkunci = login_terkunci();

$judul_halaman = 'Login Admin';
$halaman_aktif = 'login';
$kelas_body    = 'halaman-login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container halaman login-kartu">
    <div class="judul-halaman" style="text-align:center;">
        <h1>Login Admin</h1>
        <p>Khusus panitia PPDB.</p>
    </div>

    <?php tampilkan_flash(); ?>

    <?php if ($terkunci): ?>
        <div class="alert alert-danger" role="alert">Login dikunci sementara. Coba lagi dalam <?= e(sisa_menit_kunci()) ?> menit.</div>
    <?php endif; ?>

    <form class="form-kartu" method="post" action="<?= e(BASE_URL) ?>/proses/login.php" data-sekali-kirim>
        <?= input_csrf() ?>

        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" autocomplete="username" required>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="input-grup">
                <input type="password" id="password" name="password" maxlength="200" autocomplete="current-password" required>
                <button type="button" class="btn-lihat" data-toggle-password="password">Lihat</button>
            </div>
        </div>

        <button type="submit" class="btn btn-biru btn-blok">Masuk</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
