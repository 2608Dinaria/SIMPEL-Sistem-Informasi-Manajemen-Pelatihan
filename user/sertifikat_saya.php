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
    $where_search = " AND (pl.nama_pelatihan LIKE '%$q_safe%' OR s.no_sertifikat LIKE '%$q_safe%')";
}

$query = "SELECT s.*, pl.nama_pelatihan 
          FROM sertifikat s
          JOIN pendaftaran p ON s.pendaftaran_id = p.id
          JOIN pelatihan pl ON p.pelatihan_id = pl.id
          WHERE p.user_id = $user_id $where_search
          ORDER BY s.tgl_terbit DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Saya - SIMPEL</title>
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
                    <h2 class="fw-black text-dark mb-0">Sertifikat Saya</h2>
                    <p class="text-muted small">Kumpulan pencapaian dan kompetensi yang telah Anda raih.</p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <form method="GET" class="d-flex">
                        <div class="input-group" style="min-width: 320px;">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" class="form-control border-start-0 modern-input shadow-none" placeholder="Nama Pelatihan/No. Sertifikat" value="<?php echo $q; ?>">
                            <?php if(!empty($q)): ?>
                                <a href="sertifikat_saya.php" class="btn btn-outline-secondary border-start-0" title="Bersihkan"><i class="bi bi-x"></i></a>
                            <?php endif; ?>
                        </div>
                    </form>
                    <div class="bg-white p-2 px-3 rounded-pill shadow-sm border d-none d-md-block">
                        <span class="fw-bold text-success small"><i class="bi bi-award me-1"></i> <?php echo $result->num_rows; ?> Sertifikat</span>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 certificate-card shadow-sm">
                                <div class="cert-ribbon">
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <div class="card-body text-center p-4 d-flex flex-column h-100">
                                    <div class="cert-icon-wrapper">
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>
                                    <h5 class="cert-title flex-grow-1 d-flex align-items-center justify-content-center"><?php echo htmlspecialchars($row['nama_pelatihan']); ?></h5>
                                    <div class="mb-3">
                                        <span class="cert-number"><?php echo $row['no_sertifikat']; ?></span>
                                    </div>
                                    <p class="small text-muted mb-4">
                                        Diterbitkan pada: <br>
                                        <span class="fw-bold text-dark"><?php echo date('d F Y', strtotime($row['tgl_terbit'])); ?></span>
                                    </p>
                                    <a href="cetak_sertifikat.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-emerald w-100 rounded-pill py-2 fw-bold shadow-sm mt-auto" style="background: #10b981; color: white; border: none;">
                                        <i class="bi bi-download me-2"></i> Download / Cetak
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-award text-muted opacity-25" style="font-size: 5rem;"></i>
                        </div>
                        <h4 class="text-muted">Belum ada sertifikat</h4>
                        <p class="text-muted">Sertifikat akan muncul di sini setelah Anda dinyatakan lulus pelatihan.</p>
                        <a href="../public/index.php" class="btn btn-primary rounded-pill px-4 mt-2">Cari Pelatihan</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
