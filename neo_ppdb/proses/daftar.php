<?php
// proses/daftar.php
// Langkah 1 pendaftaran: validasi isian form, lalu simpan SEMENTARA di session.
// Data baru masuk database setelah calon siswa menekan "Konfirmasi" (simpan_pendaftaran.php).

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

wajib_post_dan_csrf('pendaftaran.php');

$data  = ambil_data_pendaftaran();
$error = validasi_data_pendaftaran($data);

// Cek NISN duplikat hanya jika format NISN sudah benar
if (!isset($error['nisn']) && nisn_sudah_ada($pdo, $data['nisn'])) {
    $error['nisn'] = 'NISN ini sudah terdaftar.';
}

if ($error) {
    kembali_ke_form_pendaftaran($error, $data);
}

// Valid: simpan di session untuk ditampilkan di halaman konfirmasi
$_SESSION['data_pendaftaran'] = $data;
unset($_SESSION['form_error'], $_SESSION['form_lama'], $_SESSION['hasil_pendaftaran']);

redirect('konfirmasi.php');