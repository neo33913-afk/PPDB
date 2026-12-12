<?php
// includes/csrf.php
// Perlindungan CSRF. Pakai input_csrf() di setiap <form method="post">,
// lalu panggil wajib_post_dan_csrf() di awal file proses.
// Syarat: includes/auth.php sudah di-require (agar session aktif).

require_once __DIR__ . '/functions.php';

// Buat token acak sekali per session, lalu pakai ulang
function buat_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Hasilkan input hidden untuk ditaruh di dalam form
function input_csrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(buat_csrf_token()) . '">';
}

// Cocokkan token kiriman form dengan token di session
function verifikasi_csrf(): bool
{
    $token_session = $_SESSION['csrf_token'] ?? '';
    $token_kiriman = $_POST['csrf_token'] ?? '';

    if (!is_string($token_session) || !is_string($token_kiriman) || $token_session === '') {
        return false;
    }
    return hash_equals($token_session, $token_kiriman);
}

// Dipanggil di awal file proses: tolak jika bukan POST atau token salah
function wajib_post_dan_csrf(string $redirect_gagal): void
{
    if (!metode_post() || !verifikasi_csrf()) {
        set_flash('danger', 'Permintaan tidak valid atau formulir sudah kedaluwarsa. Silakan coba lagi.');
        redirect($redirect_gagal);
    }
}