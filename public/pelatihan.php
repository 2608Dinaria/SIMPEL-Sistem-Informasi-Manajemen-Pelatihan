<?php
require_once '../config/config.php';
// Build Query
$sql = "SELECT * FROM pelatihan WHERE 1=1";
$params = [];
$types = "";

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $sql .= " AND (nama_pelatihan LIKE ? OR deskripsi LIKE ?)";
    $search = "%" . $_GET['q'] . "%";
    $params[] = $search;
    $params[] = $search;
    $types .= "ss";
}

if (isset($_GET['metode']) && !empty($_GET['metode'])) {
    $sql .= " AND metode = ?";
    $params[] = $_GET['metode'];
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<?php
$page_title = "Daftar Pelatihan - SIMPEL";
require_once '../includes/header.php'; 
?>

<!-- Hero Section -->
<div class="text-white py-5 mb-5" style="background-color: #121D58;">
    <div class="container text-center py-5">
        <h1 class="display-3 fw-bold mb-3">Temukan Pelatihan</h1>
        <p class="lead mb-4 fw-light">Cari program pelatihan yang sesuai dengan minat Anda.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container mb-5" id="search-area">
    <!-- Search & Filter -->
    <div class="card mb-5 border-0 shadow-lg p-3" style="margin-top: -80px; z-index: 10; border-radius: 12px;">
        <div class="card-body">
            <form action="" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-uppercase fw-bold text-secondary ls-1">Kata Kunci</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" name="q" placeholder="Contoh: Menjahit, Las, Komputer..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-uppercase fw-bold text-secondary ls-1">Metode</label>
                    <select class="form-select" name="metode">
                        <option value="">-- Semua Metode --</option>
                        <option value="offline" <?php echo (isset($_GET['metode']) && $_GET['metode'] == 'offline') ? 'selected' : ''; ?>>Offline</option>
                        <option value="online" <?php echo (isset($_GET['metode']) && $_GET['metode'] == 'online') ? 'selected' : ''; ?>>Online</option>
                        <option value="hybrid" <?php echo (isset($_GET['metode']) && $_GET['metode'] == 'hybrid') ? 'selected' : ''; ?>>Hybrid/Campuran</option>
                    </select>
                </div>
                <div class="col-md-2 offset-md-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Cari</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <h3 class="fw-bold text-primary"><i class="bi bi-grid-fill me-2"></i>Semua Pelatihan</h3>
        <span class="text-muted">Menampilkan <?php echo $result->num_rows; ?> pelatihan</span>
    </div>

    <!-- Training List -->
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col">
                    <div class="card h-100 border shadow-sm hover-shadow" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header bg-white border-bottom pt-3 pb-3 text-center">
                            <h6 class="text-secondary fw-bold text-uppercase mb-0" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                <?php echo !empty($row['nama_perusahaan']) ? htmlspecialchars($row['nama_perusahaan']) : 'Dinas Ketenagakerjaan'; ?>
                            </h6>
                        </div>
                        <div class="card-body pt-3 d-flex flex-column">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0 me-3">
                                    <?php if (!empty($row['logo_perusahaan'])): ?>
                                        <img src="<?php echo base_url('uploads/logo_perusahaan/' . $row['logo_perusahaan']); ?>" 
                                             alt="Logo" 
                                             class="rounded-circle shadow-sm" 
                                             style="width: 50px; height: 50px; object-fit: contain; background-color: white; border: 2px solid #f0f0f0; padding: 2px;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" 
                                             style="width: 50px; height: 50px; font-size: 1.5rem;">
                                            <i class="bi bi-building"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h5 class="card-title fw-bold text-dark mb-1">
                                            <a href="detail_pelatihan.php?id=<?php echo $row['id']; ?>" class="text-decoration-none text-dark stretched-link" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                <?php echo htmlspecialchars($row['nama_pelatihan']); ?>
                                            </a>
                                        </h5>
                                        <?php 
                                        $today = date('Y-m-d');
                                        $is_open = ($today >= $row['tgl_awal_pendaftaran'] && $today <= $row['tgl_akhir_pendaftaran']);
                                        ?>
                                        <span class="badge <?php echo $is_open ? 'bg-success' : 'bg-secondary'; ?> rounded-pill ms-2" style="font-size: 0.7rem; white-space: nowrap;">
                                            <?php echo $is_open ? 'Buka' : 'Tutup'; ?>
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-0" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?php echo htmlspecialchars($row['nama_perusahaan'] ?: 'Dinas Ketenagakerjaan'); ?>
                                    </p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="mb-1 text-muted small">
                                    <i class="bi bi-geo-alt-fill me-2"></i> <?php echo htmlspecialchars($row['lokasi']); ?>
                                </div>
                                <div class="mb-1 text-muted small">
                                    <i class="bi bi-laptop me-2"></i> Metode Pelatihan : <?php echo ucfirst($row['metode']); ?>
                                </div>
                                <div class="mb-1 text-muted small">
                                    <i class="bi bi-clock-fill me-2"></i> Pelaksanaan : 
                                    <?php 
                                    $mulai = date('d F Y', strtotime($row['tgl_mulai']));
                                    $selesai = date('d F Y', strtotime($row['tgl_selesai']));
                                    if ($mulai == $selesai) {
                                        echo $mulai;
                                    } else {
                                        echo $mulai . ' - ' . $selesai;
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="mt-auto">
                                <div class="mb-3">
                                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">Pendaftaran</h6>
                                    <span class="text-secondary fw-bold" style="font-size: 0.95rem;">
                                        <?php 
                                        $start = isset($row['tgl_awal_pendaftaran']) ? date('d F Y', strtotime($row['tgl_awal_pendaftaran'])) : '?';
                                        $end = isset($row['tgl_akhir_pendaftaran']) ? date('d F Y', strtotime($row['tgl_akhir_pendaftaran'])) : '?';
                                        echo "$start - <span class='text-danger'>$end</span>";
                                        ?>
                                    </span>
                                </div>

                                <div class="d-flex align-items-center">
                                    <?php if ($row['harga'] == 0): ?>
                                        <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                                        <h5 class="fw-bold mb-0 text-success">Gratis</h5>
                                    <?php else: ?>
                                        <i class="bi bi-tag-fill text-primary me-2 fs-5"></i>
                                        <h5 class="fw-bold mb-0 text-dark">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></h5>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                            <small class="text-muted bg-light px-2 py-1 rounded">
                                <i class="bi bi-clock me-1"></i> 
                                <?php
                                $created = new DateTime($row['created_at']);
                                $now = new DateTime();
                                $interval = $now->diff($created);
                                if ($interval->days > 0) {
                                    echo $interval->days . " hari yang lalu";
                                } elseif ($interval->h > 0) {
                                    echo $interval->h . " jam yang lalu";
                                } else {
                                    echo "Baru saja";
                                }
                                ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 bg-light rounded-3">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486777.png" width="80" class="mb-3 opacity-50">
                <h4 class="text-muted">Belum ada pelatihan tersedia.</h4>
                <p class="text-muted small">Coba ubah kata kunci pencarian Anda.</p>
                <a href="pelatihan.php" class="btn btn-outline-primary mt-3">Reset Pencarian</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
