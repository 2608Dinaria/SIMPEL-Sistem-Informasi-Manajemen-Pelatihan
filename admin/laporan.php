<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

// 1. Global Stats
$total_pelatihan = $conn->query("SELECT COUNT(*) as total FROM pelatihan")->fetch_assoc()['total'];
$total_pendaftar = $conn->query("SELECT COUNT(*) as total FROM pendaftaran")->fetch_assoc()['total'];
$total_lulus = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE status_pendaftaran = 'lulus'")->fetch_assoc()['total'];
$total_peserta_aktif = $conn->query("SELECT COUNT(*) as total FROM pendaftaran WHERE status_pendaftaran = 'diterima'")->fetch_assoc()['total'];

// 2. Data per Pelatihan for Table
$query_rekap = "SELECT 
                    pl.id, 
                    pl.nama_pelatihan, 
                    pl.tgl_mulai, 
                    pl.tgl_selesai,
                    (SELECT COUNT(*) FROM pendaftaran p WHERE p.pelatihan_id = pl.id) as jml_pendaftar,
                    (SELECT COUNT(*) FROM pendaftaran p WHERE p.pelatihan_id = pl.id AND p.status_pendaftaran = 'lulus') as jml_lulus,
                    (SELECT COUNT(*) FROM pendaftaran p WHERE p.pelatihan_id = pl.id AND p.status_pendaftaran = 'diterima') as jml_aktif
                FROM pelatihan pl
                ORDER BY pl.tgl_mulai DESC";
$rekap_res = $conn->query($query_rekap);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Eksekutif - SIMPEL Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <style>
        .report-card {
            transition: transform 0.2s;
            border: none;
        }
        .report-card:hover {
            transform: translateY(-5px);
        }
        .progress { height: 8px; border-radius: 10px; }

    </style>
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area" style="height: 100vh; overflow-y: auto;">
        <div class="p-4">
            <div class="mb-4">
                <h2 class="fw-bold mb-0 text-dark">Rekapitulasi Program Pelatihan</h2>
                <p class="text-muted">Pemantauan kinerja dan realisasi kuota peserta pelatihan</p>
            </div>



            <!-- Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card report-card bg-white shadow-sm rounded-4 p-4 border-start border-5 border-primary">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Total Pelatihan</div>
                        <h2 class="fw-bold mb-0 text-primary"><?php echo $total_pelatihan; ?></h2>
                        <div class="small mt-2 text-muted">Program Terdaftar</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card bg-white shadow-sm rounded-4 p-4 border-start border-5 border-info">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Total Pendaftar</div>
                        <h2 class="fw-bold mb-0 text-info"><?php echo number_format($total_pendaftar); ?></h2>
                        <div class="small mt-2 text-muted">Masyarakat Terlayani</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card bg-white shadow-sm rounded-4 p-4 border-start border-5 border-warning">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Peserta Aktif</div>
                        <h2 class="fw-bold mb-0 text-warning"><?php echo number_format($total_peserta_aktif); ?></h2>
                        <div class="small mt-2 text-muted">Sedang Menjalani</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card bg-white shadow-sm rounded-4 p-4 border-start border-5 border-success">
                        <div class="text-muted small fw-bold text-uppercase mb-1">Total Alumni Lulus</div>
                        <h2 class="fw-bold mb-0 text-success"><?php echo number_format($total_lulus); ?></h2>
                        <div class="small mt-2 text-muted">Kompeten / Bersertifikat</div>
                    </div>
                </div>
            </div>

            <!-- Detailed Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Rincian Realisasi Peserta Per Pelatihan</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Pelatihan</th>
                                <th>Periode</th>
                                <th class="text-center">Pendaftar</th>
                                <th class="text-center">Diterima</th>
                                <th class="text-center">Lulus (Alumni)</th>
                                <th class="text-center">Efektivitas</th>
                                <th class="pe-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = $rekap_res->fetch_assoc()): 
                                $pct = ($row['jml_pendaftar'] > 0) ? round(($row['jml_lulus'] / $row['jml_pendaftar']) * 100) : 0;
                                $color = 'secondary';
                                if($pct >= 80) $color = 'success';
                                elseif($pct >= 50) $color = 'info';
                                elseif($pct > 0) $color = 'warning';
                            ?>
                            <tr>
                                <td class="ps-4 text-muted"><?php echo $no++; ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_pelatihan']); ?></div>
                                </td>
                                <td>
                                    <div class="small"><?php echo date('d/m/y', strtotime($row['tgl_mulai'])); ?> - <?php echo date('d/m/y', strtotime($row['tgl_selesai'])); ?></div>
                                </td>
                                <td class="text-center fw-bold"><?php echo $row['jml_pendaftar']; ?></td>
                                <td class="text-center text-info fw-bold"><?php echo $row['jml_aktif']; ?></td>
                                <td class="text-center text-success fw-bold"><?php echo $row['jml_lulus']; ?></td>
                                <td class="pe-0">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="me-2 fw-bold text-<?php echo $color; ?>"><?php echo $pct; ?>%</div>
                                        <div class="progress flex-grow-1" style="min-width: 50px; max-width: 80px;">
                                            <div class="progress-bar bg-<?php echo $color; ?>" role="progressbar" style="width: <?php echo $pct; ?>%" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="pe-4 text-center">
                                    <a href="laporan_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="bi bi-file-earmark-text me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($rekap_res->num_rows == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada data pelatihan untuk dilaporkan.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>


        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
