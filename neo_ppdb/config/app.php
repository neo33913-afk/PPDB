<?php
// config/app.php
// Pengaturan umum aplikasi. Ubah nilai di sini jika perlu, jangan di file lain.

// Alamat folder proyek di server, tanpa garis miring di akhir.
// Proyek di C:\xampp\htdocs\neo_ppdb  ->  '/neo_ppdb'
// Jika nama folder proyek diganti, nilai ini WAJIB ikut diganti.
const BASE_URL = '/neo_ppdb';

const NAMA_APLIKASI = 'Sistem Informasi PPDB';

// ---- Identitas sekolah (tampil di header, footer, beranda, dan halaman informasi) ----
// GANTI dengan data sekolah Anda.
const NAMA_SEKOLAH  = 'SMK PGRI 2 PONOROGO';
const TAHUN_AJARAN  = '2027/2028';

// Sesi admin berakhir jika tidak ada aktivitas selama sekian detik (30 menit).
const SESSION_TIMEOUT = 1800;

// Pembatasan percobaan login: 5 kali gagal, dikunci 5 menit (300 detik).
const MAKS_LOGIN_GAGAL   = 5;
const DURASI_KUNCI_LOGIN = 300;

date_default_timezone_set('Asia/Jakarta');
