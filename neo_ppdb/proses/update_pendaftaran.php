<?php
// proses/update_pendaftaran.php
// Menyimpan perubahan data pendaftar oleh admin.

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

cek_admin();
wajib_post_dan_csrf('admin/pendaftaran.php');

$id = ambil_id_post();
if ($id === 0 || cari_pendaftaran($pdo, $id) === null) {
    set_flash('danger', 'Data pendaftar tidak ditemukan.');
    redirect('admin/pendaftaran.php');
}

$data  = ambil_data_pendaftaran();
$error = validasi_data_pendaftaran($data);

// NISN boleh sama dengan miliknya sendiri, tetapi tidak boleh sama dengan pendaftar lain
if (!isset($error['nisn']) && nisn_sudah_ada($pdo, $data['nisn'], $id)) {
    $error['nisn'] = 'NISN ini sudah digunakan oleh pendaftar lain.';
}

// Kembali ke form edit dengan error dan isian yang sudah diketik admin
function kembali_ke_form_edit(int $id, array $error, array $data): void
{
    $_SESSION['edit_id']    = $id;
    $_SESSION['edit_error'] = $error;
    $_SESSION['edit_lama']  = $data;
    set_flash('danger', 'Perubahan belum dapat disimpan. Periksa kembali isian.');
    redirect('admin/edit_pendaftaran.php?id=' . $id);
}

if ($error) {
    kembali_ke_form_edit($id, $error, $data);
}

$parameter = [':id' => $id];
foreach (FIELD_PENDAFTARAN as $field) {
    $parameter[':' . $field] = $data[$field];
}

try {
    $stmt = $pdo->prepare(
        'UPDATE pendaftaran SET
            nama_lengkap  = :nama_lengkap,
            nisn          = :nisn,
            tempat_lahir  = :tempat_lahir,
            tanggal_lahir = :tanggal_lahir,
            jenis_kelamin = :jenis_kelamin,
            alamat        = :alamat,
            asal_sekolah  = :asal_sekolah,
            no_hp         = :no_hp,
            jurusan       = :jurusan
         WHERE id = :id'
    );
    $stmt->execute($parameter);
} catch (PDOException $e) {
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
        kembali_ke_form_edit($id, ['nisn' => 'NISN ini sudah digunakan oleh pendaftar lain.'], $data);
    }

    error_log('Gagal mengubah pendaftaran: ' . $e->getMessage());
    set_flash('danger', 'Perubahan gagal disimpan karena gangguan sistem. Silakan coba lagi.');
    redirect('admin/edit_pendaftaran.php?id=' . $id);
}

set_flash('success', 'Data pendaftar berhasil diperbarui.');
redirect('admin/detail_pendaftaran.php?id=' . $id);