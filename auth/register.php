<?php
require_once '../config/config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: " . base_url('user/dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect all form data
    $nik = htmlspecialchars($_POST['nik']);
    $no_ak1 = htmlspecialchars($_POST['no_ak1']);
    $nama_depan = htmlspecialchars($_POST['nama_depan']);
    $nama_belakang = htmlspecialchars($_POST['nama_belakang']);
    $nama_lengkap = $nama_depan . ' ' . $nama_belakang;
    $tempat_lahir = htmlspecialchars($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama = htmlspecialchars($_POST['agama']);
    $status_perkawinan = htmlspecialchars($_POST['status_perkawinan']);
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
    $provinsi = htmlspecialchars($_POST['provinsi']);
    $kab_kota = htmlspecialchars($_POST['kab_kota']);
    $alamat_lengkap = htmlspecialchars($_POST['alamat_lengkap']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if ($password !== $konfirmasi_password) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        // Cek email exist
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            // Validasi NIK & AK 1 terhadap data referensi resmi (Read-Only)
            $cek_ak1 = $conn->prepare("SELECT id FROM ak1_reference WHERE nik = ? AND no_ak1 = ?");
            $cek_ak1->bind_param("ss", $nik, $no_ak1);
            $cek_ak1->execute();
            $res_ak1 = $cek_ak1->get_result();

            if ($res_ak1->num_rows == 0) {
                $error = "Data NIK atau Nomor AK 1 tidak ditemukan dalam sistem layanan AK 1. Pastikan Anda telah terdaftar di Dinas Ketenagakerjaan.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = 'user';
                
                $insert = $conn->prepare("INSERT INTO users (nik, no_ak1, nama_lengkap, nama_depan, nama_belakang, tempat_lahir, tanggal_lahir, agama, status_perkawinan, jenis_kelamin, provinsi, kab_kota, alamat_lengkap, no_hp, email, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insert->bind_param("sssssssssssssssss", $nik, $no_ak1, $nama_lengkap, $nama_depan, $nama_belakang, $tempat_lahir, $tanggal_lahir, $agama, $status_perkawinan, $jenis_kelamin, $provinsi, $kab_kota, $alamat_lengkap, $no_hp, $email, $hashed_password, $role);
                
                if ($insert->execute()) {
                    $_SESSION['registered'] = true;
                    header("Location: login_user.php");
                    exit;
                } else {
                    $error = "Terjadi kesalahan sistem: " . $conn->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Peserta - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <style>
        .auth-container {
            background: url('<?php echo base_url('img/background.png'); ?>') no-repeat center center fixed;
            background-size: cover;
            padding-top: 50px;
            padding-bottom: 50px;
            min-height: 100vh;
        }
        .auth-box {
            max-width: 1200px; /* Diperlebar lagi dari 1000px */
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .auth-logo { 
            color: #121D58; 
            text-align: center;
            margin-bottom: 2rem;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #121D58;
            border-bottom: 2px solid #121D58;
            padding-bottom: 8px;
            margin-top: 25px;
            margin-bottom: 20px;
        }
        /* Button colors handled by custom.css */
        .text-primary-custom {
            color: #121D58 !important;
        }
        .main-logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }
        .main-logo-container img {
            height: 60px;
            margin-right: 15px;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div>
        <div class="main-logo-container">
            <img src="<?php echo base_url('img/logo simpel.png'); ?>" alt="Logo Disnaker" style="height: 60px;" class="me-3">
            <h1 class="logo-brand mb-0" style="font-size: 3.5rem;">SIMPEL<span class="logo-dot">.</span></h1>
        </div>
        <div class="auth-box">
        <div class="auth-logo">
            <i class="bi bi-person-lines-fill mb-2" style="font-size: 4rem; color: #121D58;"></i>
            <h3 class="fw-bold">Registrasi Peserta</h3>
            <p class="text-muted">Lengkapi data diri Anda untuk mengikuti pelatihan</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <!-- Data Identitas -->
            <div class="section-title">Data Identitas</div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nik" class="form-label fw-bold">Nomor Induk Kependudukan (No. KTP) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukkan NIK 16 digit" required maxlength="16" pattern="[0-9]{16}" value="<?php echo isset($_POST['nik']) ? $_POST['nik'] : ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_ak1" class="form-label fw-bold">Nomor Kartu AK 1 <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="no_ak1" name="no_ak1" placeholder="Masukkan Nomor AK 1" required value="<?php echo isset($_POST['no_ak1']) ? $_POST['no_ak1'] : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_depan" class="form-label fw-bold">Nama Depan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_depan" name="nama_depan" placeholder="Masukkan Nama Depan" required value="<?php echo isset($_POST['nama_depan']) ? $_POST['nama_depan'] : ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama_belakang" class="form-label fw-bold">Nama Belakang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_belakang" name="nama_belakang" placeholder="Masukkan Nama Belakang" required value="<?php echo isset($_POST['nama_belakang']) ? $_POST['nama_belakang'] : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tempat_lahir" class="form-label fw-bold">Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Masukkan Tempat Lahir" required value="<?php echo isset($_POST['tempat_lahir']) ? $_POST['tempat_lahir'] : ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal_lahir" class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required value="<?php echo isset($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="agama" class="form-label fw-bold">Agama <span class="text-danger">*</span></label>
                    <select class="form-select" id="agama" name="agama" required>
                        <option value="">Pilih Agama</option>
                        <option value="Islam" <?php echo (isset($_POST['agama']) && $_POST['agama'] == 'Islam') ? 'selected' : ''; ?>>Islam</option>
                        <option value="Kristen" <?php echo (isset($_POST['agama']) && $_POST['agama'] == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
                        <option value="Katolik" <?php echo (isset($_POST['agama']) && $_POST['agama'] == 'Katolik') ? 'selected' : ''; ?>>Katolik</option>
                        <option value="Hindu" <?php echo (isset($_POST['agama']) && $_POST['agama'] == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                        <option value="Buddha" <?php echo (isset($_POST['agama']) && $_POST['agama'] == 'Buddha') ? 'selected' : ''; ?>>Buddha</option>
                        <option value="Konghucu" <?php echo (isset($_POST['agama']) && $_POST['agama'] == 'Konghucu') ? 'selected' : ''; ?>>Konghucu</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="status_perkawinan" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="status_perkawinan" name="status_perkawinan" required>
                        <option value="">Pilih Status</option>
                        <option value="Belum Kawin" <?php echo (isset($_POST['status_perkawinan']) && $_POST['status_perkawinan'] == 'Belum Kawin') ? 'selected' : ''; ?>>Belum Kawin</option>
                        <option value="Kawin" <?php echo (isset($_POST['status_perkawinan']) && $_POST['status_perkawinan'] == 'Kawin') ? 'selected' : ''; ?>>Kawin</option>
                        <option value="Cerai Hidup" <?php echo (isset($_POST['status_perkawinan']) && $_POST['status_perkawinan'] == 'Cerai Hidup') ? 'selected' : ''; ?>>Cerai Hidup</option>
                        <option value="Cerai Mati" <?php echo (isset($_POST['status_perkawinan']) && $_POST['status_perkawinan'] == 'Cerai Mati') ? 'selected' : ''; ?>>Cerai Mati</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="jenis_kelamin" class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki" <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php echo (isset($_POST['jenis_kelamin']) && $_POST['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
            </div>

            <!-- Domisili -->
            <div class="section-title">Domisili</div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="provinsi" class="form-label fw-bold">Provinsi <span class="text-danger">*</span></label>
                    <select class="form-select" id="provinsi" name="provinsi" required>
                        <option value="">Pilih Provinsi</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kab_kota" class="form-label fw-bold">Domisili (Kab/Kota) <span class="text-danger">*</span></label>
                    <select class="form-select" id="kab_kota" name="kab_kota" required disabled>
                        <option value="">Pilih Provinsi Terlebih Dahulu</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat_lengkap" class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" rows="3" placeholder="Masukkan Alamat Lengkap" required><?php echo isset($_POST['alamat_lengkap']) ? $_POST['alamat_lengkap'] : ''; ?></textarea>
            </div>

            <!-- Kontak & Akun -->
            <div class="section-title">Kontak & Akun</div>

            <div class="mb-3">
                <label for="no_hp" class="form-label fw-bold">Nomor WhatsApp/HP <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" required value="<?php echo isset($_POST['no_hp']) ? $_POST['no_hp'] : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" required value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="konfirmasi_password" class="form-label fw-bold">Konfirmasi Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi Password" required>
                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" id="btnDaftar" class="btn btn-primary-custom btn-lg" disabled>Daftar Sekarang</button>
            </div>

            <div class="mt-3 text-start">
                <div class="form-check">
                    <input class="form-check-input mt-1" type="checkbox" value="" id="policyCheckbox" required>
                    <label class="form-check-label text-muted" for="policyCheckbox" style="font-size: 0.95rem; line-height: 1.5;">
                        Dengan ini saya setuju dengan <a href="javascript:void(0)" class="text-dark fw-bold text-decoration-none border-bottom border-dark" data-bs-toggle="modal" data-bs-target="#privacyModal">Kebijakan Privasi</a> dan <a href="javascript:void(0)" class="text-dark fw-bold text-decoration-none border-bottom border-dark" data-bs-toggle="modal" data-bs-target="#privacyModal">Syarat & Ketentuan</a> Dinas Ketenagakerjaan Pemerintahan Kota Medan.
                    </label>
                </div>
            </div>
        </form>
        
        <div class="text-center mt-3">
            <p>Sudah punya akun? <a href="login_user.php" class="text-primary-custom fw-bold">Masuk disini</a></p>
        </div>
        </div>
    </div>
</div>

<!-- Modal Kebijakan Privasi -->
<div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="privacyModalLabel">Ketentuan Dan Privasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <h2 class="fw-bold mb-4" style="font-size: 2.5rem; color: #212529;">Ketentuan Dan Privasi</h2>
                
                <div class="privacy-content" style="font-size: 1.05rem; line-height: 1.7; color: #444;">
                    <p>Selamat Datang di halaman ketentuan penggunaan dan Layanan kebijakan privasi (Privacy Policy). Kebijakan Privasi membantu anda (Pengguna/Peserta) untuk lebih memahami informasi yang kami kumpulkan, alasan dan bagaimana cara kami menggunakannya untuk dapat membantu membangun layanan yang anda gunakan. Dengan Senang hati kami menyambut anda di aplikasi SIMPEL Dinas Ketenagakerjaan Kota Medan.</p>

                    <p>Untuk Informasi lebih lanjut, baca ketentuan penggunaan & pemberitahuan privasi sebelum menggunakan aplikasi ini. Dengan melanjutkan layanan ini anda, akan dianggap telah menyetujui ketentuan penggunaan & pemberitahuan kebijakan privasi.</p>
                    
                    <p>Jika anda tidak setuju dengan syarat ketentuan penggunaan & pemberitahuan kebijakan privasi, anda dapat tutup jendela aplikasi untuk menutup atau tidak melihat situs ini.</p>
                    
                    <p>Kami berhak, atas pertimbangan mutlak untuk mengubah, memodifikasi, menambahkan atau menghapus ketentuan dari peraturan ketentuan penggunaan & pemberitahuan kebijakan privasi setiap saat. Ketentuan penggunaan & pemberitahuan kebijakan privasi dapat berubah sewaktu – waktu, jadi silahkan periksa halaman ini secara berkala. Dengan membaca situs ini, anda dianggap setuju untuk menerima perubahan – perubahan tersebut.</p>
                    
                    <p>Jika anda tidak setuju dengan ketentuan penggunaan & pemberitahuan kebijakan privasi, maka anda tidak harus menggunakan aplikasi ini. Anda harus membatalkan akun pengguna yang terdaftar pada aplikasi kami.</p>

                    <h4 class="fw-bold mt-4 mb-3">Ketentuan Penggunaan</h4>
                    <p>Syarat ketentuan penggunaan ini adalah perjanjian antara pengguna dan Dinas ketenagakerjaan Kota Medan selaku penyelenggara sistem elektronik aplikasi SIMPEL Dinas Ketenagakerjaan Kota Medan, untuk layanan informasi Pelatihan Ketenagakerjaan kota medan, bagi seluruh angkatan kerja dan pelayanan lainnya. Syarat dan ketentuan penggunaan ini mengatur pengelolaan data pribadi pada SIMPEL Dinas Ketenagakerjaan Kota Medan. Setelah pengguna mengisi data pada form saat pendaftaran, aplikasi SIMPEL Dinas ketenagakerjaan kota medan melalui pihak Dinas Ketenagakerjaan Medan akan mengaktifkan akun pengguna yang sesuai dengan syarat dan ketentuan penggunaan sebagai berikut.</p>

                    <h5 class="fw-bold mt-4 mb-2">A. Pengguna SIMPEL Dinas Ketenagakerjaan Kota Medan Setuju Untuk:</h5>
                    <ul class="ps-3 mb-4">
                        <li>Menggunakan SIMPEL Dinas Ketenagakerjaan Kota Medan hanya untuk tujuan dengan cara yang sah terkait pendaftaran dan manajemen pelatihan.</li>
                        <li>Mematuhi semua panduan, pemberitahuan, peraturan operasional, kebijakan dan instruksi apapun terkait penggunaan SIMPEL Dinas Ketenagakerjaan Kota Medan, sekaligus seluruh perubahan yang diterbitkan oleh SIMPEL Dinas Ketenagakerjaan Kota Medan dari waktu ke waktu, baik karena alasan teknis atau kebijakan Dinas Ketenagakerjaan Kota Medan.</li>
                        <li>Menjamin informasi atau data pribadi yang pengguna berikan (seperti NIK, nama, alamat, dll) bersifat akurat dan benar.</li>
                    </ul>

                    <h5 class="fw-bold mt-4 mb-2">B. Pengguna yang berusia dibawah 18 Tahun:</h5>
                    <p>Dalam hal berusia di bawah 18 tahun, pengguna menyatakan dan menjamin bahwa pengguna telah memperoleh izin dari orang tua atau wali untuk mengikuti program pelatihan. Dengan memberikan persetujuan, orang tua atau wali dari pengguna setuju pada syarat dan ketentuan penggunaan ini.</p>

                    <h5 class="fw-bold mt-4 mb-2">C. Pengguna dilarang untuk:</h5>
                    <ul class="ps-3 mb-4">
                        <li>Menggunakan SIMPEL Dinas Ketenagakerjaan Kota Medan atau isinya untuk tujuan apapun yang melanggar hukum atau dilarang dalam syarat dan ketentuan penggunaan ini.</li>
                        <li>Mengambil, mengunduh, menggunakan atau menyimpan data pribadi dan/atau informasi pribadi tentang pengguna lain.</li>
                        <li>Mengirim virus, spam, program atau teknik lainnya yang dapat merusak sistem SIMPEL Dinas Ketenagakerjaan Kota Medan.</li>
                        <li>Mengubah atau mengatur ulang bagian apapun, yang akan menaruh beban berlebihan pada sistem komunikasi dan teknis kami.</li>
                        <li>Melakukan tindakan lainnya yang dapat menghambat pengoperasian SIMPEL Dinas Ketenagakerjaan Kota Medan.</li>
                    </ul>

                    <h5 class="fw-bold mt-4 mb-2">D. Penggunaan dan Penyebarluasan Data</h5>
                    <p>Jika pengguna menyebarkan bagian mana pun dari konten sistem SIMPEL Dinas Ketenagakerjaan Kota Medan yang melanggar syarat dan ketentuan penggunaan ini, hak untuk menggunakan aplikasi SIMPEL akan segera diberhentikan dan pihak berwenang dapat mengambil tindakan hukum yang diperlukan.</p>

                    <h5 class="fw-bold mt-4 mb-2">E. Gugatan Untuk Pelanggaran</h5>
                    <p>SIMPEL Dinas Ketenagakerjaan Kota Medan berhak untuk melakukan investigasi maupun melakukan gugatan terhadap bentuk pelanggaran seperti pengubahan perangkat lunak, penyalahgunaan data, atau tindakan peretasan sistem yang dapat merugikan penyelenggara. Penggunaan tidak sesuai dengan ketentuan hukum yang berlaku akan diserahkan kepada pihak yang berwenang.</p>

                    <h4 class="fw-bold mt-5 mb-3">Pemberitahuan Privasi</h4>
                    <p>Kebijakan privasi adalah perjanjian antara peserta dan Dinas ketenagakerjaan kota Medan untuk layanan informasi pelatihan ketenagakerjaan bagi angkatan kerja di Kota Medan. Kebijakan Privasi ini mengatur akses, penggunaan, dan perlindungan data pada aplikasi SIMPEL.</p>

                    <h5 class="fw-bold mt-4 mb-2">A. Penyimpanan Data Pribadi</h5>
                    <ul class="ps-3 mb-4">
                        <li>Data Pribadi pengguna seperti NIK, Nama Lengkap, Email, Nomor Handphone, dan dokumen pendukung pelatihan lainnya yang telah Anda simpan dalam aplikasi SIMPEL akan melalui proses verifikasi oleh Admin.</li>
                        <li>Apabila aplikasi SIMPEL tidak lagi digunakan atau akun dihentikan, data pribadi tetap akan dilindungi sesuai dengan standar keamanan data yang berlaku.</li>
                        <li>SIMPEL menggunakan infrastruktur penyimpanan yang dikelola oleh Dinas Ketenagakerjaan Kota Medan.</li>
                        <li>Data Pribadi peserta tidak akan diberikan atau disebarluaskan kepada pihak ketiga tanpa izin pengguna, kecuali untuk kepentingan administrasi pelatihan resmi.</li>
                    </ul>

                    <h5 class="fw-bold mt-4 mb-2">B. Hak Akses dan Koreksi Data</h5>
                    <p>Peserta dapat mengakses dan mengoreksi data pribadi yang telah diinput melalui profil pengguna di dalam aplikasi SIMPEL. Untuk bantuan lebih lanjut terkait kendala akses data, Anda dapat menghubungi Admin Dinas Ketenagakerjaan Kota Medan melalui kontak bantuan yang tersedia.</p>

                    <h5 class="fw-bold mt-4 mb-2">C. Perubahan Kebijakan Privasi</h5>
                    <p>Kebijakan Privasi ini dapat diperbaharui sewaktu-waktu sesuai dengan perkembangan sistem dan regulasi. Dengan tetap menggunakan aplikasi SIMPEL, maka peserta dianggap telah memahami dan menyetujui setiap perubahan yang ada.</p>
                </div>
            </div>
            <div class="modal-footer border-top-0 d-flex justify-content-center px-4 pb-4">
                <button type="button" class="btn btn-outline-dark fw-bold px-5 py-2" data-bs-dismiss="modal" style="border-width: 2px; border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Password Toggle
    function setupToggle(buttonId, inputId) {
        document.getElementById(buttonId).addEventListener('click', function (e) {
            const input = document.getElementById(inputId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    }

    setupToggle('togglePassword', 'password');
    setupToggle('toggleConfirmPassword', 'konfirmasi_password');

    // Load Provinces from API
    const provinsiSelect = document.getElementById('provinsi');
    const kabKotaSelect = document.getElementById('kab_kota');

    fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
        .then(response => response.json())
        .then(provinces => {
            provinces.forEach(province => {
                const option = document.createElement('option');
                option.value = province.name;
                option.textContent = province.name;
                option.dataset.id = province.id;
                provinsiSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error loading provinces:', error);
            alert('Gagal memuat data provinsi. Silakan refresh halaman.');
        });

    // Load Cities/Regencies when Province is selected
    provinsiSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const provinceId = selectedOption.dataset.id;
        
        // Reset and disable city select
        kabKotaSelect.innerHTML = '<option value="">Memuat...</option>';
        kabKotaSelect.disabled = true;
        
        if (provinceId) {
            fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`)
                .then(response => response.json())
                .then(regencies => {
                    kabKotaSelect.innerHTML = '<option value="">Pilih Domisili</option>';
                    regencies.forEach(regency => {
                        const option = document.createElement('option');
                        option.value = regency.name;
                        option.textContent = regency.name;
                        kabKotaSelect.appendChild(option);
                    });
                    kabKotaSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error loading regencies:', error);
                    kabKotaSelect.innerHTML = '<option value="">Gagal memuat data</option>';
                });
        } else {
            kabKotaSelect.innerHTML = '<option value="">Pilih Provinsi Terlebih Dahulu</option>';
        }
    });

    // NIK Validation (16 digits)
    document.getElementById('nik').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '').substring(0, 16);
    });

    // Policy Checkbox & Register Button Logic
    const policyCheckbox = document.getElementById('policyCheckbox');
    const btnDaftar = document.getElementById('btnDaftar');

    policyCheckbox.addEventListener('change', function() {
        btnDaftar.disabled = !this.checked;
    });

    // Prevent submit if not checked (as backup) and show alert
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!policyCheckbox.checked) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Silakan setujui Kebijakan Privasi dan Syarat & Ketentuan terlebih dahulu.',
                confirmButtonColor: '#121D58'
            });
        }
    });

    // Add click listener to disabled button container for feedback
    btnDaftar.parentElement.addEventListener('click', function() {
        if (btnDaftar.disabled) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Silakan centang persetujuan Kebijakan Privasi di bawah tombol daftar terlebih dahulu.',
                confirmButtonColor: '#121D58'
            });
        }
    });
</script>
</body>
</html>
