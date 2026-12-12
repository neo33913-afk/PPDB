<?php
// includes/functions.php
// Fungsi bantu umum: output aman, ambil input, validasi, redirect, flash message.

require_once __DIR__ . '/../config/app.php';

// Daftar field formulir pendaftaran (dipakai bersama oleh semua proses)
const FIELD_PENDAFTARAN = [
    'nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
    'alamat', 'asal_sekolah', 'no_hp', 'jurusan',
];

// ---------------------------------------------------------------
// OUTPUT & INPUT
// ---------------------------------------------------------------

// Cegah XSS: bungkus SEMUA data yang ditampilkan ke HTML dengan e()
function e(mixed $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Hapus karakter kontrol tak terlihat dan spasi di awal/akhir
function bersihkan_input(string $data): string
{
    $data = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $data);
    return trim($data);
}

// Ambil nilai POST sebagai string bersih (array atau nilai kosong menjadi '')
function ambil_post(string $nama): string
{
    $nilai = $_POST[$nama] ?? '';
    return is_string($nilai) ? bersihkan_input($nilai) : '';
}

function ambil_get(string $nama): string
{
    $nilai = $_GET[$nama] ?? '';
    return is_string($nilai) ? bersihkan_input($nilai) : '';
}

// Ambil parameter ID dari URL. Hasil: angka > 0, atau 0 jika tidak valid.
function ambil_id_get(string $nama = 'id'): int
{
    $id = filter_var(ambil_get($nama), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : $id;
}

// Ambil parameter ID dari form POST. Hasil: angka > 0, atau 0 jika tidak valid.
function ambil_id_post(string $nama = 'id'): int
{
    $id = filter_var(ambil_post($nama), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : $id;
}

function metode_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

// ---------------------------------------------------------------
// NAVIGASI & PESAN
// ---------------------------------------------------------------

// Pindah halaman. $path relatif terhadap BASE_URL, contoh: redirect('admin/dashboard.php')
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

// Pesan sekali tampil. $tipe mengikuti Bootstrap: success, danger, warning, info.
// Catatan: butuh session aktif (otomatis aktif jika halaman me-require includes/auth.php).
function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

// Ambil pesan lalu hapus, sehingga tidak muncul dua kali
function ambil_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// ---------------------------------------------------------------
// VALIDASI
// ---------------------------------------------------------------

// NISN: tepat 10 digit angka
function validasi_nisn(string $nisn): bool
{
    return preg_match('/^[0-9]{10}$/', $nisn) === 1;
}

// No HP Indonesia: 08xx..., 628xx..., atau +628xx... (10-13 digit setelah 0)
function validasi_no_hp(string $no_hp): bool
{
    return preg_match('/^(\+62|62|0)8[1-9][0-9]{7,10}$/', $no_hp) === 1;
}

// Tanggal format YYYY-MM-DD, benar-benar ada di kalender, tidak di masa depan
function validasi_tanggal(string $tanggal): bool
{
    if (preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $tanggal, $cocok) !== 1) {
        return false;
    }
    if ((int) $cocok[1] < 1900 || !checkdate((int) $cocok[2], (int) $cocok[3], (int) $cocok[1])) {
        return false;
    }
    return $tanggal <= date('Y-m-d');
}

// Ambil seluruh field pendaftaran dari $_POST dalam satu array bersih
function ambil_data_pendaftaran(): array
{
    $data = [];
    foreach (FIELD_PENDAFTARAN as $field) {
        $data[$field] = ambil_post($field);
    }
    // Nomor HP boleh diketik dengan spasi atau tanda hubung, disimpan tanpa keduanya
    $data['no_hp'] = str_replace([' ', '-'], '', $data['no_hp']);
    return $data;
}

// Validasi data pendaftaran. Hasil: array [field => pesan error]. Kosong = valid.
function validasi_data_pendaftaran(array $data): array
{
    foreach (FIELD_PENDAFTARAN as $field) {
        $data[$field] = (string) ($data[$field] ?? '');
    }

    $error     = [];
    $pola_nama = '/^[\p{L}\s.\'\-]+$/u';

    $panjang = mb_strlen($data['nama_lengkap']);
    if ($data['nama_lengkap'] === '') {
        $error['nama_lengkap'] = 'Nama lengkap wajib diisi.';
    } elseif ($panjang < 3 || $panjang > 100) {
        $error['nama_lengkap'] = 'Nama lengkap harus 3 sampai 100 karakter.';
    } elseif (preg_match($pola_nama, $data['nama_lengkap']) !== 1) {
        $error['nama_lengkap'] = 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.';
    }

    if ($data['nisn'] === '') {
        $error['nisn'] = 'NISN wajib diisi.';
    } elseif (!validasi_nisn($data['nisn'])) {
        $error['nisn'] = 'NISN harus terdiri dari 10 digit angka.';
    }

    $panjang = mb_strlen($data['tempat_lahir']);
    if ($data['tempat_lahir'] === '') {
        $error['tempat_lahir'] = 'Tempat lahir wajib diisi.';
    } elseif ($panjang < 2 || $panjang > 50) {
        $error['tempat_lahir'] = 'Tempat lahir harus 2 sampai 50 karakter.';
    } elseif (preg_match($pola_nama, $data['tempat_lahir']) !== 1) {
        $error['tempat_lahir'] = 'Tempat lahir hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.';
    }

    if ($data['tanggal_lahir'] === '') {
        $error['tanggal_lahir'] = 'Tanggal lahir wajib diisi.';
    } elseif (!validasi_tanggal($data['tanggal_lahir'])) {
        $error['tanggal_lahir'] = 'Tanggal lahir tidak valid.';
    }

    if ($data['jenis_kelamin'] === '') {
        $error['jenis_kelamin'] = 'Jenis kelamin wajib dipilih.';
    } elseif (!in_array($data['jenis_kelamin'], ['L', 'P'], true)) {
        $error['jenis_kelamin'] = 'Jenis kelamin tidak valid.';
    }

    $panjang = mb_strlen($data['alamat']);
    if ($data['alamat'] === '') {
        $error['alamat'] = 'Alamat wajib diisi.';
    } elseif ($panjang < 5 || $panjang > 500) {
        $error['alamat'] = 'Alamat harus 5 sampai 500 karakter.';
    }

    $panjang = mb_strlen($data['asal_sekolah']);
    if ($data['asal_sekolah'] === '') {
        $error['asal_sekolah'] = 'Asal sekolah wajib diisi.';
    } elseif ($panjang < 3 || $panjang > 100) {
        $error['asal_sekolah'] = 'Asal sekolah harus 3 sampai 100 karakter.';
    }

    if ($data['no_hp'] === '') {
        $error['no_hp'] = 'Nomor HP wajib diisi.';
    } elseif (!validasi_no_hp($data['no_hp'])) {
        $error['no_hp'] = 'Nomor HP tidak valid. Contoh: 081234567890.';
    }

    if ($data['jurusan'] === '') {
        $error['jurusan'] = 'Jurusan wajib dipilih.';
    } elseif (!in_array($data['jurusan'], ['RPL', 'TKJ'], true)) {
        $error['jurusan'] = 'Jurusan tidak valid.';
    }

    return $error;
}

// ---------------------------------------------------------------
// DATABASE
// ---------------------------------------------------------------

// Apakah NISN sudah terdaftar? $kecuali_id dipakai saat edit
// agar data milik sendiri tidak dianggap duplikat.
function nisn_sudah_ada(PDO $pdo, string $nisn, int $kecuali_id = 0): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM pendaftaran WHERE nisn = :nisn AND id <> :id');
    $stmt->execute([':nisn' => $nisn, ':id' => $kecuali_id]);
    return (int) $stmt->fetchColumn() > 0;
}

// ---------------------------------------------------------------
// BANTUAN FORM & LABEL TAMPILAN
// ---------------------------------------------------------------

// Nilai field untuk diisikan kembali ke form (sudah di-escape)
function nilai_lama(array $data, string $field): string
{
    return e($data[$field] ?? '');
}

// Pesan error di bawah field (kosong jika field valid)
function pesan_error_field(array $error, string $field): string
{
    return isset($error[$field]) ? '<div class="error">' . e($error[$field]) . '</div>' : '';
}

function nama_jurusan(string $kode): string
{
    return match ($kode) {
        'RPL'   => 'Rekayasa Perangkat Lunak (RPL)',
        'TKJ'   => 'Teknik Komputer dan Jaringan (TKJ)',
        default => '-',
    };
}

function nama_jenis_kelamin(string $kode): string
{
    return match ($kode) {
        'L'     => 'Laki-laki',
        'P'     => 'Perempuan',
        default => '-',
    };
}

// Simpan error dan isian lama ke session, lalu kembali ke form pendaftaran
function kembali_ke_form_pendaftaran(array $error, array $data): void
{
    $_SESSION['form_error'] = $error;
    $_SESSION['form_lama']  = $data;
    unset($_SESSION['data_pendaftaran']);
    set_flash('danger', 'Pendaftaran belum dapat diproses. Periksa kembali isian Anda.');
    redirect('pendaftaran.php');
}

// Ambil satu data pendaftar berdasarkan ID. Hasil null jika tidak ada.
function cari_pendaftaran(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM pendaftaran WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch();
    return $data === false ? null : $data;
}

// 2010-05-17 -> 17-05-2010
function format_tanggal(string $tanggal): string
{
    $waktu = strtotime($tanggal);
    return $waktu === false ? '-' : date('d-m-Y', $waktu);
}

// 2026-12-12 08:30:00 -> 12-12-2026 08:30
function format_waktu(string $waktu): string
{
    $detik = strtotime($waktu);
    return $detik === false ? '-' : date('d-m-Y H:i', $detik);
}