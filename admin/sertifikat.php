<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}


// Filter & Pencarian
$pelatihan_id = isset($_GET['pelatihan_id']) ? (int)$_GET['pelatihan_id'] : 0;
$q = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';

$where = "WHERE 1=1";
if ($pelatihan_id > 0) {
    $where .= " AND p.pelatihan_id = $pelatihan_id";
}
if (!empty($q)) {
    $q_safe = $conn->real_escape_string($q);
    $where .= " AND (s.no_sertifikat LIKE '%$q_safe%' OR u.nama_lengkap LIKE '%$q_safe%' OR pl.nama_pelatihan LIKE '%$q_safe%')";
}

// Ambil daftar pelatihan untuk dropdown filter
$list_pelatihan = $conn->query("SELECT id, nama_pelatihan FROM pelatihan ORDER BY created_at DESC");

$query = "SELECT s.*, p.user_id, u.nama_lengkap, pl.nama_pelatihan 
          FROM sertifikat s
          JOIN pendaftaran p ON s.pendaftaran_id = p.id
          JOIN users u ON p.user_id = u.id
          JOIN pelatihan pl ON p.pelatihan_id = pl.id
          $where
          ORDER BY s.tgl_terbit DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area">
        <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-4 animate-up">
        <div>
            <h2 class="fw-black text-dark mb-1">Daftar Sertifikat Terbit</h2>
            <p class="text-muted mb-0 small">Pantau seluruh sertifikat yang telah diterbitkan untuk para peserta.</p>
        </div>
    </div>

    <div class="filter-card mb-4 p-3 border-0">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 modern-input shadow-none" placeholder="Cari No. Sertifikat, Nama Peserta..." value="<?php echo $q; ?>">
                </div>
            </div>
            <div class="col-md-5">
                <select name="pelatihan_id" class="form-select modern-input shadow-none" style="text-overflow: ellipsis; white-space: nowrap; overflow: hidden; padding-right: 3rem;">
                    <option value="">-- Semua Pelatihan --</option>
                    <?php 
                    $list_pelatihan->data_seek(0);
                    while($lp = $list_pelatihan->fetch_assoc()): 
                    ?>
                        <option value="<?php echo $lp['id']; ?>" <?php echo ($pelatihan_id == $lp['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($lp['nama_pelatihan']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold rounded-pill">Filter</button>
                <a href="sertifikat.php" class="btn btn-light border px-3 rounded-pill" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>

    <div class="alert alert-soft-primary border-0 shadow-sm rounded-3 mb-4 animate-up" style="animation-delay: 0.1s;">
        <div class="d-flex">
            <div class="me-3">
                <i class="bi bi-info-circle-fill fs-4"></i>
            </div>
            <div>
                <div class="fw-bold">Informasi Penerbitan</div>
                <div class="small">Sertifikat otomatis dibuat saat status pendaftaran peserta diubah menjadi <span class="badge bg-success">LULUS</span> di menu Manajemen Peserta.</div>
            </div>
        </div>
    </div>

    <div class="table-modern-wrapper animate-up" style="animation-delay: 0.2s;">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Nomor Sertifikat</th>
                        <th>Nama Peserta</th>
                        <th>Program Pelatihan</th>
                        <th class="text-center">Tgl Terbit</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                            <td>
                                <code class="px-2 py-1 bg-light rounded text-primary fw-bold" style="font-size: 0.85rem;"><?php echo htmlspecialchars($row['no_sertifikat']); ?></code>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                            </td>
                            <td class="small text-muted"><?php echo htmlspecialchars($row['nama_pelatihan']); ?></td>
                            <td class="text-center">
                                <div class="fw-bold small"><?php echo date('d/m/Y', strtotime($row['tgl_terbit'])); ?></div>
                            </td>
                            <td class="text-center">
                                <a href="../user/cetak_sertifikat.php?id=<?php echo $row['id']; ?>&adm=1" target="_blank" class="btn btn-soft-primary btn-sm px-3 rounded-pill">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-search display-6 d-block mb-3 opacity-25"></i>
                                Tidak ada data sertifikat yang ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
