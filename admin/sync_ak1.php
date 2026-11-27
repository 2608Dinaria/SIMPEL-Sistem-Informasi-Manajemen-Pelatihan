<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

// Get Sync Stats
$total_ref = $conn->query("SELECT COUNT(*) as total FROM ak1_reference")->fetch_assoc()['total'];
$active_ak1 = $conn->query("SELECT COUNT(*) as total FROM ak1_reference WHERE status_ak1 = 'aktif'")->fetch_assoc()['total'];

// Success/Error Messages
$success = isset($_SESSION['sync_success']) ? $_SESSION['sync_success'] : '';
$error = isset($_SESSION['sync_error']) ? $_SESSION['sync_error'] : '';
unset($_SESSION['sync_success'], $_SESSION['sync_error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sinkronisasi Data AK1 - SIMPEL Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area" style="height: 100vh; overflow-y: auto;">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Pusat Sinkronisasi AK1</h2>
                    <p class="text-muted">Hubungkan SIMPEL dengan data resmi Dinas Ketenagakerjaan</p>
                </div>
                <div>
                    <a href="generate_csv_template.php" class="btn btn-outline-primary rounded-pill px-4 shadow-sm fw-bold">
                        <i class="bi bi-file-earmark-arrow-down me-2"></i> Unduh Template CSV
                    </a>
                </div>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                        <div>
                            <div class="fw-bold">Sinkronisasi Berhasil!</div>
                            <div><?php echo $success; ?></div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <div>
                            <div class="fw-bold">Gagal Sinkronisasi</div>
                            <div><?php echo $error; ?></div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 border-start border-5 border-success">
                        <h5 class="fw-bold mb-4">Ringkasan Data Referensi</h5>
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                                <i class="bi bi-database-fill fs-3"></i>
                            </div>
                            <div>
                                <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Referensi NIK</div>
                                <h2 class="fw-bold mb-0"><?php echo number_format($total_ref, 0, ',', '.'); ?></h2>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                                <i class="bi bi-check-all fs-3"></i>
                            </div>
                            <div>
                                <div class="small text-muted text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Status AK1 Aktif</div>
                                <h2 class="fw-bold mb-0"><?php echo number_format($active_ak1, 0, ',', '.'); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="fw-bold mb-0">Unggah Data Terbaru</h5>
                        </div>
                        <div class="card-body p-4 pt-0 text-center">
                            <form action="process_sync_ak1.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <i class="bi bi-cloud-arrow-up text-success opacity-50" style="font-size: 3rem;"></i>
                                </div>
                                <div class="mx-auto" style="max-width: 400px;">
                                    <input class="form-control rounded-3 mb-3" type="file" id="csv_file" name="csv_file" accept=".csv" required>
                                    <button type="submit" class="btn btn-success fw-bold w-100 rounded-pill shadow-sm py-2">
                                        <i class="bi bi-sync me-2"></i> Sinkronisasi Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List Data Referensi -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">Master Data Referensi (Pool NIK Resmi)</h5>
                        <p class="text-muted small mb-0">Seluruh NIK dari Disnaker yang diizinkan mendaftar di sistem ini.</p>
                    </div>
                    <a href="users_ak1.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold text-decoration-none border-2">
                        Lihat Peserta Terdaftar <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">NIK</th>
                                <th>Nomor AK1</th>
                                <th>Status</th>
                                <th>Berlaku Sampai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $refs = $conn->query("SELECT * FROM ak1_reference ORDER BY id DESC LIMIT 10");
                            if ($refs->num_rows > 0):
                                while($row = $refs->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark"><?php echo $row['nik']; ?></td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary border-0"><?php echo $row['no_ak1']; ?></span></td>
                                    <td>
                                        <span class="badge <?php echo $row['status_ak1'] == 'aktif' ? 'bg-success' : 'bg-danger'; ?> bg-opacity-10 <?php echo $row['status_ak1'] == 'aktif' ? 'text-success' : 'text-danger'; ?> border-0">
                                            <i class="bi <?php echo $row['status_ak1'] == 'aktif' ? 'bi-patch-check-fill' : 'bi-x-circle-fill'; ?> me-1"></i>
                                            <?php echo strtoupper($row['status_ak1']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($row['ak1_berlaku_sampai'])); ?></td>
                                </tr>
                                <?php endwhile; 
                            else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-database-exclamation display-4 d-block mb-3 opacity-25"></i>
                                        Belum ada data referensi. Silakan unggah file CSV.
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
