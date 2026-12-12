<?php
// tes_backend.php  -- FILE SEMENTARA UNTUK PENGUJIAN TAHAP 3A
// HAPUS file ini setelah pengujian selesai.

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/config/database.php';

$baris = [];

function baris_tes(string $nama, bool $lulus, string $info = ''): string
{
    $warna = $lulus ? '#d1e7dd' : '#f8d7da';
    $label = $lulus ? 'LULUS' : 'GAGAL';
    return '<tr style="background:' . $warna . '"><td>' . e($nama) . '</td><td><b>' . $label
        . '</b></td><td>' . e($info) . '</td></tr>';
}

// 1-2. Koneksi dan tabel
$jumlah_user = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$baris[] = baris_tes('Koneksi database + tabel users terisi', $jumlah_user === 2, 'jumlah user: ' . $jumlah_user);

$jumlah_daftar = (int) $pdo->query('SELECT COUNT(*) FROM pendaftaran')->fetchColumn();
$baris[] = baris_tes('Tabel pendaftaran dapat dibaca', true, 'jumlah data: ' . $jumlah_daftar);

// 3. Fungsi e()
$hasil_e = e('<script>alert("x")</script>');
$baris[] = baris_tes('e() mengubah tag HTML', $hasil_e === '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', $hasil_e);

// 4. NISN
$kasus_nisn = ['0012345678' => true, '123456789' => false, '12345678901' => false, '12345abcde' => false, '' => false];
foreach ($kasus_nisn as $nilai => $harapan) {
    $baris[] = baris_tes('validasi_nisn("' . $nilai . '")', validasi_nisn((string) $nilai) === $harapan, 'harapan: ' . ($harapan ? 'valid' : 'tidak valid'));
}

// 5. No HP
$kasus_hp = ['081234567890' => true, '+6281234567890' => true, '6281234567890' => true, '12345' => false, '0712345678' => false, '08abc' => false];
foreach ($kasus_hp as $nilai => $harapan) {
    $baris[] = baris_tes('validasi_no_hp("' . $nilai . '")', validasi_no_hp((string) $nilai) === $harapan, 'harapan: ' . ($harapan ? 'valid' : 'tidak valid'));
}

// 6. Tanggal
$kasus_tgl = ['2010-05-17' => true, '2010-02-30' => false, '2999-01-01' => false, 'abc' => false, '17-05-2010' => false];
foreach ($kasus_tgl as $nilai => $harapan) {
    $baris[] = baris_tes('validasi_tanggal("' . $nilai . '")', validasi_tanggal((string) $nilai) === $harapan, 'harapan: ' . ($harapan ? 'valid' : 'tidak valid'));
}

// 7. Validasi data pendaftaran lengkap
$data_valid = [
    'nama_lengkap' => 'Budi Santoso', 'nisn' => '0012345678', 'tempat_lahir' => 'Ponorogo',
    'tanggal_lahir' => '2010-05-17', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Merdeka No. 10, Ponorogo',
    'asal_sekolah' => 'SMP Negeri 1 Ponorogo', 'no_hp' => '081234567890', 'jurusan' => 'RPL',
];
$baris[] = baris_tes('Data pendaftaran valid -> 0 error', count(validasi_data_pendaftaran($data_valid)) === 0);
$baris[] = baris_tes('Data pendaftaran kosong -> 9 error', count(validasi_data_pendaftaran([])) === 9, 'jumlah error: ' . count(validasi_data_pendaftaran([])));

$data_salah = $data_valid;
$data_salah['jurusan'] = 'DKV';
$baris[] = baris_tes('Jurusan di luar RPL/TKJ ditolak', isset(validasi_data_pendaftaran($data_salah)['jurusan']));

// 8. NISN duplikat (memakai query asli)
$baris[] = baris_tes('nisn_sudah_ada() untuk NISN belum terdaftar', nisn_sudah_ada($pdo, '9999999999') === false);

// 9. Session
$cookie = session_get_cookie_params();
$baris[] = baris_tes('Session aktif dengan nama PPDBSESSID', session_status() === PHP_SESSION_ACTIVE && session_name() === 'PPDBSESSID');
$baris[] = baris_tes('Cookie session httponly + SameSite Lax', $cookie['httponly'] === true && $cookie['samesite'] === 'Lax', 'path: ' . $cookie['path']);

// Diagnosis: alamat halaman harus berada di bawah BASE_URL agar cookie session terkirim
$script = $_SERVER['SCRIPT_NAME'] ?? '';
$baris[] = baris_tes('Alamat halaman cocok dengan BASE_URL', strncmp($script, BASE_URL . '/', strlen(BASE_URL) + 1) === 0,
    'alamat: ' . $script . ' | BASE_URL: ' . BASE_URL . ' | session: ' . substr(session_id(), 0, 6));

// 10. Token CSRF
$baris[] = baris_tes('Token CSRF dibuat (64 karakter hex)', preg_match('/^[a-f0-9]{64}$/', buat_csrf_token()) === 1);

// 11. Flash message
set_flash('info', 'uji');
$flash = ambil_flash();
$baris[] = baris_tes('Flash message tampil sekali', ($flash['pesan'] ?? '') === 'uji' && ambil_flash() === null);

// 12. Hasil uji form CSRF (jika form dikirim)
if (metode_post()) {
    $mode  = ambil_post('mode');
    $sah   = verifikasi_csrf();
    $lulus = ($mode === 'benar') === $sah;
    $baris[] = baris_tes('CSRF form "' . $mode . '"', $lulus, $sah ? 'token DITERIMA' : 'token DITOLAK');
    $baris[] = baris_tes('Cookie session diterima server saat POST', isset($_COOKIE[session_name()]),
        'session saat POST: ' . substr(session_id(), 0, 6) . ' (bandingkan dengan awalan session saat halaman dibuka)');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tes Backend 3A</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        td { border: 1px solid #ccc; padding: 6px 10px; }
        form { display: inline-block; margin: 12px 12px 0 0; }
    </style>
</head>
<body>
    <h2>Pengujian Backend - Tahap 3A</h2>
    <p style="color:#b00"><b>File sementara. Hapus setelah pengujian selesai.</b></p>

    <table><?= implode('', $baris) ?></table>

    <h3>Uji CSRF</h3>
    <form method="post">
        <?= input_csrf() ?>
        <input type="hidden" name="mode" value="benar">
        <button type="submit">Kirim dengan token BENAR</button>
    </form>
    <form method="post">
        <input type="hidden" name="csrf_token" value="token-palsu">
        <input type="hidden" name="mode" value="palsu">
        <button type="submit">Kirim dengan token PALSU</button>
    </form>
</body>
</html>