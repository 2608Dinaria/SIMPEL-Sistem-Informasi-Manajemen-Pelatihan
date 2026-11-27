<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Filter Pencarian
$q = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
$where_search = "";
if (!empty($q)) {
    $q_safe = $conn->real_escape_string($q);
    $where_search = " AND pl.nama_pelatihan LIKE '%$q_safe%'";
}

$query = "SELECT p.*, pl.nama_pelatihan, pl.tgl_mulai, pl.tgl_selesai, pl.lokasi 
          FROM pendaftaran p
          JOIN pelatihan pl ON p.pelatihan_id = pl.id
          WHERE p.user_id = $user_id $where_search
          ORDER BY p.tgl_daftar DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pelatihan - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-end mb-4 animate-up">
                <div>
                    <h2 class="fw-black text-dark mb-0">Riwayat Pelatihan</h2>
                    <p class="text-muted small">Pantau status pendaftaran dan perjalanan pelatihan Anda.</p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <form method="GET" class="d-flex">
                        <div class="input-group" style="min-width: 300px;">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 modern-input shadow-none" placeholder="Cari pelatihan..." value="<?php echo $q; ?>">
                            <?php if(!empty($q)): ?>
                                <a href="riwayat_pelatihan.php" class="btn btn-outline-secondary border-start-0" title="Bersihkan"><i class="bi bi-x"></i></a>
                            <?php endif; ?>
                        </div>
                    </form>
                    <div class="bg-white p-2 px-3 rounded-pill shadow-sm border d-none d-md-block">
                        <span class="fw-bold text-success small"><i class="bi bi-calendar-check me-1"></i> <?php echo $result->num_rows; ?> Program</span>
                    </div>
                </div>
            </div>
            
            <div class="row g-1">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php
                        $status_class = 'status-' . $row['status_pendaftaran'];
                        $badge_color = 'secondary';
                        $icon = 'info-circle';
                        if ($row['status_pendaftaran'] == 'menunggu') { $badge_color = 'warning'; $icon = 'hourglass-split'; }
                        elseif ($row['status_pendaftaran'] == 'diterima') { $badge_color = 'info'; $icon = 'check-circle'; }
                        elseif ($row['status_pendaftaran'] == 'lulus') { $badge_color = 'success'; $icon = 'patch-check'; }
                        elseif ($row['status_pendaftaran'] == 'ditolak') { $badge_color = 'danger'; $icon = 'x-circle'; }
                        ?>
                        <div class="col-12">
                            <div class="history-card <?php echo $status_class; ?> shadow-sm">
                                <div class="history-card-header">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="history-info-icon bg-<?php echo $badge_color; ?> bg-opacity-10 text-<?php echo $badge_color; ?>">
                                            <i class="bi bi-journal-check"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['nama_pelatihan']); ?></h5>
                                            <small class="text-muted">Terdaftar pada <?php echo date('d F Y', strtotime($row['tgl_daftar'])); ?></small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="status-pill status-<?php echo $row['status_pendaftaran']; ?> mb-2">
                                            <?php echo strtoupper($row['status_pendaftaran']); ?>
                                        </span>
                                        <br>
                                        <a href="../public/detail_pelatihan.php?id=<?php echo $row['pelatihan_id']; ?>" class="btn btn-sm btn-link text-decoration-none fw-bold p-0 text-primary">Detail Program <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="history-card-body flex-wrap">
                                    <div class="history-info-item">
                                        <div class="history-info-icon"><i class="bi bi-calendar3"></i></div>
                                        <div>
                                            <div class="small text-muted">Jadwal Pelaksanaan</div>
                                            <div class="fw-bold small"><?php echo formatIndoDateRange($row['tgl_mulai'], $row['tgl_selesai']); ?></div>
                                        </div>
                                    </div>
                                    <div class="history-info-item">
                                        <div class="history-info-icon"><i class="bi bi-geo-alt"></i></div>
                                        <div>
                                            <div class="small text-muted">Lokasi Pelatihan</div>
                                            <div class="fw-bold small"><?php echo htmlspecialchars($row['lokasi']); ?></div>
                                        </div>
                                    </div>
                                    <?php if ($row['status_pendaftaran'] == 'lulus'): ?>
                                    <div class="history-info-item ms-md-auto">
                                        <a href="sertifikat_saya.php" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                                            <i class="bi bi-award me-1"></i> Lihat Sertifikat
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm border">
                        <div class="mb-3 text-muted opacity-25"><i class="bi bi-journal-x" style="font-size: 4rem;"></i></div>
                        <h5 class="text-muted">Tidak ada riwayat pendaftaran</h5>
                        <p class="text-muted small">Anda belum mendaftar pada pelatihan apapun sejauh ini.</p>
                        <a href="../public/index.php" class="btn btn-primary rounded-pill px-4 mt-2">Mulai Mendaftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
