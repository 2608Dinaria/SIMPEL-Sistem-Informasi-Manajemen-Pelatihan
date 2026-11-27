<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Hitung Kelengkapan Profil
$fields = [
    'nama_depan', 'nama_belakang', 'tempat_lahir', 'tanggal_lahir', 
    'agama', 'status_perkawinan', 'jenis_kelamin', 'provinsi', 
    'kab_kota', 'alamat_lengkap', 'pas_foto_dok', 'scan_ktp_dok', 'scan_ijazah_dok'
];
$filled = 0;
foreach ($fields as $f) {
    if (!empty($user[$f])) $filled++;
}
$percent = round(($filled / count($fields)) * 100);

// Success/Error Messages
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <style>
        .doc-preview {
            height: 150px;
            background: #f8fafc;
            border: 2px dashed #e2e8f0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .doc-preview img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        .doc-preview .no-file {
            color: #94a3b8;
            font-size: 0.8rem;
            text-align: center;
        }
    </style>
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area" style="height: 100vh; overflow-y: auto;">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Pengaturan Profil</h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="small fw-bold text-muted text-uppercase">Kelengkapan:</span>
                    <div class="progress" style="width: 150px; height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $percent; ?>%;" aria-valuenow="<?php echo $percent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <span class="fw-bold text-success"><?php echo $percent; ?>%</span>
                </div>
            </div>
            
            <?php if ($percent < 100): ?>
                <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                        <i class="bi bi-info-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Profil Belum Lengkap!</div>
                        <div class="small">Lengkapi biodata dan dokumen Anda untuk memudahkan proses pendaftaran pelatihan otomatis.</div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="update_profil.php" method="POST" enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 text-center p-4 sticky-top" style="top: 24px; z-index: 10;">
                        <div class="mb-3 text-start">
                            <span class="badge bg-success bg-opacity-10 text-success mb-2 rounded-pill px-3">Status Akun: Aktif</span>
                        </div>
                        <div class="mb-3">
                            <div class="position-relative d-inline-block">
                                <?php if (!empty($user['foto']) && file_exists('../img/' . $user['foto'])): ?>
                                    <img src="../img/<?php echo $user['foto']; ?>" alt="Profile" class="rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #fff;">
                                <?php else: ?>
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 120px; height: 120px; border: 4px solid #fff;">
                                        <i class="bi bi-person-fill text-white" style="font-size: 4rem;"></i>
                                    </div>
                                <?php endif; ?>
                                <label for="foto_upload" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 shadow-sm" style="cursor: pointer; transform: translate(10%, 10%);">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                                <input type="file" name="foto" id="foto_upload" class="d-none" onchange="this.form.submit()">
                            </div>
                        </div>
                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($user['nama_lengkap']); ?></h5>
                        <p class="text-muted small mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                        <hr class="opacity-25">
                        <div class="text-start">
                            <div class="small fw-bold text-muted mb-1 text-uppercase">NIK / KTP</div>
                            <div class="mb-2 fw-bold text-dark"><?php echo $user['nik'] ?: '-'; ?></div>
                            <div class="small fw-bold text-muted mb-1 text-uppercase">Nomor AK 1</div>
                            <div class="mb-3 fw-bold text-dark"><?php echo $user['no_ak1'] ?: '-'; ?></div>
                            <div class="small fw-bold text-muted mb-1 text-uppercase">Member Sejak</div>
                            <div class="fw-semibold text-success small"><?php echo date('d M Y', strtotime($user['created_at'])); ?></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <!-- Data Pribadi Utama -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h5 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-person-badge text-primary me-2"></i> Data Identitas Utama</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">NOMOR NIK / KTP</label>
                                <input type="text" class="form-control rounded-3 bg-light" value="<?php echo htmlspecialchars($user['nik']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">NOMOR AK 1</label>
                                <input type="text" class="form-control rounded-3 bg-light" value="<?php echo htmlspecialchars($user['no_ak1']); ?>" readonly>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted">NAMA LENGKAP (SESUAI KTP)</label>
                                <input type="text" name="nama_lengkap" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">NAMA DEPAN</label>
                                <input type="text" name="nama_depan" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['nama_depan']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">NAMA BELAKANG</label>
                                <input type="text" name="nama_belakang" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['nama_belakang']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">ALAMAT EMAIL</label>
                                <input type="email" name="email" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">NO HP / WHATSAPP</label>
                                <input type="text" name="no_hp" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['no_hp']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Data Detail -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h5 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-card-list text-primary me-2"></i> Detail Peserta</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">TEMPAT LAHIR</label>
                                <input type="text" name="tempat_lahir" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['tempat_lahir']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">TANGGAL LAHIR</label>
                                <input type="date" name="tanggal_lahir" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['tanggal_lahir']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">AGAMA</label>
                                <select name="agama" class="form-select rounded-3">
                                    <option value="">Pilih Agama</option>
                                    <?php $agama_list = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']; 
                                    foreach($agama_list as $a): ?>
                                        <option value="<?php echo $a; ?>" <?php echo (trim($user['agama']) == $a) ? 'selected' : ''; ?>><?php echo $a; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">JENIS KELAMIN</label>
                                <select name="jenis_kelamin" class="form-select rounded-3">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki" <?php echo ($user['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="Perempuan" <?php echo ($user['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted">STATUS PERKAWINAN</label>
                                <select name="status_perkawinan" class="form-select rounded-3">
                                    <option value="">Pilih Status</option>
                                    <option value="Belum Kawin" <?php echo ($user['status_perkawinan'] == 'Belum Kawin') ? 'selected' : ''; ?>>Belum Kawin</option>
                                    <option value="Kawin" <?php echo ($user['status_perkawinan'] == 'Kawin') ? 'selected' : ''; ?>>Kawin</option>
                                    <option value="Cerai Hidup" <?php echo ($user['status_perkawinan'] == 'Cerai Hidup') ? 'selected' : ''; ?>>Cerai Hidup</option>
                                    <option value="Cerai Mati" <?php echo ($user['status_perkawinan'] == 'Cerai Mati') ? 'selected' : ''; ?>>Cerai Mati</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h5 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-geo-alt text-primary me-2"></i> Domisili</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">PROVINSI</label>
                                <input type="text" name="provinsi" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['provinsi']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">KABUPATEN / KOTA</label>
                                <input type="text" name="kab_kota" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['kab_kota']); ?>">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold small text-muted">ALAMAT LENGKAP</label>
                                <textarea name="alamat_lengkap" class="form-control rounded-3" rows="3"><?php echo htmlspecialchars($user['alamat_lengkap']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Brangkas Dokumen -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                        <h5 class="fw-bold mb-2 d-flex align-items-center"><i class="bi bi-folder-check text-primary me-2"></i> Brangkas Dokumen</h5>
                        <p class="text-muted small mb-4">Unggah dokumen wajib sekali saja. Saat mendaftar pelatihan, sistem akan otomatis menggunakan file ini.</p>
                        
                        <div class="row g-4">
                            <!-- Pas Foto -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">PAS FOTO</label>
                                <div class="doc-preview mb-2">
                                    <?php if ($user['pas_foto_dok']): ?>
                                        <img src="../uploads/berkas/<?php echo $user['pas_foto_dok']; ?>" alt="Pas Foto">
                                    <?php else: ?>
                                        <div class="no-file"><i class="bi bi-person-bounding-box d-block fs-3 mb-1"></i> Belum ada file</div>
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="pas_foto_dok" class="form-control form-control-sm border-0 bg-light">
                                <?php if ($user['pas_foto_dok']): ?>
                                    <div class="mt-2">
                                        <span class="badge bg-success bg-opacity-10 text-success border-0 small text-truncate d-block" title="<?php echo htmlspecialchars($user['pas_foto_dok']); ?>" style="max-width: 100%;">
                                            <i class="bi bi-check-circle-fill me-1"></i> Tersimpan: <?php echo htmlspecialchars($user['pas_foto_dok']); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Scan KTP -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">SCAN KTP</label>
                                <div class="doc-preview mb-2">
                                    <?php if ($user['scan_ktp_dok']): ?>
                                        <?php if (pathinfo($user['scan_ktp_dok'], PATHINFO_EXTENSION) == 'pdf'): ?>
                                            <div class="text-center"><i class="bi bi-file-earmark-pdf-fill text-danger fs-1"></i><br>PDF KTP</div>
                                        <?php else: ?>
                                            <img src="../uploads/berkas/<?php echo $user['scan_ktp_dok']; ?>" alt="KTP">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="no-file"><i class="bi bi-card-heading d-block fs-3 mb-1"></i> Belum ada file</div>
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="scan_ktp_dok" class="form-control form-control-sm border-0 bg-light">
                                <?php if ($user['scan_ktp_dok']): ?>
                                    <div class="mt-2">
                                        <span class="badge bg-success bg-opacity-10 text-success border-0 small text-truncate d-block" title="<?php echo htmlspecialchars($user['scan_ktp_dok']); ?>" style="max-width: 100%;">
                                            <i class="bi bi-check-circle-fill me-1"></i> Tersimpan: <?php echo htmlspecialchars($user['scan_ktp_dok']); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Scan Ijazah -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted">SCAN IJAZAH</label>
                                <div class="doc-preview mb-2">
                                    <?php if ($user['scan_ijazah_dok']): ?>
                                        <?php if (pathinfo($user['scan_ijazah_dok'], PATHINFO_EXTENSION) == 'pdf'): ?>
                                            <div class="text-center"><i class="bi bi-file-earmark-pdf-fill text-danger fs-1"></i><br>PDF Ijazah</div>
                                        <?php else: ?>
                                            <img src="../uploads/berkas/<?php echo $user['scan_ijazah_dok']; ?>" alt="Ijazah">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="no-file"><i class="bi bi-mortarboard-fill d-block fs-3 mb-1"></i> Belum ada file</div>
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="scan_ijazah_dok" class="form-control form-control-sm border-0 bg-light">
                                <?php if ($user['scan_ijazah_dok']): ?>
                                    <div class="mt-2">
                                        <span class="badge bg-success bg-opacity-10 text-success border-0 small text-truncate d-block" title="<?php echo htmlspecialchars($user['scan_ijazah_dok']); ?>" style="max-width: 100%;">
                                            <i class="bi bi-check-circle-fill me-1"></i> Tersimpan: <?php echo htmlspecialchars($user['scan_ijazah_dok']); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Keamanan -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 border-start border-4 border-danger">
                        <h5 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-shield-lock text-danger me-2"></i> Keamanan Akun</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">PASSWORD BARU</label>
                                <input type="password" name="new_password" class="form-control rounded-3" placeholder="********">
                                <small class="text-muted">Biarkan kosong jika tidak ingin ganti</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">KONFIRMASI PASSWORD BARU</label>
                                <input type="password" name="confirm_password" class="form-control rounded-3" placeholder="********">
                            </div>
                        </div>
                    </div>

                    <div class="text-end mb-5">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                            <i class="bi bi-check2-circle me-2"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
