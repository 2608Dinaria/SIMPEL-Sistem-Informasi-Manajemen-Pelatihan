<?php
require_once '../config/config.php';

// Authentication check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login_user.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Get training data
$stmt = $conn->prepare("SELECT * FROM pelatihan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pelatihan = $stmt->get_result()->fetch_assoc();

if (!$pelatihan) {
    header("Location: ../public/index.php");
    exit;
}

// Check if already registered
$cek = $conn->prepare("SELECT id FROM pendaftaran WHERE user_id = ? AND pelatihan_id = ?");
$cek->bind_param("ii", $user_id, $id);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    $_SESSION['registration_error'] = "Anda sudah mendaftar pelatihan ini!";
    header("Location: ../public/detail_pelatihan.php?id=" . $id);
    exit;
}

// Get user profile data
$u = $conn->prepare("SELECT * FROM users WHERE id = ?");
$u->bind_param("i", $user_id);
$u->execute();
$user = $u->get_result()->fetch_assoc();

// Forced Profile Completion Check
$required_profile_fields = ['nik', 'nama_lengkap', 'pas_foto_dok', 'scan_ktp_dok', 'scan_ijazah_dok'];
$is_profile_complete = true;
foreach ($required_profile_fields as $field) {
    if (empty($user[$field])) {
        $is_profile_complete = false;
        break;
    }
}

if (!$is_profile_complete) {
    $_SESSION['error'] = "Silakan lengkapi biodata dan dokumen wajib (Foto, KTP, Ijazah) di profil Anda sebelum dapat mendaftar pelatihan.";
    header("Location: profil.php");
    exit;
}

// AK 1 Validation (Read-Only from ak1_reference)
$today = date('Y-m-d');
$ak1_valid = true;
$ak1_msg = "";

// Ambil data resmi dari tabel referensi
$ref_stmt = $conn->prepare("SELECT status_ak1, ak1_berlaku_sampai FROM ak1_reference WHERE nik = ?");
$ref_stmt->bind_param("s", $user['nik']);
$ref_stmt->execute();
$ref_ak1 = $ref_stmt->get_result()->fetch_assoc();

if (!$ref_ak1) {
    $ak1_valid = false;
    $ak1_msg = "Data AK 1 Anda tidak ditemukan dalam sistem referensi resmi. Silakan hubungi Dinas Ketenagakerjaan.";
} elseif ($ref_ak1['status_ak1'] === 'tidak_aktif') {
    $ak1_valid = false;
    $ak1_msg = "Status AK 1 Anda tidak aktif.";
} elseif ($ref_ak1['status_ak1'] === 'kedaluwarsa' || ($ref_ak1['ak1_berlaku_sampai'] && $ref_ak1['ak1_berlaku_sampai'] < $today)) {
    $ak1_valid = false;
    $ak1_msg = "AK 1 Anda telah kedaluwarsa. Silakan melakukan perpanjangan AK 1 di Dinas Ketenagakerjaan.";
}

if (!$ak1_valid) {
    $_SESSION['registration_error'] = $ak1_msg;
    header("Location: ../public/detail_pelatihan.php?id=" . $id);
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pendidikan = htmlspecialchars($_POST['pendidikan_terakhir']);
    $pekerjaan = htmlspecialchars($_POST['pekerjaan_sekarang']);
    $alasan = htmlspecialchars($_POST['alasan_mengikuti']);
    
    // File upload logic
    $pas_foto = "";
    $scan_ktp = "";
    $scan_ijazah = "";
    
    // Helper function for upload with validation
    function upload_filereg($file, $target_dir, &$error_msg) {
        if (!isset($file) || $file['error'] == 4) return ""; // No file uploaded
        if ($file['error'] != 0) {
            $error_msg = "Terjadi kesalahan upload pada file " . $file['name'];
            return "";
        }
        
        // Validation: Size (Max 2MB)
        $max_size = 2 * 1024 * 1024; // 2MB in bytes
        if ($file['size'] > $max_size) {
            $error_msg = "Ukuran file " . $file['name'] . " terlalu besar. Maksimal 2MB.";
            return "";
        }

        // Validation: Type
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        if (!in_array($ext, $allowed)) {
            $error_msg = "Format file " . $file['name'] . " tidak didukung. Gunakan JPG, PNG, atau PDF.";
            return "";
        }
        
        $filename = uniqid() . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], "../" . $target_dir . "/" . $filename)) {
            return $filename;
        }
        $error_msg = "Gagal menyimpan file " . $file['name'];
        return "";
    }

    $upload_error = "";
    
    // Process Pas Foto
    if (isset($_FILES['pas_foto']) && $_FILES['pas_foto']['error'] != 4) {
        $pas_foto = upload_filereg($_FILES['pas_foto'], 'uploads/pendaftaran/pas_foto', $upload_error);
    } elseif (!empty($user['pas_foto_dok'])) {
        // Use from vault: copy to pendaftaran folder to keep histories consistent
        $vault_path = "../uploads/berkas/" . $user['pas_foto_dok'];
        $new_name = uniqid() . "_" . $user['pas_foto_dok'];
        if (copy($vault_path, "../uploads/pendaftaran/pas_foto/" . $new_name)) {
            $pas_foto = $new_name;
        } else {
            $upload_error = "Gagal mengambil Pas Foto dari profil.";
        }
    }

    // Process Scan KTP
    if (!$upload_error) {
        if (isset($_FILES['scan_ktp']) && $_FILES['scan_ktp']['error'] != 4) {
            $scan_ktp = upload_filereg($_FILES['scan_ktp'], 'uploads/pendaftaran/scan_ktp', $upload_error);
        } elseif (!empty($user['scan_ktp_dok'])) {
            $vault_path = "../uploads/berkas/" . $user['scan_ktp_dok'];
            $new_name = uniqid() . "_" . $user['scan_ktp_dok'];
            if (copy($vault_path, "../uploads/pendaftaran/scan_ktp/" . $new_name)) {
                $scan_ktp = $new_name;
            } else {
                $upload_error = "Gagal mengambil Scan KTP dari profil.";
            }
        }
    }

    // Process Scan Ijazah
    if (!$upload_error) {
        if (isset($_FILES['scan_ijazah']) && $_FILES['scan_ijazah']['error'] != 4) {
            $scan_ijazah = upload_filereg($_FILES['scan_ijazah'], 'uploads/pendaftaran/scan_ijazah', $upload_error);
        } elseif (!empty($user['scan_ijazah_dok'])) {
            $vault_path = "../uploads/berkas/" . $user['scan_ijazah_dok'];
            $new_name = uniqid() . "_" . $user['scan_ijazah_dok'];
            if (copy($vault_path, "../uploads/pendaftaran/scan_ijazah/" . $new_name)) {
                $scan_ijazah = $new_name;
            } else {
                $upload_error = "Gagal mengambil Scan Ijazah dari profil.";
            }
        }
    }

    if ($upload_error) {
        $error = $upload_error;
    } elseif (empty($pas_foto) || empty($scan_ktp) || empty($scan_ijazah)) {
        $error = "Dokumen pendaftaran tidak lengkap. Silakan unggah dokumen atau lengkapi profil Anda.";
    } else {
        // Sync new uploads to Profile (Vault) if they were just uploaded
        $update_vault_sqls = [];
        if (isset($_FILES['pas_foto']) && $_FILES['pas_foto']['error'] == 0) {
            // New upload during registration, sync to profile
            $source = "../uploads/pendaftaran/pas_foto/" . $pas_foto;
            $vault_name = "pas_foto_dok_" . $user_id . "_" . time() . "." . pathinfo($pas_foto, PATHINFO_EXTENSION);
            if (copy($source, "../uploads/berkas/" . $vault_name)) {
                // Delete old vault file if exists
                if (!empty($user['pas_foto_dok']) && file_exists("../uploads/berkas/" . $user['pas_foto_dok'])) {
                    @unlink("../uploads/berkas/" . $user['pas_foto_dok']);
                }
                $update_vault_sqls[] = "pas_foto_dok = '$vault_name'";
            }
        }
        if (isset($_FILES['scan_ktp']) && $_FILES['scan_ktp']['error'] == 0) {
            $source = "../uploads/pendaftaran/scan_ktp/" . $scan_ktp;
            $vault_name = "scan_ktp_dok_" . $user_id . "_" . time() . "." . pathinfo($scan_ktp, PATHINFO_EXTENSION);
            if (copy($source, "../uploads/berkas/" . $vault_name)) {
                if (!empty($user['scan_ktp_dok']) && file_exists("../uploads/berkas/" . $user['scan_ktp_dok'])) {
                    @unlink("../uploads/berkas/" . $user['scan_ktp_dok']);
                }
                $update_vault_sqls[] = "scan_ktp_dok = '$vault_name'";
            }
        }
        if (isset($_FILES['scan_ijazah']) && $_FILES['scan_ijazah']['error'] == 0) {
            $source = "../uploads/pendaftaran/scan_ijazah/" . $scan_ijazah;
            $vault_name = "scan_ijazah_dok_" . $user_id . "_" . time() . "." . pathinfo($scan_ijazah, PATHINFO_EXTENSION);
            if (copy($source, "../uploads/berkas/" . $vault_name)) {
                if (!empty($user['scan_ijazah_dok']) && file_exists("../uploads/berkas/" . $user['scan_ijazah_dok'])) {
                    @unlink("../uploads/berkas/" . $user['scan_ijazah_dok']);
                }
                $update_vault_sqls[] = "scan_ijazah_dok = '$vault_name'";
            }
        }

        if (!empty($update_vault_sqls)) {
            $vault_sql = "UPDATE users SET " . implode(", ", $update_vault_sqls) . " WHERE id = $user_id";
            $conn->query($vault_sql);
        }

        $stmt = $conn->prepare("INSERT INTO pendaftaran (user_id, pelatihan_id, pendidikan_terakhir, pekerjaan_sekarang, alasan_mengikuti, pas_foto, scan_ktp, scan_ijazah) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissssss", $user_id, $id, $pendidikan, $pekerjaan, $alasan, $pas_foto, $scan_ktp, $scan_ijazah);
        
        if ($stmt->execute()) {
            $_SESSION['registration_success'] = "Pendaftaran Anda untuk pelatihan '" . $pelatihan['nama_pelatihan'] . "' berhasil dikirim! Silakan tunggu verifikasi admin.";
            header("Location: ../public/detail_pelatihan.php?id=" . $id);
            exit;
        } else {
            $error = "Terjadi kesalahan sistem: " . $conn->error;
        }
    }
}

$page_title = "Formulir Pendaftaran Pelatihan";
require_once '../includes/header.php';
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../public/index.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="../public/detail_pelatihan.php?id=<?php echo $id; ?>">Detail Pelatihan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Form Pendaftaran</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i> Formulir Pendaftaran Pelatihan</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h6 class="fw-bold text-muted text-uppercase small">Program Pelatihan:</h6>
                        <h4 class="fw-bold text-dark"><?php echo htmlspecialchars($pelatihan['nama_pelatihan']); ?></h4>
                        <p class="mb-0 text-muted"><i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($pelatihan['lokasi']); ?></p>
                    </div>

                    <hr class="mb-4">

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if (!empty($user['pas_foto_dok']) && !empty($user['scan_ktp_dok']) && !empty($user['scan_ijazah_dok'])): ?>
                        <div class="alert alert-success bg-opacity-10 border-0 shadow-sm d-flex align-items-center mb-4">
                            <i class="bi bi-magic fs-4 me-3 text-success"></i>
                            <div>
                                <div class="fw-bold text-success">Otomatisasi Dokumen Aktif</div>
                                <div class="small text-muted">Dokumen Anda (KTP, Foto, Ijazah) telah ditemukan di profil. Anda tidak perlu mengunggah ulang kecuali ingin menggunakan file baru.</div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <!-- Data Diri (Read-only for confirmation) -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold text-muted small">NAMA LENGKAP</label>
                                <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-muted small">NIK (NO. KTP)</label>
                                <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($user['nik']); ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-muted small">EMAIL</label>
                                <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            </div>
                        </div>

                        <div class="section-title h6 fw-bold text-primary mb-3 mt-4 border-bottom pb-2">Data Tambahan</div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pendidikan_terakhir" class="form-label fw-bold">Pendidikan Terakhir <span class="text-danger">*</span></label>
                                <select class="form-select" id="pendidikan_terakhir" name="pendidikan_terakhir" required>
                                    <option value="">Pilih Pendidikan</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA/SMK">SMA/SMK</option>
                                    <option value="D1/D2/D3">D1/D2/D3</option>
                                    <option value="D4/S1">D4/S1</option>
                                    <option value="S2/S3">S2/S3</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="pekerjaan_sekarang" class="form-label fw-bold">Pekerjaan Sekarang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pekerjaan_sekarang" name="pekerjaan_sekarang" placeholder="Misal: Belum Bekerja, Mahasiswa, Buruh" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alasan_mengikuti" class="form-label fw-bold">Motivasi/Alasan Mengikuti Pelatihan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alasan_mengikuti" name="alasan_mengikuti" rows="3" placeholder="Sebutkan alasan Anda ingin mengikuti program ini" required></textarea>
                        </div>

                        <div class="section-title h6 fw-bold text-primary mb-3 mt-4 border-bottom pb-2">Unggah Dokumen (Wajib)</div>
                        <p class="text-muted small mb-3">Format yang diperbolehkan: JPG, PNG, atau PDF. Maksimal 2MB per file.</p>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pas_foto" class="form-label fw-bold">Pas Foto <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pas_foto" name="pas_foto" accept="image/jpeg,image/png,application/pdf" <?php echo empty($user['pas_foto_dok']) ? 'required' : ''; ?>>
                                <div class="mt-1 d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Foto terbaru (pakaian rapi)</small>
                                    <?php if (!empty($user['pas_foto_dok'])): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success small border-0"><i class="bi bi-check-circle-fill me-1"></i> Tersedia di Profil</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="scan_ktp" class="form-label fw-bold">Scan KTP <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="scan_ktp" name="scan_ktp" accept="image/jpeg,image/png,application/pdf" <?php echo empty($user['scan_ktp_dok']) ? 'required' : ''; ?>>
                                <div class="mt-1 d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Pastikan NIK terlihat jelas</small>
                                    <?php if (!empty($user['scan_ktp_dok'])): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success small border-0"><i class="bi bi-check-circle-fill me-1"></i> Tersedia di Profil</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="scan_ijazah" class="form-label fw-bold">Scan Ijazah Terakhir <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="scan_ijazah" name="scan_ijazah" accept="image/jpeg,image/png,application/pdf" <?php echo empty($user['scan_ijazah_dok']) ? 'required' : ''; ?>>
                            <div class="mt-1 d-flex justify-content-between align-items-center">
                                <small class="text-muted">Scan ijazah pendidikan terakhir</small>
                                <?php if (!empty($user['scan_ijazah_dok'])): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success small border-0"><i class="bi bi-check-circle-fill me-1"></i> Tersedia di Profil</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" required>
                            <label class="form-check-label small" for="flexCheckDefault">
                                Saya menyatakan bahwa data yang saya berikan adalah benar dan dapat dipertanggungjawabkan. Saya bersedia mengikuti seluruh peraturan yang berlaku selama proses pelatihan.
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill shadow-sm">KIRIM PENDAFTARAN</button>
                            <a href="../public/detail_pelatihan.php?id=<?php echo $id; ?>" class="btn btn-light rounded-pill">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
