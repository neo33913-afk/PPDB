<?php
// includes/auth.php
// Session aman, proteksi halaman admin, dan pembatasan percobaan login.
// Setiap halaman/proses WAJIB me-require file ini lebih dulu agar session aktif.

require_once __DIR__ . '/functions.php';

// ---------------------------------------------------------------
// SESSION
// ---------------------------------------------------------------

function mulai_session_aman(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');  // tolak session ID buatan pihak lain
    ini_set('session.use_only_cookies', '1'); // session ID tidak boleh lewat URL

    session_name('PPDBSESSID');
    session_set_cookie_params([
        'lifetime' => 0,                       // hilang saat browser ditutup
        'path'     => BASE_URL . '/',
        'httponly' => true,                    // tidak bisa dibaca JavaScript
        'samesite' => 'Lax',                   // dasar perlindungan CSRF
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

mulai_session_aman();

// Hapus total session beserta cookie-nya (dipakai saat logout)
function hancurkan_session(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'],
        ]);
    }
    session_destroy();
}

// Hapus data login saja (dipakai saat sesi habis, agar pesan flash tetap bisa tampil)
function hapus_data_login(): void
{
    unset(
        $_SESSION['user_id'],
        $_SESSION['username'],
        $_SESSION['nama_lengkap'],
        $_SESSION['role'],
        $_SESSION['aktivitas_terakhir'],
        $_SESSION['csrf_token']
    );
}

// ---------------------------------------------------------------
// PROTEKSI HALAMAN
// ---------------------------------------------------------------

function sudah_login(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['role']);
}

// Wajib login dan sesi belum kedaluwarsa. Jika tidak, arahkan ke halaman login.
function cek_login(): void
{
    if (!sudah_login()) {
        set_flash('warning', 'Silakan login terlebih dahulu.');
        redirect('login.php');
    }

    $terakhir = (int) ($_SESSION['aktivitas_terakhir'] ?? 0);
    if (time() - $terakhir > SESSION_TIMEOUT) {
        hapus_data_login();
        set_flash('warning', 'Sesi berakhir karena tidak ada aktivitas. Silakan login kembali.');
        redirect('login.php');
    }

    $_SESSION['aktivitas_terakhir'] = time();
}

// Batasi akses berdasarkan role. Role tidak cocok = 403.
function cek_role(string $role_wajib): void
{
    if (($_SESSION['role'] ?? '') !== $role_wajib) {
        http_response_code(403);
        exit('Akses ditolak.');
    }
}

// Satu panggilan untuk semua halaman dan proses khusus admin
function cek_admin(): void
{
    cek_login();
    cek_role('admin');
}

// ---------------------------------------------------------------
// PEMBATASAN PERCOBAAN LOGIN (berbasis session)
// ---------------------------------------------------------------

function login_terkunci(): bool
{
    return (int) ($_SESSION['login_kunci_sampai'] ?? 0) > time();
}

function sisa_menit_kunci(): int
{
    $sisa_detik = (int) ($_SESSION['login_kunci_sampai'] ?? 0) - time();
    return max(1, (int) ceil($sisa_detik / 60));
}

function catat_login_gagal(): void
{
    $_SESSION['login_gagal'] = (int) ($_SESSION['login_gagal'] ?? 0) + 1;

    if ($_SESSION['login_gagal'] >= MAKS_LOGIN_GAGAL) {
        $_SESSION['login_kunci_sampai'] = time() + DURASI_KUNCI_LOGIN;
        $_SESSION['login_gagal']        = 0;
    }
}

function reset_login_gagal(): void
{
    unset($_SESSION['login_gagal'], $_SESSION['login_kunci_sampai']);
}