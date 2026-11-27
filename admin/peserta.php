<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

$msg = "";

// Helper Function: Get Next Certificate Number
function getNextCertificateData($conn, $pelatihan_id) {
    // defaults
    $default_signer_name = "LIDIA DEWI, SE";
    $default_signer_nip = "19681024 198903 2 001";
    $next_no = "";

    // 1. Cek sertifikat terakhir dari pelatihan ini
    $last_cert_sql = "SELECT s.no_sertifikat, s.nama_pejabat_sertifikat, s.nip_pejabat_sertifikat, s.signature_image 
                      FROM sertifikat s 
                      JOIN pendaftaran p ON s.pendaftaran_id = p.id 
                      WHERE p.pelatihan_id = ? 
                      ORDER BY s.id DESC LIMIT 1";
    
    $stmt = $conn->prepare($last_cert_sql);
    $stmt->bind_param("i", $pelatihan_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Ada sertifikat sebelumnya, ambil pola dan increment
        $last_no = $row['no_sertifikat'];
        $default_signer_name = $row['nama_pejabat_sertifikat'];
        $default_signer_nip = $row['nip_pejabat_sertifikat'];

        if (preg_match('/(\d+)/', $last_no, $matches, PREG_OFFSET_CAPTURE)) {
            $number_str = $matches[0][0]; // "001"
            $offset = $matches[0][1];
            $length = strlen($number_str);
            
            $next_number = (int)$number_str + 1;
            // Pad with zeros to match original length, e.g. 1 -> "001"
            $next_number_str = str_pad($next_number, $length, '0', STR_PAD_LEFT);
            
            // Replace old number with new number in the string
            $next_no = substr_replace($last_no, $next_number_str, $offset, $length);
        } else {
            // Fallback if regex fails (no digits found)
            $next_no = $last_no . "-1"; 
        }

    } else {
        // Belum ada sertifikat sama sekali untuk pelatihan ini
        // Generate default format: 001/DISNAKER/ROMAWI/YEAR
        $romans = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $month_roman = $romans[date('n') - 1];
        $year = date('Y');
        $next_no = "001/DISNAKER/" . $month_roman . "/" . $year;
    }

    // 2. Cek spesifik tanda tangan terakhir yang valid untuk pelatihan ini
    $last_sig_sql = "SELECT s.signature_image 
                     FROM sertifikat s 
                     JOIN pendaftaran p ON s.pendaftaran_id = p.id 
                     WHERE p.pelatihan_id = ? AND s.signature_image IS NOT NULL AND s.signature_image != ''
                     ORDER BY s.id DESC LIMIT 1";
    $stmt_sig = $conn->prepare($last_sig_sql);
    $stmt_sig->bind_param("i", $pelatihan_id);
    $stmt_sig->execute();
    $res_sig = $stmt_sig->get_result();
    $valid_sig = null;
    if ($row_sig = $res_sig->fetch_assoc()) {
        $valid_sig = $row_sig['signature_image'];
    }

    return [
        'no_sertifikat' => $next_no,
        'nama_pejabat' => $default_signer_name,
        'nip_pejabat' => $default_signer_nip,
        'signature_image' => $valid_sig // Use specifically fetched valid signature
    ];
}

// Handle Update Status
if (isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE pendaftaran SET status_pendaftaran = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        $msg = "Status peserta berhasil diperbarui menjadi " . ucfirst($status);
        
        if ($status === 'lulus') {
            $no_sertifikat = $_POST['no_sertifikat'];
            $nama_pejabat = $_POST['nama_pejabat_sertifikat'];
            $nip_pejabat = $_POST['nip_pejabat_sertifikat'];
            $tgl = date('Y-m-d');

            // Handle File Upload
            $signature_image = null;
            if (isset($_FILES['signature_image']) && $_FILES['signature_image']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png'];
                $filename = $_FILES['signature_image']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $new_filename = uniqid('sig_') . '.' . $ext;
                    $dest = '../uploads/signatures/' . $new_filename;
                    if (move_uploaded_file($_FILES['signature_image']['tmp_name'], $dest)) {
                        $signature_image = $new_filename;
                    }
                }
            } elseif (isset($_POST['suggested_signature_image']) && !empty($_POST['suggested_signature_image'])) {
                 // Use suggested signature if no new file uploaded
                 $signature_image = $_POST['suggested_signature_image'];
            }

            // Check if cert exists
            $cek = $conn->query("SELECT id, signature_image FROM sertifikat WHERE pendaftaran_id = $id");
            if ($cek->num_rows > 0) {
                // Update existing
                $existing = $cek->fetch_assoc();
                if (!$signature_image) {
                     $signature_image = $existing['signature_image']; // Keep old one if no new one uploaded
                }

                $stmt_cert = $conn->prepare("UPDATE sertifikat SET no_sertifikat = ?, nama_pejabat_sertifikat = ?, nip_pejabat_sertifikat = ?, tgl_terbit = ?, signature_image = ? WHERE pendaftaran_id = ?");
                $stmt_cert->bind_param("sssssi", $no_sertifikat, $nama_pejabat, $nip_pejabat, $tgl, $signature_image, $id);
                $stmt_cert->execute();
            } else {
                // Insert new
                $stmt_cert = $conn->prepare("INSERT INTO sertifikat (pendaftaran_id, no_sertifikat, nama_pejabat_sertifikat, nip_pejabat_sertifikat, tgl_terbit, signature_image) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt_cert->bind_param("isssss", $id, $no_sertifikat, $nama_pejabat, $nip_pejabat, $tgl, $signature_image);
                $stmt_cert->execute();
            }
        }
    } else {
        $msg = "Gagal update: " . $conn->error;
    }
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
    $where .= " AND (u.nama_lengkap LIKE '%$q_safe%' OR u.nik LIKE '%$q_safe%' OR u.email LIKE '%$q_safe%')";
}

$query = "SELECT p.*, u.nama_lengkap, u.email, u.no_hp, u.nik, pl.nama_pelatihan, s.no_sertifikat, s.nama_pejabat_sertifikat, s.nip_pejabat_sertifikat, s.signature_image
          FROM pendaftaran p 
          JOIN users u ON p.user_id = u.id 
          JOIN pelatihan pl ON p.pelatihan_id = pl.id 
          LEFT JOIN sertifikat s ON p.id = s.pendaftaran_id
          $where 
          ORDER BY p.tgl_daftar DESC";
$result = $conn->query($query);

// Get List Pelatihan for Filter
$list_pelatihan = $conn->query("SELECT id, nama_pelatihan FROM pelatihan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Peserta - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area">
        <div class="container-fluid">
    <h2 class="fw-black text-dark mb-1">Manajemen Peserta & Kelulusan</h2>
    <p class="text-muted mb-4 small">Kelola pendaftaran, verifikasi berkas, dan penetapan status kelulusan peserta.</p>

    <?php if ($msg): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="filter-card mb-4 p-3 border-0">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 modern-input shadow-none" placeholder="Cari Nama, NIK, atau Email..." value="<?php echo $q; ?>">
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
                <a href="peserta.php" class="btn btn-light border px-3 rounded-pill" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>

    <div class="table-modern-wrapper">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Nama Peserta</th>
                        <th>Pelatihan</th>
                        <th width="150" class="text-center">Tgl Daftar</th>
                        <th width="150" class="text-center">Status</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                            <small class="text-muted fw-bold" style="font-size: 0.7rem;">NIK: <?php echo htmlspecialchars($row['nik']); ?></small>
                        </td>
                        <td class="small text-muted" style="max-width: 250px;"><?php echo htmlspecialchars($row['nama_pelatihan']); ?></td>
                        <td class="text-center">
                            <div class="fw-bold small text-dark"><?php echo date('d/m/Y', strtotime($row['tgl_daftar'])); ?></div>
                            <small class="text-muted small"><?php echo date('H:i', strtotime($row['tgl_daftar'])); ?></small>
                        </td>
                        <td class="text-center">
                            <?php
                            $status_icon = 'bi-clock-history';
                            if($row['status_pendaftaran'] == 'lulus') $status_icon = 'bi-check-circle-fill';
                            elseif($row['status_pendaftaran'] == 'diterima') $status_icon = 'bi-person-check-fill';
                            elseif($row['status_pendaftaran'] == 'ditolak' || $row['status_pendaftaran'] == 'tidak_lulus') $status_icon = 'bi-x-circle-fill';
                            ?>
                            <span class="status-pill status-<?php echo $row['status_pendaftaran']; ?>">
                                <i class="bi <?php echo $status_icon; ?>"></i> <?php echo strtoupper($row['status_pendaftaran']); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-outline-info btn-sm px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#modalDetail<?php echo $row['id']; ?>" title="Lihat Berkas">
                                    <i class="bi bi-eye-fill"></i> Detail
                                </button>
                                <button class="btn btn-outline-primary btn-sm px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#modalStatus<?php echo $row['id']; ?>" title="Update Status">
                                    <i class="bi bi-pencil-square"></i> Status
                                </button>
                            </div>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="modalDetail<?php echo $row['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-person-lines-fill me-2"></i>Detail Berkas Pendaftaran</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row">
                                            <div class="col-md-7 border-end">
                                                <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">Informasi Biodata</h6>
                                                <table class="table table-sm table-borderless align-middle">
                                                    <tr>
                                                        <th width="140" class="text-muted fw-semibold small">Nama Lengkap</th>
                                                        <td width="10">:</td>
                                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-muted fw-semibold small">NIK</th>
                                                        <td>:</td>
                                                        <td class="text-dark"><?php echo htmlspecialchars($row['nik']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-muted fw-semibold small">Email</th>
                                                        <td>:</td>
                                                        <td class="text-dark"><?php echo htmlspecialchars($row['email']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-muted fw-semibold small">No. HP/WA</th>
                                                        <td>:</td>
                                                        <td class="text-dark"><?php echo htmlspecialchars($row['no_hp']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-muted fw-semibold small">Pendidikan</th>
                                                        <td>:</td>
                                                        <td class="text-dark"><?php echo htmlspecialchars($row['pendidikan_terakhir']); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-muted fw-semibold small">Pekerjaan</th>
                                                        <td>:</td>
                                                        <td class="text-dark"><?php echo htmlspecialchars($row['pekerjaan_sekarang']); ?></td>
                                                    </tr>
                                                </table>
                                                
                                                <div class="mt-4 p-3 bg-light rounded">
                                                    <h6 class="fw-bold small mb-2 text-dark">Alasan Mengikuti:</h6>
                                                    <p class="text-muted small mb-0" style="line-height: 1.6;"><?php echo nl2br(htmlspecialchars($row['alasan_mengikuti'])); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-5 text-center px-4">
                                                <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">Pas Foto</h6>
                                                <div class="mb-3">
                                                    <?php if($row['pas_foto']): ?>
                                                        <img src="<?php echo base_url('uploads/pendaftaran/pas_foto/' . $row['pas_foto']); ?>" class="img-thumbnail shadow-sm mb-3" style="width: 150px; height: 200px; object-fit: cover;">
                                                        <br>
                                                        <a href="<?php echo base_url('uploads/pendaftaran/pas_foto/' . $row['pas_foto']); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                            <i class="bi bi-arrows-fullscreen me-1"></i> Lihat Ukuran Penuh
                                                        </a>
                                                    <?php else: ?>
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 200px; border: 2px dashed #ddd;">
                                                            <i class="bi bi-person text-muted fs-1"></i>
                                                        </div>
                                                        <p class="text-danger small fw-bold">Belum mengunggah foto</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-4">
                                            <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">Dokumen Pendukung</h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="d-flex align-items-center p-3 border rounded">
                                                        <div class="flex-shrink-0 me-3">
                                                            <i class="bi bi-file-earmark-person text-danger fs-2"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="fw-bold small mb-1">Kartu Tanda Penduduk (KTP)</div>
                                                            <?php if($row['scan_ktp']): ?>
                                                                <a href="<?php echo base_url('uploads/pendaftaran/scan_ktp/' . $row['scan_ktp']); ?>" target="_blank" class="text-primary small text-decoration-none fw-bold">
                                                                    <i class="bi bi-download me-1"></i> Lihat Dokumen
                                                                </a>
                                                            <?php else: ?>
                                                                <span class="text-muted small italic">Tidak ada file</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="d-flex align-items-center p-3 border rounded">
                                                        <div class="flex-shrink-0 me-3">
                                                            <i class="bi bi-file-earmark-text text-info fs-2"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="fw-bold small mb-1">Ijazah Terakhir</div>
                                                            <?php if($row['scan_ijazah']): ?>
                                                                <a href="<?php echo base_url('uploads/pendaftaran/scan_ijazah/' . $row['scan_ijazah']); ?>" target="_blank" class="text-primary small text-decoration-none fw-bold">
                                                                    <i class="bi bi-download me-1"></i> Lihat Dokumen
                                                                </a>
                                                            <?php else: ?>
                                                                <span class="text-muted small italic">Tidak ada file</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 pt-0">
                                        <button type="button" class="btn btn-secondary px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Update Status -->
                        <div class="modal fade" id="modalStatus<?php echo $row['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow-lg">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-black text-dark"><i class="bi bi-pencil-square text-primary me-2"></i>Update Status Peserta</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="modal-body p-4">
                                            <div class="mb-4">
                                                <div class="small text-muted fw-bold mb-1">PESERTA:</div>
                                                <div class="fw-bold text-dark fs-5"><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                                            </div>
                                            
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-bold small text-muted">PILIH STATUS BARU:</label>
                                                <select name="status" class="form-select modern-input" onchange="toggleCertFields(this, <?php echo $row['id']; ?>)">
                                                    <option value="menunggu" <?php echo ($row['status_pendaftaran']=='menunggu')?'selected':''; ?>>Menunggu</option>
                                                    <option value="diterima" <?php echo ($row['status_pendaftaran']=='diterima')?'selected':''; ?>>Diterima (Peserta Aktif)</option>
                                                    <option value="lulus" <?php echo ($row['status_pendaftaran']=='lulus')?'selected':''; ?>>Lulus (Terbit Sertifikat)</option>
                                                    <option value="tidak_lulus" <?php echo ($row['status_pendaftaran']=='tidak_lulus')?'selected':''; ?>>Tidak Lulus</option>
                                                    <option value="ditolak" <?php echo ($row['status_pendaftaran']=='ditolak')?'selected':''; ?>>Ditolak</option>
                                                </select>
                                            </div>

                                            <!-- Certificate Inputs (Hidden by default unless 'lulus') -->
                                            <div id="cert_fields_<?php echo $row['id']; ?>" style="display: <?php echo ($row['status_pendaftaran'] == 'lulus') ? 'block' : 'none'; ?>;">
                                                <hr class="my-4">
                                                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-patch-check-fill me-2"></i>Data Sertifikat Kelulusan</h6>
                                                
                                                <?php
                                                // Prepare default values
                                                $cert_val = $row['no_sertifikat'] ?? '';
                                                $pejabat_val = $row['nama_pejabat_sertifikat'] ?? '';
                                                $nip_val = $row['nip_pejabat_sertifikat'] ?? '';
                                                $current_sig = $row['signature_image'] ?? ''; // Existing sig for this student
                                                $suggested_sig = ''; // Suggested from previous student

                                                // Always fetch suggestion to check for signature from class
                                                $suggestion = getNextCertificateData($conn, $row['pelatihan_id']);
                                                
                                                // If cert details empty, use suggestion
                                                if (empty($cert_val)) {
                                                    $cert_val = $suggestion['no_sertifikat'];
                                                    $pejabat_val = $suggestion['nama_pejabat'];
                                                    $nip_val = $suggestion['nip_pejabat'];
                                                }
                                                
                                                // If current sig empty, but suggestion has one, user it
                                                if(empty($current_sig) && !empty($suggestion['signature_image'])) {
                                                    $suggested_sig = $suggestion['signature_image'];
                                                }
                                                ?>

                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted">NOMOR SERTIFIKAT:</label>
                                                    <input type="text" name="no_sertifikat" class="form-control modern-input" value="<?php echo htmlspecialchars($cert_val); ?>" placeholder="Contoh: 001/DISNAKER/I/2026">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted">NAMA PEJABAT PENANDATANGAN:</label>
                                                    <input type="text" name="nama_pejabat_sertifikat" class="form-control modern-input" value="<?php echo htmlspecialchars($pejabat_val); ?>" placeholder="Nama Kepala Dinas">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted">NIP PEJABAT:</label>
                                                    <input type="text" name="nip_pejabat_sertifikat" class="form-control modern-input" value="<?php echo htmlspecialchars($nip_val); ?>" placeholder="NIP Kepala Dinas">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-muted">SCAN TANDA TANGAN (Opsional):</label>
                                                    <input type="file" name="signature_image" class="form-control modern-input" accept="image/*">
                                                    <div class="form-text text-muted small">Upload gambar tanda tangan (PNG/JPG) tanpa background (transparan) agar lebih rapi.</div>
                                                    
                                                    <?php if($current_sig): ?>
                                                        <div class="mt-2 text-success small fw-bold">
                                                            <i class="bi bi-check-circle-fill"></i> Menggunakan tanda tangan saat ini.
                                                            <br>
                                                            <img src="<?php echo base_url('uploads/signatures/' . $current_sig); ?>" height="50" class="mt-1 border bg-white">
                                                        </div>
                                                    <?php elseif($suggested_sig): ?>
                                                        <div class="mt-2 text-info small fw-bold">
                                                            <i class="bi bi-info-circle-fill"></i> Akan menggunakan tanda tangan dari peserta sebelumnya.
                                                            <input type="hidden" name="suggested_signature_image" value="<?php echo $suggested_sig; ?>">
                                                            <br>
                                                            <img src="<?php echo base_url('uploads/signatures/' . $suggested_sig); ?>" height="50" class="mt-1 border bg-white">
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="update_status" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleCertFields(select, id) {
    const fields = document.getElementById('cert_fields_' + id);
    if (select.value === 'lulus') {
        fields.style.display = 'block';
    } else {
        fields.style.display = 'none';
    }
}
</script>
</body>
</html>
