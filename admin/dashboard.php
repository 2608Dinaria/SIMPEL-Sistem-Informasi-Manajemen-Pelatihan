<?php
require_once '../config/config.php';

// Cek sesi admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

// Statistik Utama
$stats_user = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'")->fetch_assoc()['total'];
$stats_pelatihan = $conn->query("SELECT COUNT(*) as total FROM pelatihan")->fetch_assoc()['total'];
$stats_pendaftaran = $conn->query("SELECT COUNT(*) as total FROM pendaftaran")->fetch_assoc()['total'];
$stats_lulus = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE status_pendaftaran = 'lulus'")->fetch_assoc()['total'];



// Pendaftar Terbaru
$recent_query = "SELECT pd.id, u.nama_lengkap, p.nama_pelatihan, pd.status_pendaftaran, pd.tgl_daftar 
                 FROM pendaftaran pd 
                 JOIN users u ON pd.user_id = u.id 
                 JOIN pelatihan p ON pd.pelatihan_id = p.id 
                 ORDER BY pd.tgl_daftar DESC LIMIT 5";
$recent_res = $conn->query($recent_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Dashboard Administrator</h2>
                    <p class="text-muted">Selamat datang kembali di panel kendali SIMPEL.</p>
                </div>
                <div class="text-end">
                    <div class="fw-bold text-primary"><?php echo date('d F Y'); ?></div>
                    <small id="digital-clock" class="text-muted"></small>
                </div>
            </div>
            
            <div class="row g-4 mb-5">
                <!-- Card 1 -->
                <div class="col-md-3">
                    <div class="card stat-card text-white gradient-dark h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75 small fw-bold mb-2">Total Peserta</h6>
                            <h2 class="display-6 fw-bold mb-0"><?php echo $stats_user; ?></h2>
                            <i class="bi bi-people stat-card-icon"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-3">
                    <div class="card stat-card text-white gradient-success h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75 small fw-bold mb-2">Pelatihan Aktif</h6>
                            <h2 class="display-6 fw-bold mb-0"><?php echo $stats_pelatihan; ?></h2>
                            <i class="bi bi-briefcase stat-card-icon"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-3">
                    <div class="card stat-card text-white gradient-warning h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75 small fw-bold mb-2">Pendaftar Masuk</h6>
                            <h2 class="display-6 fw-bold mb-0"><?php echo $stats_pendaftaran; ?></h2>
                            <i class="bi bi-file-earmark-person stat-card-icon"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-3">
                    <div class="card stat-card text-white gradient-info h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase opacity-75 small fw-bold mb-2">Lulusan</h6>
                            <h2 class="display-6 fw-bold mb-0"><?php echo $stats_lulus; ?></h2>
                            <i class="bi bi-award stat-card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">

                <!-- Restore Quick Links -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0">Pintasan Cepat</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-grid gap-3">
                                <a href="pelatihan.php" class="btn btn-light text-start border d-flex align-items-center p-2 rounded-3 transition-all hover-shadow">
                                    <div class="bg-primary-subtle text-primary p-2 rounded-circle me-3">
                                        <i class="bi bi-plus-lg"></i>
                                    </div>
                                    <div class="small">
                                        <div class="fw-bold">Buat Pelatihan</div>
                                        <span class="text-muted">Kelola program baru</span>
                                    </div>
                                </a>
                                <a href="peserta.php" class="btn btn-light text-start border d-flex align-items-center p-2 rounded-3 transition-all hover-shadow">
                                    <div class="bg-success-subtle text-success p-2 rounded-circle me-3">
                                        <i class="bi bi-person-check"></i>
                                    </div>
                                    <div class="small">
                                        <div class="fw-bold">Verifikasi Peserta</div>
                                        <span class="text-muted">Evaluasi pendaftar masuk</span>
                                    </div>
                                </a>
                                <a href="users_ak1.php" class="btn btn-light text-start border d-flex align-items-center p-2 rounded-3 transition-all hover-shadow">
                                    <div class="bg-info-subtle text-info p-2 rounded-circle me-3">
                                        <i class="bi bi-search"></i>
                                    </div>
                                    <div class="small">
                                        <div class="fw-bold">Cek AK 1</div>
                                        <span class="text-muted">Validasi referensi resmi</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Recent Participants Table -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <div class="d-flex justify-content-between align-items-center font-bold">
                                <h5 class="fw-bold mb-0">Pendaftar Terbaru</h5>
                                <a href="peserta.php" class="btn btn-sm btn-link text-decoration-none">Lihat Semua</a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">No</th>
                                            <th>Nama Peserta</th>
                                            <th>Pelatihan</th>
                                            <th>Tanggal Daftar</th>
                                            <th>Status</th>
                                            <th class="pe-4 text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; while($row = $recent_res->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4 text-muted"><?php echo $no++; ?></td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_pelatihan']); ?></td>
                                            <td class="text-muted"><?php echo date('d/m/Y', strtotime($row['tgl_daftar'])); ?></td>
                                            <td>
                                                <?php
                                                $badge = 'secondary';
                                                if($row['status_pendaftaran'] == 'diterima') $badge = 'success';
                                                elseif($row['status_pendaftaran'] == 'ditolak') $badge = 'danger';
                                                elseif($row['status_pendaftaran'] == 'menunggu') $badge = 'warning';
                                                ?>
                                                <span class="badge bg-<?php echo $badge; ?> px-3 rounded-pill"><?php echo strtoupper($row['status_pendaftaran']); ?></span>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <a href="peserta.php" class="btn btn-sm btn-outline-primary rounded-circle"><i class="bi bi-eye"></i></a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php if($recent_res->num_rows == 0): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">Belum ada aktivitas pendaftaran.</td>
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
