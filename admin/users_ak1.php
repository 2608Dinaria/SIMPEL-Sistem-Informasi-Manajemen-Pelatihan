<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

// Filter Pencarian
$q = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
$where = "WHERE u.role = 'user'";
if (!empty($q)) {
    $q_safe = $conn->real_escape_string($q);
    $where .= " AND (u.nama_lengkap LIKE '%$q_safe%' OR u.nik LIKE '%$q_safe%')";
}

// Get Users joined with AK 1 Reference (Read-Only)
$query = "SELECT u.id, u.nama_lengkap, u.nik, u.no_ak1, u.email, 
                 r.status_ak1, r.ak1_berlaku_sampai 
          FROM users u
          LEFT JOIN ak1_reference r ON u.nik = r.nik
          $where 
          ORDER BY u.created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi AK 1 Peserta - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 p-4" style="height: 100vh; overflow-y: auto;">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-end mb-4 animate-up">
                <div>
                    <h2 class="fw-black text-dark mb-1">Referensi Data AK 1</h2>
                    <p class="text-muted mb-0 small"><i class="bi bi-info-circle me-1"></i> Data di bawah ini adalah referensi resmi dari unit layanan AK 1 (Read-Only).</p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <form method="GET" class="d-flex gap-2">
                        <div class="input-group" style="width: 320px;">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 modern-input shadow-none" placeholder="Cari Nama atau NIK..." value="<?php echo $q; ?>">
                            <?php if(!empty($q)): ?>
                                <a href="users_ak1.php" class="btn btn-outline-secondary border-start-0 border-end-0" title="Bersihkan"><i class="bi bi-x"></i></a>
                            <?php endif; ?>
                        </div>
                    </form>
                    <nav aria-label="breadcrumb" class="d-none d-lg-block">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted small">Dashboard</a></li>
                            <li class="breadcrumb-item active small">Data AK 1</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="table-modern-wrapper">
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="80" class="text-center">No</th>
                                <th>Nama Lengkap</th>
                                <th width="150" class="text-center">NIK</th>
                                <th width="200">Email</th>
                                <th class="text-center">Status AK 1</th>
                                <th class="text-center">Berlaku Sampai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                                    <?php if($row['no_ak1']): ?>
                                        <code class="text-primary small fw-bold" style="background: #eff6ff; padding: 2px 6px; border-radius: 4px; font-size: 0.65rem;">
                                            #<?php echo $row['no_ak1']; ?>
                                        </code>
                                    <?php else: ?>
                                        <span class="text-muted small" style="font-size: 0.65rem;">BELUM INPUT NO. AK 1</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center small text-muted font-monospace">NIK: <?php echo htmlspecialchars($row['nik']); ?></td>
                                <td class="small text-muted"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td class="text-center">
                                    <?php if($row['status_ak1']): 
                                        $is_aktif = (strtolower($row['status_ak1']) == 'aktif');
                                        $ak1_icon = $is_aktif ? 'bi-check-circle-fill' : 'bi-x-circle-fill';
                                        $ak1_class = $is_aktif ? 'lulus' : 'ditolak';
                                    ?>
                                        <span class="status-pill status-<?php echo $ak1_class; ?>">
                                            <i class="bi <?php echo $ak1_icon; ?>"></i> <?php echo strtoupper($row['status_ak1']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border px-3 py-1 rounded-pill small" style="font-size: 0.65rem;">DATA NIHIL</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($row['ak1_berlaku_sampai']): ?>
                                        <div class="small fw-bold <?php echo (strtotime($row['ak1_berlaku_sampai']) < time()) ? 'text-danger' : 'text-success'; ?>">
                                            <i class="bi bi-calendar-check me-1"></i> <?php echo date('d/m/Y', strtotime($row['ak1_berlaku_sampai'])); ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($result->num_rows == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada data peserta yang terdaftar.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-4 p-3 bg-white rounded border shadow-sm">
                <h6 class="fw-bold"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Kebijakan Integrasi Data</h6>
                <p class="small text-muted mb-0">
                    Sistem Pelatihan hanya memiliki hak akses <strong>Read-Only</strong> terhadap data Kartu Pencari Kerja (AK 1). 
                    Perubahan status atau masa berlaku AK 1 harus dilakukan melalui unit layanan AK 1 di Dinas Ketenagakerjaan.
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
