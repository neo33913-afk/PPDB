<?php
// proses/login.php
// Memproses form login admin. Tidak menampilkan HTML, selalu berakhir dengan redirect.

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

// Hash palsu: dipakai agar waktu respons sama baik username ada maupun tidak,
// sehingga penyerang tidak bisa menebak username dari kecepatan respons.
const HASH_PALSU = '$2y$10$tHnh3i.fB62mkltAOR.I8uiNMkL3RUJd9WwCwt0QNSGCsaCtqkZam';

wajib_post_dan_csrf('login.php');

if (sudah_login()) {
    redirect('admin/dashboard.php');
}

if (login_terkunci()) {
    set_flash('danger', 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . sisa_menit_kunci() . ' menit.');
    redirect('login.php');
}

$username = ambil_post('username');
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : ''; // password tidak di-trim

if ($username === '' || $password === '') {
    set_flash('danger', 'Username dan password wajib diisi.');
    redirect('login.php');
}

// Cari user di database (hanya jika panjang input wajar)
$input_wajar = strlen($username) <= 50 && strlen($password) <= 200;
$user        = false;

if ($input_wajar) {
    $stmt = $pdo->prepare('SELECT id, username, password, nama_lengkap, role FROM users WHERE username = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();
}

$hash_dipakai = $user ? $user['password'] : HASH_PALSU;
$password_cocok = password_verify($password, $hash_dipakai);

if (!$input_wajar || !$user || !$password_cocok) {
    catat_login_gagal();

    if (login_terkunci()) {
        set_flash('danger', 'Terlalu banyak percobaan gagal. Login dikunci selama ' . sisa_menit_kunci() . ' menit.');
    } else {
        // Pesan sama untuk username salah maupun password salah
        set_flash('danger', 'Username atau password salah.');
    }
    redirect('login.php');
}

// Login berhasil
reset_login_gagal();
session_regenerate_id(true); // ID session baru, mencegah session fixation

$_SESSION['user_id']            = (int) $user['id'];
$_SESSION['username']           = $user['username'];
$_SESSION['nama_lengkap']       = $user['nama_lengkap'];
$_SESSION['role']               = $user['role'];
$_SESSION['aktivitas_terakhir'] = time();
unset($_SESSION['csrf_token']); // token CSRF baru untuk sesi yang sudah login

redirect('admin/dashboard.php');