# Sistem Informasi PPDB Berbasis Web

Aplikasi Penerimaan Peserta Didik Baru (PPDB) untuk SMK, dibuat dengan **PHP Native (prosedural)**, MySQL, HTML, CSS, dan JavaScript. Dirancang sederhana agar mudah dipelajari siswa SMK jurusan RPL dan berjalan di XAMPP.

Jurusan yang tersedia: **RPL** (Rekayasa Perangkat Lunak) dan **TKJ** (Teknik Komputer dan Jaringan).

---

## Daftar Isi

1. [Fitur](#fitur)
2. [Kebutuhan Sistem](#kebutuhan-sistem)
3. [Instalasi](#instalasi)
4. [Akun Admin Bawaan](#akun-admin-bawaan)
5. [Cara Menggunakan](#cara-menggunakan)
6. [Kustomisasi](#kustomisasi)
7. [Struktur Folder](#struktur-folder)
8. [Keamanan](#keamanan)
9. [Pengujian](#pengujian)
10. [Pemecahan Masalah](#pemecahan-masalah)
11. [Sebelum Dipakai Sungguhan](#sebelum-dipakai-sungguhan)

---

## Fitur

### Untuk Calon Siswa (tanpa login)

- **Beranda dan halaman informasi**: jadwal, syarat, kuota, dan kontak panitia.
- **Formulir pendaftaran online**: nama, NISN, tempat dan tanggal lahir, jenis kelamin, alamat, asal sekolah, nomor HP, dan jurusan.
- **Validasi dua lapis**: di browser (JavaScript, pesan langsung per kolom) dan di server (PHP, tidak bisa dilewati).
- **Halaman konfirmasi**: data diperiksa dulu, baru disimpan setelah tombol konfirmasi ditekan.
- **Bukti pendaftaran** yang bisa dicetak.
- **Pencegahan data ganda**: NISN yang sama ditolak, dan tombol konfirmasi tidak bisa terkirim dua kali.
- Tampilan **responsif** untuk HP, tablet, dan komputer.

### Untuk Admin (wajib login)

- **Login dan logout** yang aman.
- **Dashboard** statistik: total pendaftar, jumlah RPL, jumlah TKJ.
- **Daftar pendaftar** dengan pencarian nama atau NISN dan pagination (10 data per halaman).
- **Detail pendaftar** lengkap, termasuk waktu daftar dan waktu terakhir diubah.
- **Ubah data pendaftar** (NISN dicek unik, kecuali milik data itu sendiri).
- **Hapus data pendaftar** dengan konfirmasi.
- **Profil admin** dan **ubah password**.
- **Sesi otomatis berakhir** setelah 30 menit tanpa aktivitas.
- **Pembatasan percobaan login**: 5 kali salah, dikunci 5 menit.

---

## Kebutuhan Sistem

| Komponen | Kebutuhan |
|---|---|
| PHP | 8.2 atau lebih baru |
| MySQL / MariaDB | MySQL 5.7+ atau MariaDB 10.4+ (bawaan XAMPP) |
| Web server | Apache (bawaan XAMPP) |
| Browser | Chrome, Edge, Firefox, atau Safari versi terbaru |

Cara termudah: pasang **XAMPP** dengan PHP 8.2 atau lebih baru.

---

## Instalasi

### 1. Salin proyek

Salin folder proyek ke folder `htdocs` XAMPP, sehingga strukturnya seperti ini:

```
C:\xampp\htdocs\neo_ppdb\
├── admin\
├── assets\
├── config\
├── includes\
├── proses\
├── uploads\
├── index.php
└── ...
```

> Nama folder bebas, tetapi **harus sama persis** dengan nilai `BASE_URL` di langkah 3.

### 2. Impor database

1. Buka **XAMPP Control Panel**, lalu **Start** untuk **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin`.
3. Klik tab **Import**.
4. Klik **Choose File**, pilih `database/db_ppdb.sql`.
5. Klik **Import** di bagian paling bawah.
6. Muncul pesan hijau *Import has been successfully finished*.

Tidak perlu membuat database secara manual. File SQL membuat database `db_ppdb` dan dua tabel (`users` dan `pendaftaran`) sendiri.

> **Peringatan:** file SQL memakai `DROP TABLE IF EXISTS`. Mengimpor ulang akan **menghapus seluruh data lama**.

Cara memeriksa hasilnya:

- Di panel kiri phpMyAdmin muncul database `db_ppdb` dengan tabel `users` dan `pendaftaran`.
- Tabel `users` berisi 2 baris (`admin` dan `operator`).

### 3. Atur alamat proyek (`BASE_URL`)

Buka `config/app.php`, lalu sesuaikan dengan nama folder proyek Anda:

```php
const BASE_URL = '/neo_ppdb';
```

Contoh: jika folder proyek bernama `ppdb`, tulis `'/ppdb'`. Tanpa garis miring di akhir.

Jika nilai ini tidak cocok dengan alamat di browser, cookie sesi tidak terkirim dan login atau formulir akan gagal (token CSRF ditolak).

### 4. Atur koneksi database

Buka `config/database.php` dan pastikan host, nama database, username, dan password MySQL sesuai. Pengaturan bawaan XAMPP:

| Pengaturan | Nilai bawaan XAMPP |
|---|---|
| Host | `localhost` |
| Database | `db_ppdb` |
| Username | `root` |
| Password | (kosong) |

### 5. Jalankan aplikasi

| Halaman | Alamat |
|---|---|
| Beranda | `http://localhost/neo_ppdb/` |
| Formulir pendaftaran | `http://localhost/neo_ppdb/pendaftaran.php` |
| Login admin | `http://localhost/neo_ppdb/login.php` |

Pastikan file `tes_backend.php` (halaman uji sementara) sudah **dihapus** jika masih ada.

---

## Akun Admin Bawaan

| Username | Password | Keterangan |
|---|---|---|
| `admin` | `Admin@123` | Administrator PPDB |
| `operator` | `Operator@123` | Operator |

> **WAJIB diganti** sebelum aplikasi dipakai sungguhan. Akun dan password di atas tercantum di dokumentasi ini sehingga semua orang yang membacanya mengetahuinya.
>
> Cara mengganti: login, buka menu **Profil**, lalu isi form **Ubah Password** (password lama, password baru 8 sampai 72 karakter, dan konfirmasi). Lakukan untuk kedua akun.

Password disimpan dalam bentuk hash bcrypt (`password_hash()`), bukan teks biasa.

---

## Cara Menggunakan

### Calon siswa

1. Buka beranda, lalu baca **Informasi**.
2. Klik **Daftar**, lalu isi formulir.
3. Klik **Lanjut ke Konfirmasi** dan periksa data.
4. Jika ada yang salah, klik **Kembali dan Ubah Data** (isian tetap terisi).
5. Jika sudah benar, klik **Konfirmasi Pendaftaran**.
6. Halaman **Pendaftaran Berhasil** tampil. Klik **Cetak Bukti** untuk mencetak atau menyimpan sebagai PDF.

Catatan:

- Data baru masuk ke database setelah tombol konfirmasi ditekan.
- Bukti pendaftaran hanya tampil pada sesi browser yang sama. Cetak atau simpan sebelum menutup browser.
- Nomor HP boleh ditulis dengan spasi atau tanda hubung (`0812 3456-7890`), disimpan tanpa keduanya.
- Format nomor HP yang diterima: `08...`, `628...`, atau `+628...`.

### Admin

1. Buka `login.php`, lalu masuk dengan akun admin.
2. **Dashboard**: lihat total pendaftar dan jumlah per jurusan.
3. **Data Pendaftaran**: lihat daftar, cari nama atau NISN lewat kotak pencarian, dan buka halaman berikutnya dengan tombol pagination.
4. Pada tiap baris tersedia tombol **Detail**, **Edit**, dan **Hapus**.
5. **Profil**: lihat data akun dan ubah password.
6. Klik **Logout** setelah selesai, terutama di komputer bersama.

---

## Kustomisasi

### Nama sekolah dan tahun ajaran

Edit `config/app.php`:

```php
const NAMA_SEKOLAH  = 'SMK Nama Sekolah Anda';
const TAHUN_AJARAN  = '2027/2028';
```

Perubahan otomatis tampil di header, footer, beranda, halaman informasi, dan bukti pendaftaran. Jika nama mengandung tanda kutip satu, tulis dengan garis miring, misalnya `'SMK Ma\'arif'`.

### Logo sekolah

Salin file logo ke `assets/images/` dengan nama `logo.png` (persegi, sekitar 200x200 sampai 512x512 px). Logo otomatis menggantikan huruf pertama nama sekolah di pojok kiri atas.

Untuk logo berformat JPG atau WebP, `includes/header.php` perlu dimodifikasi agar juga mencari `logo.jpg`, `logo.jpeg`, atau `logo.webp`.

### Gambar latar beranda

1. Salin gambar ke `assets/images/hero.jpg` (disarankan lebar 1600 sampai 1920 px, di bawah 300 KB).
2. Di `assets/css/style.css`, ubah aturan `.hero` menjadi:

```css
.hero {
    background:
        linear-gradient(135deg, rgba(11, 33, 68, 0.85) 0%, rgba(18, 48, 92, 0.60) 100%),
        url('../images/hero.jpg') center / cover no-repeat;
    background-color: var(--biru-tua);
    color: #fff; padding: 72px 0 80px;
}
```

Angka `0.85` dan `0.60` mengatur ketebalan lapisan biru di atas gambar. Naikkan jika tulisan sulit dibaca, turunkan jika ingin gambar lebih jelas.

### Isi halaman informasi

Jadwal, syarat, kuota, dan kontak ada di bagian atas `informasi.php` (blok `DATA INFORMASI`). Isi bawaannya adalah **contoh**, ganti dengan data resmi sekolah.

### Warna tema

Warna utama ada di bagian `:root` pada `assets/css/style.css` (`--biru`, `--biru-tua`, `--oranye`, dan lainnya).

### Pengaturan sesi dan login

Di `config/app.php`:

| Konstanta | Fungsi | Nilai bawaan |
|---|---|---|
| `SESSION_TIMEOUT` | Batas tidak aktif sebelum admin otomatis keluar (detik) | `1800` (30 menit) |
| `MAKS_LOGIN_GAGAL` | Jumlah salah password sebelum dikunci | `5` |
| `DURASI_KUNCI_LOGIN` | Lama penguncian (detik) | `300` (5 menit) |

---

## Struktur Folder

```
neo_ppdb/
├── config/
│   ├── app.php                      Pengaturan umum (BASE_URL, nama sekolah, batas login)
│   └── database.php                 Koneksi PDO
├── includes/
│   ├── functions.php                Fungsi bantu: e(), validasi, redirect, flash message
│   ├── auth.php                     Session aman, cek login admin, batas percobaan login
│   ├── csrf.php                     Pembuatan dan verifikasi token CSRF
│   ├── header.php                   Pembuka halaman publik (head dan menu)
│   ├── footer.php                   Penutup halaman publik
│   └── admin_menu.php               Menu halaman admin
├── proses/                          Skrip penerima form (POST), tanpa tampilan HTML
│   ├── daftar.php                   Validasi form, simpan sementara di session
│   ├── simpan_pendaftaran.php       Validasi ulang dan INSERT ke database
│   ├── login.php
│   ├── logout.php
│   ├── update_pendaftaran.php
│   ├── hapus_pendaftaran.php
│   └── ubah_password.php
├── admin/                           Halaman khusus admin
│   ├── dashboard.php
│   ├── pendaftaran.php              Daftar, pencarian, pagination
│   ├── detail_pendaftaran.php
│   ├── edit_pendaftaran.php
│   └── profil.php
├── assets/
│   ├── css/                         style.css, animation.css, admin.css
│   ├── js/                          main.js, form.js
│   └── images/                      Logo dan gambar latar
├── uploads/                         Cadangan fitur unggah berkas (kosong; .htaccess melarang eksekusi PHP)
├── database/
│   └── db_ppdb.sql                  Skema dan data uji
├── index.php                        Beranda
├── informasi.php                    Informasi PPDB
├── pendaftaran.php                  Formulir pendaftaran
├── konfirmasi.php                   Ringkasan sebelum disimpan
├── hasil_pendaftaran.php            Bukti pendaftaran
├── login.php                        Login admin
└── README.md
```

### Alur calon siswa

```
index.php -> informasi.php -> pendaftaran.php
                                   | POST
                           proses/daftar.php (validasi, simpan di session)
                                   |
                           konfirmasi.php
                                   | POST
                           proses/simpan_pendaftaran.php (validasi ulang + INSERT)
                                   |
                           hasil_pendaftaran.php
```

### Skema database

**`users`**: `id`, `username` (unik), `password` (hash), `nama_lengkap`, `role` (`admin`), `created_at`

**`pendaftaran`**: `id`, `nama_lengkap`, `nisn` (CHAR 10, unik), `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin` (`L`/`P`), `alamat`, `asal_sekolah`, `no_hp`, `jurusan` (`RPL`/`TKJ`), `created_at`, `updated_at`

NISN disimpan sebagai `CHAR(10)` supaya angka 0 di depan tidak hilang. Kedua tabel sengaja tidak memakai foreign key karena calon siswa tidak memiliki akun.

---

## Keamanan

| Ancaman | Penanganan |
|---|---|
| SQL Injection | PDO prepared statements di semua query; kata pencarian tidak pernah digabung ke SQL |
| XSS | Semua output dibungkus fungsi `e()` (`htmlspecialchars`) |
| CSRF | Token pada semua form POST, termasuk login, hapus, dan logout |
| Session fixation | `session_regenerate_id(true)` setelah login berhasil |
| Session hijacking | Cookie `HttpOnly` dan `SameSite=Lax`, mode session ketat |
| Akses tanpa login | Pemeriksaan login di baris pertama semua halaman admin dan proses admin |
| Penyimpanan password | `password_hash()` dan `password_verify()` (bcrypt) |
| Tebak password | Dikunci 5 menit setelah 5 kali salah; pesan gagal tidak membedakan username salah atau password salah |
| Data duplikat | Kunci UNIQUE di database ditambah pengecekan di PHP |
| Info sensitif bocor | Error database dicatat ke log, pengguna hanya melihat pesan umum |
| Data pribadi bocor | Bukti pendaftaran diambil dari session, bukan dari `?id=` di URL |
| Hapus dan logout lewat link | Hanya menerima POST dengan token CSRF |
| Eksekusi berkas di `uploads/` | `.htaccess` melarang eksekusi PHP dan daftar isi folder |

**Keterbatasan yang perlu diketahui:** pembatasan percobaan login berbasis session. Penyerang yang menghapus cookie dapat mengulang dari awal. Untuk sekolah dengan risiko rendah ini cukup. Untuk perlindungan lebih kuat, simpan percobaan gagal di database per alamat IP.

---

## Pengujian

Pengujian dilakukan manual lewat browser dengan 12 skenario:

1. Login admin dengan kredensial benar.
2. Login salah (password salah dan username tidak ada): pesan harus sama.
3. Akses halaman admin dan proses admin tanpa login: diarahkan ke login.
4. Pendaftaran valid, konfirmasi, tersimpan; refresh tidak membuat data ganda.
5. Validasi form kosong dan format salah (NISN, HP, tanggal, jurusan).
6. NISN duplikat (pendaftaran baru dan edit admin).
7. SQL Injection pada form, pencarian, dan parameter URL.
8. XSS pada kolom teks.
9. CSRF: token palsu pada login, daftar, hapus, logout, dan ubah password.
10. Hapus, logout, dan edit hanya lewat POST (akses lewat GET ditolak).
11. Session: ID berubah setelah login, logout menghancurkan session, timeout.
12. Pembatasan login: 5 kali gagal lalu terkunci.

**Tips menguji validasi server:** karena `form.js` ikut memvalidasi di browser, buka DevTools (F12) lalu hapus atribut `data-validasi` dari tag `<form>` pendaftaran agar permintaan langsung sampai ke server.

**Tips mempercepat uji batas login dan timeout:** ubah sementara `DURASI_KUNCI_LOGIN` dan `SESSION_TIMEOUT` di `config/app.php` ke angka kecil (misalnya 30 dan 20 detik), lalu **kembalikan** ke `300` dan `1800` setelah selesai.

---

## Pemecahan Masalah

| Gejala | Penyebab dan solusi |
|---|---|
| **Not Found** | Folder proyek salah tempat, atau nama file tidak sesuai (misalnya `simpan pendaftaran.php` berspasi atau `file.php.txt`). Pastikan struktur folder sama dengan bagian [Struktur Folder](#struktur-folder) dan aktifkan tampilan ekstensi file di File Explorer. |
| **Token CSRF selalu ditolak** / login tidak bisa masuk | `BASE_URL` di `config/app.php` tidak sama dengan alamat di browser. Contoh: folder `neo_ppdb` tetapi `BASE_URL` masih `/ppdb`. Samakan, termasuk huruf besar-kecil. |
| **"Terjadi gangguan pada sistem"** | MySQL belum menyala, database belum diimpor, atau pengaturan di `config/database.php` salah. |
| **Failed to open stream ... config/app.php** | Isi dua file tertukar saat disalin (misalnya `pendaftaran.php` berisi kode `functions.php`). Periksa komentar di baris 2 tiap file yang menyebut lokasi aslinya. |
| **Tampilan polos tanpa gaya** | File CSS tidak termuat. Periksa folder `assets/css/` dan nilai `BASE_URL`, lalu tekan Ctrl+F5. |
| **Logo atau gambar latar tidak muncul** | Periksa nama file (huruf kecil, tanpa ekstensi ganda) dan lokasinya di `assets/images/`, lalu Ctrl+F5. |
| **Login terkunci terus** | Tunggu 5 menit, atau buka jendela incognito baru (pembatasan berbasis session). |
| **Error 500 hanya di folder `uploads/`** | Apache tidak mengizinkan `.htaccess` tertentu. Folder itu belum dipakai, jadi tidak memengaruhi aplikasi. |
| **Halaman bukti pendaftaran kembali ke form** | Session sudah habis atau browser ditutup. Data pendaftaran tetap tersimpan di database dan dapat dilihat admin. |

---

## Sebelum Dipakai Sungguhan

Daftar periksa sebelum aplikasi dipakai untuk pendaftaran nyata:

- [ ] Ganti password akun `admin` dan `operator` (atau hapus akun yang tidak dipakai).
- [ ] Ganti `NAMA_SEKOLAH`, `TAHUN_AJARAN`, dan isi `informasi.php` dengan data resmi.
- [ ] Hapus `tes_backend.php` dan data uji di tabel `pendaftaran`.
- [ ] Pasang logo sekolah.
- [ ] Pastikan `config/database.php` memakai akun MySQL khusus aplikasi dengan password, bukan `root` tanpa password.
- [ ] Jika dipasang di server internet, aktifkan **HTTPS** dan matikan tampilan error PHP (`display_errors = Off` di `php.ini`).
- [ ] Atur pencadangan database (ekspor `db_ppdb` secara berkala lewat phpMyAdmin).
- [ ] Batasi akses ke phpMyAdmin dan jangan membiarkannya terbuka untuk umum.

---

## Catatan Pengembangan

- Gaya kode: PHP prosedural, nama fungsi dan variabel berbahasa Indonesia agar mudah dibaca siswa.
- Semua halaman memuat `includes/auth.php`, yang otomatis memuat `functions.php` dan memulai session aman.
- Halaman publik memakai `includes/header.php` dan `includes/footer.php`; halaman admin memakai `includes/admin_menu.php` dan `assets/css/admin.css`.
- Folder `uploads/` disiapkan untuk pengembangan fitur unggah berkas (foto atau ijazah) di masa depan. Fitur tersebut belum ada dan perlu validasi berkas yang aman bila ditambahkan.
