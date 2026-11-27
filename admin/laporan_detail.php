<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get Training Detail
$pelatihan = $conn->query("SELECT * FROM pelatihan WHERE id = $id")->fetch_assoc();

if (!$pelatihan) {
    die("Data pelatihan tidak ditemukan.");
}

// Get Participants for this training
$query_peserta = "SELECT p.*, u.nama_lengkap, u.nik, u.email, u.no_hp
                  FROM pendaftaran p
                  JOIN users u ON p.user_id = u.id
                  WHERE p.pelatihan_id = $id
                  ORDER BY u.nama_lengkap ASC";
$peserta_res = $conn->query($query_peserta);

// Stats
$stats = $conn->query("SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status_pendaftaran = 'lulus' THEN 1 ELSE 0 END) as lulus,
                        SUM(CASE WHEN status_pendaftaran = 'diterima' THEN 1 ELSE 0 END) as aktif,
                        SUM(CASE WHEN status_pendaftaran = 'ditolak' THEN 1 ELSE 0 END) as ditolak
                      FROM pendaftaran WHERE pelatihan_id = $id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Pelatihan - SIMPEL Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <style>
        .report-header-print { display: none; }
        @media print {
            .no-print { display: none !important; }
            .admin-sidebar { display: none !important; }
            .admin-content-area { padding: 0 !important; margin: 0 !important; width: 100% !important; }
            .report-header-print { display: block !important; }
            .card { border: 1px solid #dee2e6 !important; box-shadow: none !important; }
            .table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area" style="height: 100vh; overflow-y: auto;">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                <div>
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="laporan.php" class="text-decoration-none">Laporan</a></li>
                            <li class="breadcrumb-item active">Detail</li>
                        </ol>
                    </nav>
                    <h2 class="fw-bold mb-0 text-dark">Daftar Nominatif Peserta</h2>
                    <p class="text-muted">Data Kepesertaan: <strong><?php echo htmlspecialchars($pelatihan['nama_pelatihan']); ?></strong></p>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <div class="me-3">
                        <label class="small fw-bold text-muted d-block mb-1">Tanggal Laporan:</label>
                        <input type="date" id="input_tgl_laporan" class="form-control form-control-sm border-primary shadow-sm" 
                               value="<?php echo $pelatihan['tgl_selesai']; ?>" 
                               onchange="updateReportDate(this.value)">
                    </div>
                    <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                        <i class="bi bi-printer me-2"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <!-- Print Header (Kop Surat) -->
            <div class="report-header-print mb-4">
                <div class="row align-items-center">
                    <div class="col-2 text-center">
                        <img src="../img/disnaker.png" alt="Logo" style="height: 95px;" class="img-fluid">
                    </div>
                    <div class="col-10 text-center">
                        <h5 class="mb-0" style="font-size: 1.15rem; letter-spacing: 1px;">PEMERINTAH KOTA MEDAN</h5>
                        <h3 class="fw-bold mb-1" style="font-size: 1.8rem; letter-spacing: 1.5px;">DINAS KETENAGAKERJAAN</h3>
                        <p class="mb-0" style="font-size: 0.85rem;">Jalan K.H. Wahid Hasyim Nomor 14, Medan Baru, Medan, Sumatra Utara 20154,</p>
                        <p class="mb-0" style="font-size: 0.85rem;">Telepon (061) 4514424, Faksimile (061) 4511428,</p>
                        <p class="mb-0" style="font-size: 0.85rem;">Laman disnaker.pemkomedan.go.id, Pos-el disnaker@pemkomedan.go.id</p>
                    </div>
                </div>
                <div class="border-bottom border-dark mt-2" style="border-width: 3px !important;"></div>
                <div class="border-bottom border-dark mt-1" style="border-width: 1px !important;"></div>
            </div>
            <!-- Title Section (Centered for Print) -->
            <div class="report-header-print text-center">
                <h4 class="fw-bold mt-4 mb-3" style="letter-spacing: 1px;">LAPORAN HASIL PELATIHAN</h4>
                <div class="px-5">
                    <h5 class="text-uppercase mb-3 fw-bold mx-auto" style="max-width: 90%; line-height: 1.6;"><?php echo htmlspecialchars($pelatihan['nama_pelatihan']); ?></h5>
                </div>
                <p class="mb-5">Periode Pelaksanaan: <?php echo formatIndoDateRange($pelatihan['tgl_mulai'], $pelatihan['tgl_selesai']); ?></p>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="fw-bold mb-0 text-dark">Daftar Rincian Peserta</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">No</th>
                                        <th>Nama Peserta / NIK</th>
                                        <th>Kontak</th>
                                        <th class="pe-4 text-center">Status Akhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    while($row = $peserta_res->fetch_assoc()): 
                                        $status = $row['status_pendaftaran'];
                                        $badge = 'secondary';
                                        if($status == 'lulus') $badge = 'success';
                                        elseif($status == 'diterima') $badge = 'primary';
                                        elseif($status == 'ditolak') $badge = 'danger';
                                        elseif($status == 'menunggu') $badge = 'warning';
                                    ?>
                                    <tr>
                                        <td class="ps-4 text-muted"><?php echo $no++; ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                                            <small class="text-muted">NIK: <?php echo $row['nik']; ?></small>
                                        </td>
                                        <td><?php echo $row['no_hp']; ?></td>
                                        <td class="pe-4 text-center">
                                            <span class="badge bg-<?php echo $badge; ?> bg-opacity-10 text-<?php echo $badge; ?> border-0 text-uppercase" style="font-size: 0.7rem;">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php if($peserta_res->num_rows == 0): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">Belum ada peserta yang mendaftar.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="report-header-print mt-5">
                <div class="row">
                    <div class="col-7"></div>
                    <div class="col-5 text-center">
                        <p>Medan, <span id="display_tgl_laporan"><?php echo formatIndoDate($pelatihan['tgl_selesai']); ?></span></p>
                        <p class="mb-5">Ketua Instruktur,</p>
                        <br><br>
                        <p class="fw-bold mb-0 text-decoration-underline" style="white-space: nowrap;"><?php echo !empty($pelatihan['nama_instruktur']) ? htmlspecialchars($pelatihan['nama_instruktur']) : '..........................................'; ?></p>
                        <p class="small" style="white-space: nowrap;">NIP. <?php echo !empty($pelatihan['nip_instruktur']) ? htmlspecialchars($pelatihan['nip_instruktur']) : '..........................................'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateReportDate(val) {
    if(!val) return;
    
    // Format tanggal ke Indonesia (client-side simple version)
    const date = new Date(val);
    const months = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];
    
    const formatted = date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear();
    document.getElementById('display_tgl_laporan').innerText = formatted;
}
</script>
</body>
</html>
