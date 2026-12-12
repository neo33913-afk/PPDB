<?php
// proses/ubah_password.php
// Admin mengganti password miliknya sendiri.

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

cek_admin();
wajib_post_dan_csrf('admin/profil.php');

// Password tidak di-trim atau dibersihkan: spasi bisa menjadi bagian dari password
$lama       = is_string($_POST['password_lama'] ?? null) ? $_POST['password_lama'] : '';
$baru       = is_string($_POST['password_baru'] ?? null) ? $_POST['password_baru'] : '';
$konfirmasi = is_string($_POST['konfirmasi'] ?? null) ? $_POST['konfirmasi'] : '';

$error = [];

if ($lama === '' || $baru === '' || $konfirmasi === '') {
    $error[] = 'Semua kolom password wajib diisi.';
} else {
    // bcrypt hanya membaca 72 byte pertama, jadi batasnya 72
    if (strlen($baru) < 8) {
        $error[] = 'Password baru minimal 8 karakter.';
    } elseif (strlen($baru) > 72) {
        $error[] = 'Password baru maksimal 72 karakter.';
    } elseif ($baru === $lama) {
        $error[] = 'Password baru tidak boleh sama dengan password lama.';
    }

    if ($baru !== $konfirmasi) {
        $error[] = 'Konfirmasi password tidak cocok.';
    }
}

// Periksa password lama hanya jika isian lain sudah benar
if (!$error) {
    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = :id');
    $stmt->execute([':id' => (int) $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($lama, $user['password'])) {
        $error[] = 'Password lama salah.';
    }
}

if ($error) {
    set_flash('danger', implode(' ', $error));
    redirect('admin/profil.php');
}

$stmt = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
$stmt->execute([
    ':password' => password_hash($baru, PASSWORD_DEFAULT),
    ':id'       => (int) $_SESSION['user_id'],
]);

session_regenerate_id(true); // ID session baru setelah perubahan kredensial

set_flash('success', 'Password berhasil diubah.');
redirect('admin/profil.php');