<?php
// includes/admin_menu.php
// Menu + pesan flash untuk semua halaman admin. SEMENTARA, diganti sidebar di Tahap 6.
// Syarat: halaman sudah me-require includes/auth.php dan includes/csrf.php.

$flash_menu = ambil_flash();
?>
<nav class="menu">
    <a href="<?= e(BASE_URL) ?>/admin/dashboard.php">Dashboard</a>
    <a href="<?= e(BASE_URL) ?>/admin/pendaftaran.php">Data Pendaftaran</a>
    <a href="<?= e(BASE_URL) ?>/admin/profil.php">Profil</a>

    <form method="post" action="<?= e(BASE_URL) ?>/proses/logout.php">
        <?= input_csrf() ?>
        <button type="submit">Logout</button>
    </form>
</nav>

<?php if ($flash_menu): ?>
    <div class="pesan <?= e($flash_menu['tipe']) ?>"><?= e($flash_menu['pesan']) ?></div>
<?php endif; ?>