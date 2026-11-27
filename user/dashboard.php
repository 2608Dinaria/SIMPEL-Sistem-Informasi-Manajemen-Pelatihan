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

// Stats
$stats_daftar = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE user_id = $user_id")->fetch_assoc()['total'];
$stats_aktif = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE user_id = $user_id AND status_pendaftaran = 'diterima'")->fetch_assoc()['total'];
$stats_sertifikat = $conn->query("SELECT COUNT(*) as total FROM sertifikat s JOIN pendaftaran p ON s.pendaftaran_id = p.id WHERE p.user_id = $user_id")->fetch_assoc()['total'];

// Recent Applications
$query = "SELECT p.*, pl.nama_pelatihan, pl.tgl_mulai, pl.status as status_pelatihan
          FROM pendaftaran p
          JOIN pelatihan pl ON p.pelatihan_id = pl.id
          WHERE p.user_id = $user_id
          ORDER BY p.tgl_daftar DESC LIMIT 5";
$recent = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 animate-up">
                <div>
                    <h2 class="fw-black text-dark mb-0">Selamat Datang, <?php echo explode(' ', $_SESSION['nama_lengkap'])[0]; ?>!</h2>
                    <p class="text-muted small">Apa yang ingin Anda capai hari ini?</p>
                </div>
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold text-success" style="font-size: 0.9rem;"><?php echo date('d F Y'); ?></div>
                    <small id="digital-clock" class="text-muted small"></small>
                </div>
            </div>

            <?php if ($percent < 100): ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 animate-up" style="animation-delay: 0.1s;">
                    <div class="card-body p-4 d-flex align-items-center bg-white border-start border-4 border-warning">
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1 text-dark">Lengkapi Profil Anda (<?php echo $percent; ?>%)</h5>
                            <p class="text-muted small mb-3">Dokumen yang lengkap mempercepat proses verifikasi pendaftaran.</p>
                            <div class="progress rounded-pill mb-0" style="height: 10px; max-width: 400px; background-color: #f1f5f9;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $percent; ?>%;" aria-valuenow="<?php echo $percent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="ms-3">
                            <a href="profil.php" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm btn-sm">Perbarui <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="row g-4 mb-4 animate-up" style="animation-delay: 0.2s;">
                <!-- Card 1 -->
                <div class="col-md-4">
                    <div class="card stat-card text-white gradient-emerald h-100 border-0 shadow-sm overflow-hidden">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75 small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Pendaftaran</h6>
                            <h2 class="fw-black mb-0"><?php echo $stats_daftar; ?></h2>
                            <i class="bi bi-journal-text stat-card-icon"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4">
                    <div class="card stat-card text-white gradient-cyan h-100 border-0 shadow-sm overflow-hidden">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75 small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Pelatihan Aktif</h6>
                            <h2 class="fw-black mb-0"><?php echo $stats_aktif; ?></h2>
                            <i class="bi bi-person-check stat-card-icon"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-4">
                    <div class="card stat-card text-white gradient-amber h-100 border-0 shadow-sm overflow-hidden">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75 small fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 1px;">Sertifikat</h6>
                            <h2 class="fw-black mb-0"><?php echo $stats_sertifikat; ?></h2>
                            <i class="bi bi-award stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 animate-up" style="animation-delay: 0.3s;">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-0 py-3 px-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0 text-dark" style="font-size: 1rem;">Pelatihan Terbaru Saya</h5>
                                <a href="riwayat_pelatihan.php" class="btn btn-sm btn-light rounded-pill px-3 text-primary fw-bold" style="font-size: 0.75rem;">Lihat Semua</a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4 border-0 text-muted small py-3" style="width: 60px;">NO</th>
                                            <th class="border-0 text-muted small py-3">PROGRAM PELATIHAN</th>
                                            <th class="border-0 text-muted small py-3" style="width: 140px;">TGL MULAI</th>
                                            <th class="border-0 text-muted small py-3" style="width: 140px;">STATUS</th>
                                            <th class="pe-4 border-0 text-muted small py-3 text-end" style="width: 100px;">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($recent->num_rows > 0): ?>
                                            <?php $no = 1; while($row = $recent->fetch_assoc()): ?>
                                            <tr>
                                                <td class="ps-4 fw-bold text-muted"><?php echo $no++; ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_pelatihan']); ?></div>
                                                </td>
                                                <td class="text-muted small">
                                                    <i class="bi bi-calendar-event me-1"></i> <?php echo date('d/m/Y', strtotime($row['tgl_mulai'])); ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $status_slug = $row['status_pendaftaran'];
                                                    $status_icon = 'bi-clock-history';
                                                    if($status_slug == 'lulus') $status_icon = 'bi-check-circle-fill';
                                                    elseif($status_slug == 'diterima') $status_icon = 'bi-person-check-fill';
                                                    elseif($status_slug == 'ditolak') $status_icon = 'bi-x-circle-fill';
                                                    ?>
                                                    <span class="status-pill status-<?php echo $status_slug; ?>" style="transform: scale(0.9); transform-origin: left;">
                                                        <i class="bi <?php echo $status_icon; ?>"></i> <?php echo strtoupper($status_slug); ?>
                                                    </span>
                                                </td>
                                                <td class="pe-4 text-end">
                                                    <a href="../public/detail_pelatihan.php?id=<?php echo $row['pelatihan_id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Detail</a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-5">
                                                    <div class="mb-3"><i class="bi bi-folder2-open display-4 text-muted opacity-25"></i></div>
                                                    <p class="text-muted mb-3">Anda belum mendaftar pada pelatihan apapun.</p>
                                                    <a href="../public/index.php" class="btn btn-primary rounded-pill px-4">Cari Pelatihan</a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Digital Clock
    function updateTime() {
        const now = new Date();
        document.getElementById('digital-clock').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
    }
    setInterval(updateTime, 1000);
    updateTime();
</script>
</body>
</html>
