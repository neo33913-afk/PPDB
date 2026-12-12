<?php
// proses/simpan_pendaftaran.php
// Langkah 2 pendaftaran: setelah dikonfirmasi, validasi ulang lalu simpan ke database.

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

wajib_post_dan_csrf('pendaftaran.php');

$data = $_SESSION['data_pendaftaran'] ?? null;

if (!is_array($data)) {
    // Tombol ditekan dua kali: request pertama sudah menyimpan data
    if (isset($_SESSION['hasil_pendaftaran'])) {
        redirect('hasil_pendaftaran.php');
    }
    set_flash('warning', 'Data pendaftaran tidak ditemukan. Silakan isi formulir kembali.');
    redirect('pendaftaran.php');
}

// Validasi ulang: jangan percaya data hanya karena sudah divalidasi sebelumnya
$error = validasi_data_pendaftaran($data);
if (!isset($error['nisn']) && nisn_sudah_ada($pdo, $data['nisn'])) {
    $error['nisn'] = 'NISN ini sudah terdaftar.';
}
if ($error) {
    kembali_ke_form_pendaftaran($error, $data);
}

// Susun parameter dari daftar field agar tidak menulis ulang satu per satu
$parameter = [];
foreach (FIELD_PENDAFTARAN as $field) {
    $parameter[':' . $field] = $data[$field];
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO pendaftaran
            (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
         VALUES
            (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)'
    );
    $stmt->execute($parameter);
} catch (PDOException $e) {
    // Kode 1062 = NISN duplikat (dua orang mendaftar bersamaan dengan NISN yang sama)
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        kembali_ke_form_pendaftaran(['nisn' => 'NISN ini sudah terdaftar.'], $data);
    }

    error_log('Gagal menyimpan pendaftaran: ' . $e->getMessage());
    set_flash('danger', 'Pendaftaran gagal disimpan karena gangguan sistem. Silakan coba lagi.');
    redirect('konfirmasi.php');
}

// Berhasil: simpan ringkasan untuk halaman hasil, hapus data sementara
$_SESSION['hasil_pendaftaran'] = [
    'nama_lengkap' => $data['nama_lengkap'],
    'nisn'         => $data['nisn'],
    'jurusan'      => $data['jurusan'],
    'waktu'        => date('d-m-Y H:i') . ' WIB',
];
unset($_SESSION['data_pendaftaran']);

redirect('hasil_pendaftaran.php');