<?php
require_once '../config/config.php';
// Build Query for Latest Trainings Only
$sql = "SELECT * FROM pelatihan WHERE status != 'selesai' ORDER BY created_at DESC LIMIT 6";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>
<?php
$page_title = "Beranda - SIMPEL";
require_once '../includes/header.php'; 
?>


<!-- Hero Section - Clean Solid Background -->
<div class="hero-section text-white py-5 mb-5" style="background-color: #121D58;">
    <div class="container text-center py-5" style="position: relative; z-index: 2;">
        <h1 class="display-3 fw-bold mb-3">Tingkatkan Kompetensi Kerja Anda</h1>
        <p class="lead mb-4 fw-light" style="max-width: 700px; margin: 0 auto;">Bergabunglah dengan program pelatihan dan sertifikasi resmi dari Dinas Ketenagakerjaan.</p>
        <a href="pelatihan.php" class="btn btn-light text-primary btn-lg rounded-pill px-5 fw-bold shadow-lg">Cari Pelatihan</a>
    </div>
</div>

<style>
    .text-shadow {
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
    }
    
    .hero-section {
        min-height: 450px;
        display: flex;
        align-items: center;
    }
</style>


<!-- Main Content -->
<div class="container mb-5" id="search-area">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold border-start border-5 border-primary ps-3 mb-0">Pelatihan Terbaru</h3>
        <a href="pelatihan.php" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua Pelatihan <i class="bi bi-arrow-right ms-1"></i></a>
    </div>

    <!-- Training List -->
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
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
                <h4 class="text-muted">Belum ada pelatihan terbaru saat ini.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
