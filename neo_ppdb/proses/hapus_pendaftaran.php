<?php
// proses/hapus_pendaftaran.php
// Menghapus data pendaftar. Hanya lewat POST + CSRF (link biasa tidak bisa menghapus).

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

cek_admin();
wajib_post_dan_csrf('admin/pendaftaran.php');

$id = ambil_id_post();
if ($id === 0) {
    set_flash('danger', 'Data yang akan dihapus tidak valid.');
    redirect('admin/pendaftaran.php');
}

$stmt = $pdo->prepare('DELETE FROM pendaftaran WHERE id = :id');
$stmt->execute([':id' => $id]);

if ($stmt->rowCount() === 0) {
    set_flash('warning', 'Data tidak ditemukan atau sudah dihapus.');
} else {
    set_flash('success', 'Data pendaftar berhasil dihapus.');
}

redirect('admin/pendaftaran.php');