<?php
// admin/dashboard.php
// Halaman utama admin: statistik pendaftar. Tampilan SEMENTARA, didesain ulang di Tahap 6.

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

cek_admin(); // WAJIB di baris pertama setiap halaman admin

$stat = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(jurusan = 'RPL'), 0) AS rpl,
            COALESCE(SUM(jurusan = 'TKJ'), 0) AS tkj
     FROM pendaftaran"
)->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - <?= e(NAMA_APLIKASI) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/admin_menu.php'; ?>

    <main>
        <h2>Dashboard Admin</h2>
        <p>Halo, <b><?= e($_SESSION['nama_lengkap']) ?></b> (<?= e($_SESSION['username']) ?>, role: <?= e($_SESSION['role']) ?>)</p>

        <table class="data">
            <tr><th>Total Pendaftar</th><th>RPL</th><th>TKJ</th></tr>
            <tr>
                <td><?= (int) $stat['total'] ?></td>
                <td><?= (int) $stat['rpl'] ?></td>
                <td><?= (int) $stat['tkj'] ?></td>
            </tr>
        </table>
    </main>
</body>
</html>