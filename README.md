# SIMPEL — Sistem Informasi Manajemen Pelatihan

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-PHPMailer%207.0-885630?style=for-the-badge&logo=composer&logoColor=white)

**SIMPEL (Sistem Informasi Manajemen Pelatihan)** adalah aplikasi web berbasis PHP dan MySQL yang dirancang untuk mendukung pengelolaan program pelatihan kerja dan sertifikasi pada **Dinas Ketenagakerjaan Kota Medan** — mulai dari publikasi pelatihan, registrasi peserta tervalidasi Kartu Pencari Kerja (AK 1), manajemen berkas digital, verifikasi admin, hingga penerbitan sertifikat dan laporan nominatif siap cetak.

---

## Daftar Isi

1. [Tentang Project](#1-tentang-project)
2. [Fitur Utama](#2-fitur-utama)
3. [Teknologi dan Tools](#3-teknologi-dan-tools)
4. [Struktur Folder](#4-struktur-folder)
5. [Persyaratan Sistem](#5-persyaratan-sistem)
6. [Cara Instalasi dan Menjalankan Project](#6-cara-instalasi-dan-menjalankan-project)
7. [Panduan Penggunaan](#7-panduan-penggunaan)
8. [Tampilan Aplikasi](#8-tampilan-aplikasi)
9. [Pengembang](#9-pengembang)

---

## 1. Tentang Project

### Latar Belakang
Penyelenggaraan pelatihan kompetensi kerja oleh Dinas Ketenagakerjaan melibatkan banyak tahapan administratif: penyebaran informasi jadwal pelatihan, pemeriksaan keabsahan pencari kerja melalui Kartu AK 1, pengumpulan dokumen persyaratan peserta, evaluasi kelulusan, penerbitan sertifikat bernomor resmi, serta penyusunan laporan pelaksanaan kegiatan. Apabila proses ini dikelola secara manual atau terpisah, risiko duplikasi data, berkas tercecer, dan keterlambatan pelaporan menjadi tinggi.

### Permasalahan yang Diselesaikan
- **Validasi Kepesertaan AK 1**: Memastikan pendaftar pelatihan adalah pencari kerja yang NIK dan Nomor AK 1-nya tercatat aktif pada data referensi resmi (`ak1_reference`).
- **Efisiensi Pengelolaan Berkas Peserta**: Menghilangkan kewajiban unggah ulang dokumen setiap kali mendaftar pelatihan melalui fitur **Brangkas Dokumen** di profil peserta.
- **Standarisasi Sertifikat & Laporan**: Mengotomatiskan penomoran sertifikat per pelatihan, pencantuman tanda tangan digital pejabat, dan pencetakan laporan nominatif peserta dengan kop surat resmi instansi.
- **Isolasi Sesi Multi-Role**: Memisahkan sesi autentikasi antara Administrator dan Peserta pada browser yang sama agar pengujian maupun operasional tidak saling menimpa.

### Tujuan dan Manfaat
- Menyediakan portal informasi pelatihan kerja yang mudah diakses oleh masyarakat/pencari kerja.
- Mempercepat proses seleksi, verifikasi berkas, dan penetapan status kelulusan oleh administrator.
- Menghasilkan arsip digital pendaftaran, sertifikat pelatihan, dan rekapitulasi efektivitas program pelatihan secara terstruktur.

---

## 2. Fitur Utama

### A. Portal Publik (`public/`)
- **Beranda (`public/index.php`)**: Menampilkan daftar pelatihan terbaru (maksimal 6 program yang belum berstatus selesai) lengkap dengan penyelenggara, logo perusahaan, lokasi, metode pelatihan (*Offline*, *Online*, *Hybrid*), jadwal pelaksanaan, periode pendaftaran, biaya (*Gratis* atau nominal Rupiah), dan badge status *Buka*/*Tutup* otomatis berdasarkan tanggal.
- **Katalog & Pencarian Pelatihan (`public/pelatihan.php`)**: Pencarian program pelatihan berdasarkan kata kunci (judul/deskripsi) serta filter metode pelatihan.
- **Detail Pelatihan (`public/detail_pelatihan.php`)**: Menampilkan flyer pelatihan, deskripsi lengkap, jadwal mulai–selesai, tenggat pendaftaran, kuota peserta, serta tombol aksi dinamis sesuai status login dan status pendaftaran peserta.
- **Halaman Tentang, FAQ & Kebijakan Privasi (`public/tentang.php`, `includes/footer.php`)**: Informasi profil aplikasi dengan animasi AOS dan efek *typewriter*, serta modal global **FAQ** dan **Ketentuan & Kebijakan Privasi**.

### B. Autentikasi & Keamanan (`auth/`, `config/`, `includes/`)
- **Registrasi Tervalidasi AK 1 (`auth/register.php`)**: Pendaftaran akun peserta baru dengan validasi NIK (16 digit) dan Nomor Kartu AK 1 terhadap tabel `ak1_reference`, serta pemilihan Provinsi dan Kabupaten/Kota secara dinamis melalui API Wilayah Indonesia.
- **Login Terpisah Admin & Peserta (`auth/login_admin.php`, `auth/login_user.php`)**: Menggunakan nama sesi terpisah (`SIMPEL_ADMIN_SESSION` dan `SIMPEL_USER_SESSION`) yang dikelola di `config/config.php`.
- **Lupa & Reset Password (`auth/forgot_password.php`, `auth/reset_password.php`)**: Pengiriman tautan reset password via SMTP Gmail (`PHPMailer`) dengan token acak ter-hash SHA-256 pada tabel `password_resets` dan masa berlaku 1 jam.
- **Proteksi Direktori Konfigurasi (`config/.htaccess`)**: Memblokir akses langsung browser ke `config/config.php` serta file sensitif lainnya.

### C. Panel Peserta (`user/`)
- **Dashboard Peserta (`user/dashboard.php`)**: Ringkasan statistik jumlah pendaftaran, pelatihan aktif (`diterima`), jumlah sertifikat, indikator persentase kelengkapan profil, serta tabel 5 pendaftaran terbaru.
- **Profil & Brangkas Dokumen (`user/profil.php`, `user/update_profil.php`)**: Pembaruan biodata lengkap, foto profil, ubah password, serta penyimpanan permanen dokumen wajib (**Pas Foto**, **Scan KTP**, **Scan Ijazah**) di direktori `uploads/berkas/`.
- **Formulir Pendaftaran Pelatihan (`user/form_daftar.php`)**: Validasi otomatis kelengkapan profil wajib dan masa berlaku AK 1 pada `ak1_reference` (menolak jika *tidak aktif* atau *kedaluwarsa*), serta otomatisasi penggunaan ulang dokumen dari Brangkas Dokumen atau sinkronisasi dokumen baru ke profil.
- **Riwayat Pelatihan (`user/riwayat_pelatihan.php`)**: Daftar seluruh riwayat pendaftaran pelatihan peserta beserta pencarian dan status (`menunggu`, `diterima`, `ditolak`, `lulus`, `tidak_lulus`).
- **Sertifikat Saya & Cetak Sertifikat (`user/sertifikat_saya.php`, `user/cetak_sertifikat.php`)**: Menampilkan sertifikat kelulusan dan menyediakan halaman cetak A4 *Landscape* menggunakan template resmi, tanggal terbit otomatis (H+2 dari tanggal selesai pelatihan), nama & NIP pejabat penandatangan, serta gambar tanda tangan digital.

### D. Panel Administrator (`admin/`)
- **Dashboard Admin (`admin/dashboard.php`)**: Menampilkan ringkasan total peserta, total pelatihan, total pendaftar masuk, jumlah lulusan, pintasan cepat, serta tabel pendaftar terbaru.
- **Manajemen Pelatihan (`admin/pelatihan.php`)**: Tambah, ubah, cari, dan hapus data pelatihan lengkap dengan editor deskripsi rich-text (*Summernote*), format input harga Rupiah, unggah flyer dan logo instansi/perusahaan, nama & NIP ketua instruktur, serta penentuan status pendaftaran otomatis berbasis tanggal.
- **Verifikasi Peserta & Kelulusan (`admin/peserta.php`)**: Filter berdasarkan pelatihan dan pencarian nama/NIK/email, pratinjau modal biodata & dokumen pendukung (Pas Foto, KTP, Ijazah), serta pembaruan status peserta. Saat status diubah menjadi **Lulus**, sistem menyiapkan form penerbitan sertifikat otomatis dengan penomoran berurutan (`001/DISNAKER/ROMAWI/TAHUN`), data pejabat, dan pewarisan gambar tanda tangan dari peserta sebelumnya pada pelatihan yang sama.
- **Referensi Data AK 1 (`admin/users_ak1.php`)**: Pemantauan status dan masa berlaku AK 1 peserta secara *read-only* hasil `LEFT JOIN` dengan tabel `ak1_reference`.
- **Pusat Sinkronisasi Data AK 1 (`admin/sync_ak1.php`, `admin/process_sync_ak1.php`, `admin/generate_csv_template.php`)**: Pengunduhan template CSV (`template_ak1_disnaker.csv`) dan unggah file CSV untuk sinkronisasi massal (*UPSERT*) data referensi NIK dan AK 1.
- **Daftar Sertifikat Terbit (`admin/sertifikat.php`)**: Pencarian, filter per pelatihan, dan cetak ulang sertifikat peserta yang telah diterbitkan.
- **Rekapitulasi & Cetak Laporan (`admin/laporan.php`, `admin/laporan_detail.php`)**: Statistik global program pelatihan, persentase efektivitas kelulusan per pelatihan, serta halaman *Daftar Nominatif Peserta* siap cetak lengkap dengan kop surat resmi Dinas Ketenagakerjaan Kota Medan dan kolom tanda tangan Ketua Instruktur.

---

## 3. Teknologi dan Tools

| Kategori | Teknologi / Library | Fungsi dalam Project |
| :--- | :--- | :--- |
| **Bahasa Pemrograman** | PHP 8.1+ | Logika server-side, manajemen sesi terpisah, autentikasi, upload berkas, dan rendering halaman dinamis. |
| **Database** | MySQL / MariaDB (`mysqli`) | Penyimpanan relasional untuk tabel `users`, `ak1_reference`, `pelatihan`, `pendaftaran`, `sertifikat`, dan `password_resets` menggunakan prepared statements. |
| **Dependency Manager** | Composer (`phpmailer/phpmailer ^7.0`) | Mengelola library **PHPMailer** (`v7.0.2`) untuk pengiriman email reset password melalui SMTP Gmail. |
| **Framework & UI CSS** | Bootstrap 5.3.0 & Bootstrap Icons (CDN), Custom CSS | Tata letak responsif, komponen modal/tabel/form, ikon antarmuka, dan kustomisasi tema di `assets/css/custom.css`. |
| **Library JavaScript** | SweetAlert2, Summernote Lite 0.8.18, jQuery 3.6.0, AOS 2.3.1, PaperCSS 0.3.0, Chart.js | Popup konfirmasi/alert interaktif, rich-text editor deskripsi pelatihan, animasi scroll, dan layout cetak sertifikat ukuran A4 *landscape*. |
| **API Eksternal** | Emsifa API Wilayah Indonesia | Pengisian data dropdown Provinsi dan Kabupaten/Kota secara dinamis pada formulir registrasi peserta. |
| **Web Server** | Apache (XAMPP) & `.htaccess` | Menjalankan aplikasi PHP lokal serta mengamankan direktori konfigurasi dan akses indeks direktori. |

---

## 4. Struktur Folder

```text
simpel/
├── admin/                          # Modul panel Administrator
│   ├── includes/
│   │   └── sidebar.php             # Navigasi sidebar panel admin
│   ├── dashboard.php               # Dashboard statistik & aktivitas admin
│   ├── generate_csv_template.php   # Generator unduhan template CSV data AK 1
│   ├── index.php                   # Redirect otomatis ke dashboard/login admin
│   ├── laporan.php                 # Rekapitulasi program pelatihan & efektivitas
│   ├── laporan_detail.php          # Daftar nominatif peserta & cetak laporan ber-kop surat
│   ├── pelatihan.php               # Manajemen CRUD program pelatihan + Summernote
│   ├── peserta.php                 # Verifikasi berkas peserta & penerbitan sertifikat
│   ├── process_sync_ak1.php        # Pemroses import & UPSERT CSV ke ak1_reference
│   ├── sertifikat.php              # Daftar dan cetak sertifikat yang telah terbit
│   ├── sync_ak1.php                # Halaman pusat sinkronisasi data AK 1
│   └── users_ak1.php               # Monitoring referensi data AK 1 peserta (read-only)
├── assets/
│   ├── css/
│   │   └── custom.css              # Stylesheet kustom aplikasi (tema, sidebar, status pill, dll.)
│   ├── images/                     # Folder aset gambar tambahan
│   └── js/                         # Folder skrip JS tambahan
├── auth/                           # Modul autentikasi & manajemen akses
│   ├── forgot_password.php         # Permintaan tautan reset password via email
│   ├── login_admin.php             # Halaman login khusus administrator
│   ├── login_user.php              # Halaman login peserta
│   ├── logout.php                  # Logout sesi peserta
│   ├── logout_admin.php            # Logout sesi administrator
│   ├── register.php                # Registrasi peserta dengan validasi AK 1 & API wilayah
│   └── reset_password.php          # Pembaruan password menggunakan token reset
├── config/
│   ├── .htaccess                   # Proteksi akses langsung ke config.php
│   ├── config.example.php          # Template konfigurasi database, base URL, dan SMTP
│   └── config.php                  # Konfigurasi lokal aktif (diabaikan oleh .gitignore)
├── docs/
│   └── screenshots/                # Direktori penyimpanan dokumentasi screenshot aplikasi
├── img/                            # Aset gambar statis UI & template sertifikat
│   ├── background.png              # Latar belakang halaman autentikasi
│   ├── disnaker.png                # Logo Dinas Ketenagakerjaan (sidebar & kop laporan)
│   ├── kantor.jpg                  # Gambar samping halaman login
│   ├── logo simpel.png             # Logo utama aplikasi SIMPEL
│   └── template_sertifikat.png     # Background template sertifikat kelulusan A4
├── includes/                       # Komponen layout & utilitas global
│   ├── footer.php                  # Footer publik + modal global FAQ & Kebijakan Privasi
│   ├── header.php                  # Navbar & header HTML publik
│   └── mailer.php                  # Fungsi pengiriman email SMTP menggunakan PHPMailer
├── public/                         # Halaman publik yang dapat diakses tanpa login
│   ├── detail_pelatihan.php        # Detail program pelatihan & status pendaftaran
│   ├── index.php                   # Halaman beranda & pelatihan terbaru
│   ├── pelatihan.php               # Katalog seluruh pelatihan + pencarian & filter metode
│   └── tentang.php                 # Halaman profil, visi, misi, dan tujuan SIMPEL
├── uploads/                        # Direktori unggahan berkas dinamis (isi diabaikan .gitignore)
│   ├── berkas/                     # Brangkas dokumen permanen peserta (KTP, Ijazah, Pas Foto)
│   ├── logo_perusahaan/            # Logo instansi/perusahaan penyelenggara pelatihan
│   ├── pelatihan/                  # Flyer/gambar utama pelatihan
│   ├── pendaftaran/                # Salinan berkas per pendaftaran (pas_foto, scan_ktp, scan_ijazah)
│   ├── sertifikat/                 # Direktori penyimpanan berkas sertifikat
│   └── signatures/                 # Gambar tanda tangan digital pejabat sertifikat
├── user/                           # Modul panel Peserta
│   ├── includes/
│   │   └── sidebar.php             # Navigasi sidebar panel peserta
│   ├── cetak_sertifikat.php        # Tampilan & cetak sertifikat kelulusan (A4 Landscape)
│   ├── dashboard.php               # Dashboard peserta & indikator kelengkapan profil
│   ├── form_daftar.php             # Formulir pendaftaran pelatihan & validasi AK 1
│   ├── profil.php                  # Pengaturan biodata & Brangkas Dokumen peserta
│   ├── riwayat_pelatihan.php       # Daftar riwayat & status pendaftaran pelatihan
│   ├── sertifikat_saya.php         # Daftar sertifikat yang dimiliki peserta
│   └── update_profil.php           # Proses pembaruan profil, dokumen, dan password
├── .gitignore                      # Daftar file/folder yang tidak diunggah ke GitHub
├── .htaccess                       # Konfigurasi keamanan Apache root project
├── composer.json                   # Definisi dependency PHP (phpmailer/phpmailer)
├── composer.lock                   # Lock versi dependency Composer
├── database.sql                    # Skema lengkap database simpel_db & akun admin awal
├── index.php                       # Entry point yang mengarahkan ke public/index.php
└── README.md                       # Dokumentasi utama repository
```

---

## 5. Persyaratan Sistem

- **Web Server**: Apache (direkomendasikan menggunakan **XAMPP** atau **Laragon**).
- **PHP**: Versi **7.4** atau **8.1+** dengan ekstensi aktif `mysqli`, `openssl`, `mbstring`, dan `fileinfo`.
- **Database**: **MySQL** atau **MariaDB** (versi 10.4+ direkomendasikan).
- **Composer**: Terinstal secara global untuk mengunduh dependency PHP (`vendor/`).
- **Koneksi Internet**: Diperlukan saat runtime untuk memuat asset CDN (Bootstrap, Icons, SweetAlert2, Summernote, AOS, PaperCSS, Google Fonts), API Wilayah Indonesia (`emsifa.com`), dan pengiriman email SMTP Gmail.

---

## 6. Cara Instalasi dan Menjalankan Project

### 1. Clone Repository
Letakkan project di dalam direktori root web server Anda (misalnya `C:\xampp\htdocs\`):

```bash
git clone https://github.com/2608Dinaria/SIMPEL-Sistem-Informasi-Manajemen-Pelatihan.git simpel
cd simpel
```

### 2. Instal Dependency PHP
Unduh `phpmailer/phpmailer` menggunakan Composer:

```bash
composer install
```

### 3. Setup Database
1. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau terminal MySQL.
3. Impor file `database.sql` yang sudah menyediakan skema database `simpel_db` beserta seluruh tabel (`users`, `ak1_reference`, `pelatihan`, `pendaftaran`, `sertifikat`, `password_resets`) dan 1 akun admin bawaan:

```bash
mysql -u root < database.sql
```

### 4. Konfigurasi Aplikasi (`config/config.php`)
Salin file template konfigurasi menjadi `config/config.php`:

```bash
# Windows (PowerShell / CMD)
copy config\config.example.php config\config.php

# Linux / macOS
cp config/config.example.php config/config.php
```

Buka `config/config.php` dan sesuaikan pengaturan berikut:

```php
// Konfigurasi Database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'simpel_db';

// Sesuaikan dengan nama folder di htdocs
$base_url = 'http://localhost/simpel/';

// Konfigurasi SMTP Gmail (opsional, untuk fitur Lupa Password)
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-gmail-app-password');
define('SMTP_FROM_EMAIL', 'your-email@gmail.com');
```

> **Catatan**: Gunakan **App Password** Google (bukan password akun Gmail utama) apabila mengaktifkan fitur pengiriman email reset password.

### 5. Pastikan Izin Direktori Upload
Pastikan folder `uploads/` beserta seluruh subdirektorinya dapat ditulis oleh web server (pada Windows/XAMPP secara default sudah aktif).

### 6. Jalankan Aplikasi
Akses aplikasi melalui browser:
- **Portal Publik**: `http://localhost/simpel/`
- **Login Peserta**: `http://localhost/simpel/auth/login_user.php`
- **Login Admin**: `http://localhost/simpel/auth/login_admin.php`

**Kredensial Admin Bawaan** (dari `database.sql`):
- **Email**: `admin@simpel.com`
- **Password**: `password` *(segera ganti setelah login atau melalui database untuk penggunaan produksi)*

---

## 7. Panduan Penggunaan

### Alur Administrator
1. **Login Admin**: Masuk melalui `auth/login_admin.php`.
2. **Sinkronisasi Data AK 1**: Buka menu **Sinkronisasi** (`admin/sync_ak1.php`), unduh template CSV jika diperlukan, lalu unggah daftar NIK dan Nomor AK 1 resmi agar peserta terkait dapat melakukan registrasi. Pantau daftar pada menu **Data AK 1** (`admin/users_ak1.php`).
3. **Kelola Program Pelatihan**: Buka menu **Pelatihan** (`admin/pelatihan.php`), klik **Tambah Pelatihan**, isi detail penyelenggara, instruktur, lokasi, metode, kuota, biaya, rentang tanggal pendaftaran, jadwal pelaksanaan, flyer, dan deskripsi rich-text.
4. **Verifikasi Peserta & Penetapan Kelulusan**: Buka menu **Verifikasi Peserta** (`admin/peserta.php`), klik **Detail** untuk meninjau biodata serta dokumen (Pas Foto, KTP, Ijazah), lalu klik **Status** untuk mengubah status ke `Diterima`, `Ditolak`, `Tidak Lulus`, atau `Lulus`.
5. **Penerbitan Sertifikat**: Saat status peserta dipilih `Lulus`, isi/konfirmasi nomor sertifikat otomatis, nama pejabat, NIP, dan unggah gambar tanda tangan digital. Sertifikat yang terbit dapat dilihat dan dicetak ulang pada menu **Sertifikat** (`admin/sertifikat.php`).
6. **Cetak Laporan Pelatihan**: Buka menu **Laporan** (`admin/laporan.php`), pilih **Detail** pada pelatihan yang diinginkan (`admin/laporan_detail.php`), tentukan tanggal laporan, lalu klik **Cetak Laporan**.

### Alur Peserta
1. **Registrasi Akun**: Buka halaman **Daftar** (`auth/register.php`), isi NIK (16 digit) dan Nomor Kartu AK 1 yang valid di sistem Disnaker, lengkapi biodata, pilih domisili Provinsi/Kabupaten-Kota, setujui Kebijakan Privasi, dan kirim pendaftaran.
2. **Login & Lengkapi Brangkas Dokumen**: Masuk melalui `auth/login_user.php`, buka menu **Profil Saya** (`user/profil.php`) untuk melengkapi biodata dan mengunggah berkas wajib (**Pas Foto**, **Scan KTP**, **Scan Ijazah**) agar indikator profil mencapai 100%.
3. **Cari & Daftar Pelatihan**: Jelajahi pelatihan pada halaman **Beranda** atau **Pelatihan** (`public/pelatihan.php`), buka detail pelatihan yang sedang berstatus **Buka**, lalu klik **DAFTAR SEKARANG** (`user/form_daftar.php`). Sistem otomatis memvalidasi keaktifan AK 1 dan mengambil berkas dari Brangkas Dokumen.
4. **Pantau Status & Unduh Sertifikat**: Pantau perkembangan status seleksi di **Riwayat Pelatihan** (`user/riwayat_pelatihan.php`). Setelah dinyatakan **Lulus**, buka menu **Sertifikat Saya** (`user/sertifikat_saya.php`) dan klik **Download / Cetak** (`user/cetak_sertifikat.php`) untuk mencetak sertifikat berformat A4 *Landscape*.

---

## 8. Tampilan Aplikasi

Berikut dokumentasi antarmuka aplikasi **SIMPEL** yang dijalankan secara lokal (tersimpan di direktori [`docs/screenshots/`](docs/screenshots/)):

### 1. Portal Publik & Katalog Pelatihan
| Halaman Beranda Publik | Katalog & Filter Pelatihan |
| :---: | :---: |
| ![Halaman Beranda Publik](docs/screenshots/01-beranda-publik.png) | ![Katalog & Filter Pelatihan](docs/screenshots/02-katalog-pelatihan.png) |

### 2. Detail Pelatihan & Registrasi Peserta (Validasi AK 1)
| Halaman Detail Pelatihan | Halaman Registrasi Peserta |
| :---: | :---: |
| ![Halaman Detail Pelatihan](docs/screenshots/03-detail-pelatihan.png) | ![Halaman Registrasi Peserta](docs/screenshots/04-registrasi-login.png) |

### 3. Panel Peserta & Pendaftaran
| Dashboard Peserta | Form Pendaftaran (Otomatisasi Dokumen) |
| :---: | :---: |
| ![Dashboard Peserta](docs/screenshots/05-dashboard-peserta.png) | ![Form Pendaftaran Pelatihan](docs/screenshots/06-form-pendaftaran.png) |

### 4. Sertifikat Digital Siap Cetak (A4 Landscape)
![Sertifikat Digital Siap Cetak](docs/screenshots/07-cetak-sertifikat.png)

### 5. Panel Administrator & Laporan
| Manajemen Pelatihan Admin | Verifikasi Peserta & Kelulusan |
| :---: | :---: |
| ![Manajemen Pelatihan Admin](docs/screenshots/08-admin-pelatihan.png) | ![Verifikasi Peserta & Kelulusan](docs/screenshots/09-admin-verifikasi-ak1.png) |

#### Laporan Nominatif Peserta Siap Cetak
![Laporan Nominatif Peserta](docs/screenshots/10-laporan-nominatif.png)

---

## 9. Pengembang

**Dinaria Simatupang**

Project **SIMPEL (Sistem Informasi Manajemen Pelatihan)** ini dikembangkan sebagai bagian dari portofolio pengembangan kemampuan dan pengalaman saya dalam merancang serta membangun aplikasi web *full-stack* berbasis PHP dan MySQL, mulai dari perancangan skema database relasional, pengelolaan autentikasi multi-role, integrasi SMTP email dan API wilayah, manajemen unggahan dokumen, hingga pembuatan output sertifikat dan laporan cetak.

