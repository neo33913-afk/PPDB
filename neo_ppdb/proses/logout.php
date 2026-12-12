<?php
// proses/logout.php
// Logout aman: hanya lewat POST + token CSRF (link biasa tidak bisa memicu logout).

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

wajib_post_dan_csrf('admin/dashboard.php');

hancurkan_session();

// Mulai session baru yang bersih agar pesan "berhasil logout" bisa ditampilkan
mulai_session_aman();
set_flash('success', 'Anda telah berhasil logout.');
redirect('login.php');