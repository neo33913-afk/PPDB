<?php
// admin/pendaftaran.php
// Daftar pendaftar + pencarian nama/NISN + pagination. Tampilan SEMENTARA (Tahap 6).

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config/database.php';

cek_admin();

const PER_HALAMAN = 10;

$q       = ambil_get('q');
$halaman = max(1, ambil_id_get('halaman')); // parameter tidak valid dianggap halaman 1

// Klausa WHERE disusun dari teks tetap. Kata pencarian TIDAK pernah digabung ke SQL,
// selalu lewat parameter. Karakter khusus LIKE (\ % _) di-escape agar dicari apa adanya.
$where = '';
$param = [];
if ($q !== '') {
    $kata  = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
    $where = 'WHERE nama_lengkap LIKE :kata_nama OR nisn LIKE :kata_nisn';
    $param = [':kata_nama' => $kata, ':kata_nisn' => $kata];
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM pendaftaran $where");
$stmt->execute($param);
$total = (int) $stmt->fetchColumn();

$total_halaman = max(1, (int) ceil($total / PER_HALAMAN));
$halaman       = min($halaman, $total_halaman);
$offset        = ($halaman - 1) * PER_HALAMAN;

$stmt = $pdo->prepare(
    "SELECT id, nama_lengkap, nisn, jurusan, asal_sekolah, created_at
     FROM pendaftaran $where
     ORDER BY created_at DESC, id DESC
     LIMIT :limit OFFSET :offset"
);
foreach ($param as $nama => $nilai) {
    $stmt->bindValue($nama, $nilai, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', PER_HALAMAN, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$daftar = $stmt->fetchAll();

// Alamat halaman pagination dengan kata pencarian tetap terbawa
$tautan = fn(int $nomor): string => '?' . http_build_query(['q' => $q, 'halaman' => $nomor]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pendaftaran - <?= e(NAMA_APLIKASI) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/admin.css">
</head>
<body>
    <?php require __DIR__ . '/../includes/admin_menu.php'; ?>

    <main>
        <h2>Data Pendaftaran</h2>

        <form method="get" class="cari">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau NISN" maxlength="100">
            <button type="submit">Cari</button>
            <a class="tombol" href="<?= e(BASE_URL) ?>/admin/pendaftaran.php">Reset</a>
        </form>

        <p>
            <?php if ($q !== ''): ?>
                Hasil pencarian "<b><?= e($q) ?></b>":
            <?php endif; ?>
            <?= $total ?> data ditemukan.
        </p>

        <div class="tabel-gulir">
            <table class="data">
                <tr>
                    <th>No</th><th>Nama</th><th>NISN</th><th>Jurusan</th>
                    <th>Asal Sekolah</th><th>Tanggal Daftar</th><th>Aksi</th>
                </tr>
                <?php if (!$daftar): ?>
                    <tr><td colspan="7">Tidak ada data.</td></tr>
                <?php endif; ?>
                <?php foreach ($daftar as $i => $baris): ?>
                    <tr>
                        <td><?= $offset + $i + 1 ?></td>
                        <td><?= e($baris['nama_lengkap']) ?></td>
                        <td><?= e($baris['nisn']) ?></td>
                        <td><?= e($baris['jurusan']) ?></td>
                        <td><?= e($baris['asal_sekolah']) ?></td>
                        <td><?= e(format_waktu($baris['created_at'])) ?></td>
                        <td>
                            <a href="<?= e(BASE_URL) ?>/admin/detail_pendaftaran.php?id=<?= (int) $baris['id'] ?>">Detail</a> |
                            <a href="<?= e(BASE_URL) ?>/admin/edit_pendaftaran.php?id=<?= (int) $baris['id'] ?>">Edit</a> |
                            <form method="post" action="<?= e(BASE_URL) ?>/proses/hapus_pendaftaran.php" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <?= input_csrf() ?>
                                <input type="hidden" name="id" value="<?= (int) $baris['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="halaman">
            <?php if ($halaman > 1): ?>
                <a href="<?= e($tautan($halaman - 1)) ?>">&laquo; Sebelumnya</a>
            <?php endif; ?>
            <span>Halaman <?= $halaman ?> dari <?= $total_halaman ?></span>
            <?php if ($halaman < $total_halaman): ?>
                <a href="<?= e($tautan($halaman + 1)) ?>">Berikutnya &raquo;</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>