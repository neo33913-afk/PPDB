<?php
// includes/header.php
// Pembuka halaman publik: <head>, menu atas, dan pembuka <main>.
//
// Cara pakai di setiap halaman publik (setelah require auth.php):
//   $judul_halaman = 'Judul Halaman';
//   $halaman_aktif = 'beranda';      // beranda | informasi | daftar | login
//   $kelas_body    = '';             // opsional, kelas CSS tambahan untuk <body>
//   require_once __DIR__ . '/includes/header.php';
//
// Halaman yang memanggil file ini WAJIB sudah me-require includes/auth.php.

$judul_halaman = $judul_halaman ?? NAMA_APLIKASI;
$halaman_aktif = $halaman_aktif ?? '';
$kelas_body    = $kelas_body ?? '';

// Logo opsional: taruh file assets/images/logo.png, otomatis tampil.
$logo_file = '';
foreach (['logo.png', 'logo.jpg', 'logo.jpeg', 'logo.webp'] as $nama_logo) {
    if (is_file(__DIR__ . '/../assets/images/' . $nama_logo)) {
        $logo_file = $nama_logo;
        break;
    }
}
$logo_ada = $logo_file !== '';

// Tampilkan pesan flash (sekali tampil), jika ada.
function tampilkan_flash(): void
{
    $flash = ambil_flash();
    if ($flash) {
        echo '<div class="alert alert-' . e($flash['tipe']) . '" role="alert">'
            . e($flash['pesan']) . '</div>';
    }
}

// Kelas "aktif" untuk menu yang sedang dibuka.
function kelas_menu(string $nama, string $aktif): string
{
    return $nama === $aktif ? ' class="aktif" aria-current="page"' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul_halaman) ?> - <?= e(NAMA_APLIKASI) ?></title>
    <script>document.documentElement.className += ' js';</script>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/animation.css">
</head>
<body class="<?= e($kelas_body) ?>">
<a class="lewati" href="#konten">Lewati ke konten</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(BASE_URL) ?>/index.php">
            <?php if ($logo_ada): ?>
                <img class="brand-logo" src="<?= e(BASE_URL) ?>/assets/images/<?= e($logo_file) ?>" alt="Logo <?= e(NAMA_SEKOLAH) ?>">
            <?php else: ?>
                <span class="brand-logo brand-logo-teks" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(NAMA_SEKOLAH, 0, 1))) ?></span>
            <?php endif; ?>
            <span class="brand-teks">
                <strong>PPDB <?= e(TAHUN_AJARAN) ?></strong>
                <small><?= e(NAMA_SEKOLAH) ?></small>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-utama">
            <span></span><span></span><span></span>
        </button>

        <nav id="menu-utama" class="nav" aria-label="Menu utama">
            <a href="<?= e(BASE_URL) ?>/index.php"<?= kelas_menu('beranda', $halaman_aktif) ?>>Beranda</a>
            <a href="<?= e(BASE_URL) ?>/informasi.php"<?= kelas_menu('informasi', $halaman_aktif) ?>>Informasi</a>
            <a href="<?= e(BASE_URL) ?>/pendaftaran.php"<?= kelas_menu('daftar', $halaman_aktif) ?>>Daftar</a>
            <?php if (sudah_login()): ?>
                <a class="nav-admin" href="<?= e(BASE_URL) ?>/admin/dashboard.php">Dashboard Admin</a>
            <?php else: ?>
                <a class="nav-admin<?= $halaman_aktif === 'login' ? ' aktif' : '' ?>" href="<?= e(BASE_URL) ?>/login.php">Login Admin</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main id="konten" class="main">
