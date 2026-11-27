<?php
require_once '../config/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM pelatihan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pelatihan = $stmt->get_result()->fetch_assoc();

if (!$pelatihan) {
    echo "Pelatihan tidak ditemukan.";
    exit;
}

// Proses Pendaftaran sudah dipindah ke user/form_daftar.php
$msg = '';
if (isset($_SESSION['registration_success'])) {
    $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>" . $_SESSION['registration_success'] . "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    unset($_SESSION['registration_success']);
}
if (isset($_SESSION['registration_error'])) {
    $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>" . $_SESSION['registration_error'] . "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
    unset($_SESSION['registration_error']);
}

// Cek status pendaftaran user jika login
$status_daftar = null;
if (isset($_SESSION['user_id'])) {
    $cek_status = $conn->prepare("SELECT status_pendaftaran FROM pendaftaran WHERE user_id = ? AND pelatihan_id = ?");
    $cek_status->bind_param("ii", $_SESSION['user_id'], $id);
    $cek_status->execute();
    $res_status = $cek_status->get_result();
    if ($row_status = $res_status->fetch_assoc()) {
        $status_daftar = $row_status['status_pendaftaran'];
    }
}

$page_title = "Detail Pelatihan - SIMPEL";
require_once '../includes/header.php'; 
?>

<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($pelatihan['nama_pelatihan']); ?></li>
        </ol>
    </nav>

    <?php echo $msg; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-body p-4">
                    <!-- Title and Badge Section inside Card -->
                    <div class="mb-4">
                        <?php 
                        $today = date('Y-m-d');
                        $is_open_header = ($today <= $pelatihan['tgl_akhir_pendaftaran']);
                        ?>
                        <div class="d-flex align-items-center mb-2">
                            <?php if (!empty($pelatihan['logo_perusahaan'])): ?>
                                <div class="flex-shrink-0 me-2">
                                    <img src="<?php echo base_url('uploads/logo_perusahaan/' . $pelatihan['logo_perusahaan']); ?>" 
                                         alt="Logo" 
                                         class="rounded-circle shadow-sm" 
                                         style="width: 45px; height: 45px; object-fit: contain; background-color: white; border: 1px solid #eee; padding: 2px;">
                                </div>
                            <?php endif; ?>
                            <small class="text-primary fw-bold ls-1">
                                <?php echo !empty($pelatihan['nama_perusahaan']) ? htmlspecialchars($pelatihan['nama_perusahaan']) : 'Dinas Ketenagakerjaan'; ?>
                            </small>
                        </div>
                        <h2 class="fw-bold text-dark display-6"><?php echo htmlspecialchars($pelatihan['nama_pelatihan']); ?></h2>
                        <hr class="mt-4 mb-0 text-muted opacity-25">
                    </div>

                    <!-- Large Image -->
                    <?php if (!empty($pelatihan['gambar']) && file_exists('../uploads/pelatihan/' . $pelatihan['gambar'])): ?>
                        <img src="<?php echo base_url('uploads/pelatihan/' . $pelatihan['gambar']); ?>" class="img-fluid w-100 rounded mb-4 shadow-sm" alt="Detail" style="object-fit: cover;">
                        <hr class="my-4 text-muted opacity-25">
                    <?php endif; ?>

                    <!-- Description -->
                    <?php if (!empty($pelatihan['deskripsi'])): ?>
                    <div class="mb-5">
                        <div class="text-muted" style="font-size: 1.1rem; line-height: 1.8; text-align: justify;"><?php echo $pelatihan['deskripsi']; ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Jadwal Pelaksanaan Section -->
                    <div class="mb-5">
                        <h5 class="fw-black text-uppercase text-dark mb-4" style="letter-spacing: 1.5px; font-size: 0.9rem; font-weight: 800;">
                            <i class="bi bi-clock-history me-2"></i>Jadwal Pelaksanaan Pelatihan
                        </h5>
                        <div class="row g-4">
                            <!-- Tanggal Mulai -->
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm rounded-4 h-100 p-1 bg-white" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="p-3 rounded-4 me-3" style="background-color: rgba(18, 29, 88, 0.1);">
                                            <i class="bi bi-calendar3 fs-3" style="color: #121D58;"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tanggal Mulai</small>
                                            <span class="fs-5 fw-bold text-dark"><?php echo date('d F Y', strtotime($pelatihan['tgl_mulai'])); ?></span>
                                        </div>
                                    </div>
                                    <div class="position-absolute start-0 top-0 bottom-0 opacity-75" style="width: 4px; border-radius: 4px 0 0 4px; background-color: #121D58;"></div>
                                </div>
                            </div>
                            <!-- Tanggal Selesai -->
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm rounded-4 h-100 p-1 bg-white" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 p-3 rounded-4 me-3">
                                            <i class="bi bi-calendar-check fs-3 text-success"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tanggal Selesai</small>
                                            <span class="fs-5 fw-bold text-dark"><?php echo date('d F Y', strtotime($pelatihan['tgl_selesai'])); ?></span>
                                        </div>
                                    </div>
                                    <div class="position-absolute start-0 top-0 bottom-0 bg-success opacity-75" style="width: 4px; border-radius: 4px 0 0 4px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        .card:hover {
                            transform: translateY(-5px);
                            box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
                        }
                    </style>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Informasi Pendaftaran</h5>
                    
                    <div class="mb-4">
                        <small class="text-secondary fw-bold text-uppercase ls-1">Tenggat Waktu</small>
                        <h5 class="mt-1 text-danger fw-bold">
                            <?php 
                            $start_date = isset($pelatihan['tgl_awal_pendaftaran']) ? date('d F Y', strtotime($pelatihan['tgl_awal_pendaftaran'])) : '?';
                            $end_date = isset($pelatihan['tgl_akhir_pendaftaran']) ? date('d F Y', strtotime($pelatihan['tgl_akhir_pendaftaran'])) : '?';
                            echo "$start_date - $end_date";
                            ?>
                        </h5>
                    </div>

                    <?php 
                    $today = date('Y-m-d');
                    $tgl_awal = $pelatihan['tgl_awal_pendaftaran'];
                    $tgl_akhir = $pelatihan['tgl_akhir_pendaftaran'];
                    
                    $is_open_registration = ($today >= $tgl_awal && $today <= $tgl_akhir);
                    ?>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Biaya:</span>
                            <span class="fw-bold <?php echo ($pelatihan['harga'] == 0) ? 'text-success' : 'text-primary'; ?>">
                                <?php echo ($pelatihan['harga'] == 0) ? 'GRATIS' : 'Rp ' . number_format($pelatihan['harga'], 0, ',', '.'); ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Status:</span>
                            <?php if($is_open_registration): ?>
                                <span class="badge bg-success">Buka</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Tutup</span>
                            <?php endif; ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Kuota:</span>
                            <strong><?php echo $pelatihan['kuota']; ?> Peserta</strong>
                        </li>
                        <li class="list-group-item px-0">
                            <strong>Penyelenggara:</strong><br>
                            <i class="bi bi-building me-1"></i> <?php echo htmlspecialchars($pelatihan['nama_perusahaan'] ?: 'Dinas Ketenagakerjaan'); ?>
                        </li>
                        <li class="list-group-item px-0">
                            <strong>Lokasi:</strong><br>
                            <i class="bi bi-geo-alt me-1"></i> <?php echo htmlspecialchars($pelatihan['lokasi']); ?>
                        </li>
                    </ul>

                    <?php if ($is_open_registration): ?>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): ?>
                            <?php if ($status_daftar): ?>
                                <button class="btn btn-secondary w-100 py-2 fw-bold" disabled>
                                    STATUS: <?php echo strtoupper($status_daftar); ?>
                                </button>
                                <a href="<?php echo base_url('user/dashboard.php'); ?>" class="btn btn-outline-primary w-100 mt-2">Lihat Dashboard</a>
                            <?php else: ?>
                                <div class="d-grid gap-2">
                                    <a href="<?php echo base_url('user/form_daftar.php?id=' . $id); ?>" class="btn btn-primary btn-lg fw-bold">DAFTAR SEKARANG</a>
                                </div>
                            <?php endif; ?>
                        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="<?php echo base_url('admin/pelatihan.php'); ?>" class="btn btn-warning w-100 fw-bold">Kelola Pelatihan</a>
                        <?php else: ?>
                            <div class="d-grid gap-2">
                                <a href="<?php echo base_url('auth/login_user.php'); ?>" class="btn btn-primary btn-lg fw-bold">Login untuk Daftar</a>
                            </div>
                            <small class="text-muted d-block text-center mt-2">Belum punya akun? <a href="../auth/register.php">Daftar disini</a></small>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-light border text-center mb-0">
                            <?php if ($today < $tgl_awal): ?>
                                <strong class="text-primary">Pendaftaran Belum Dibuka</strong><br>
                                <small>Nantikan pembukaannya pada <?php echo date('d M Y', strtotime($tgl_awal)); ?></small>
                            <?php else: ?>
                                <strong class="text-danger">Pendaftaran Ditutup</strong><br>
                                <small>Batas waktu telah berakhir.</small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>