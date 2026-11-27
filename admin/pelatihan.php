<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login_admin.php");
    exit;
}

$msg = "";

// Handle Tambah / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $nama = htmlspecialchars($_POST['nama']);
    $deskripsi = $_POST['deskripsi']; // Jangan gunakan htmlspecialchars untuk Summernote agar format HTML tersimpan
    $lokasi = htmlspecialchars($_POST['lokasi']);
    $kuota = (int)$_POST['kuota'];
    $metode = $_POST['metode'];
    $tgl_mulai = $_POST['tgl_mulai'];
    // Jika tanggal selesai kosong, set sama dengan tanggal mulai (pelatihan 1 hari)
    $tgl_selesai = !empty($_POST['tgl_selesai']) ? $_POST['tgl_selesai'] : $tgl_mulai;
    // Hapus titik (separator ribuan) sebelum konversi ke float
    $harga = (float)str_replace('.', '', $_POST['harga']);
    $tgl_awal_pendaftaran = $_POST['tgl_awal_pendaftaran'];
    $tgl_akhir_pendaftaran = $_POST['tgl_akhir_pendaftaran'];
    $nama_perusahaan = htmlspecialchars($_POST['nama_perusahaan']);
    $nama_instruktur = htmlspecialchars($_POST['nama_instruktur']);
    $nip_instruktur = htmlspecialchars($_POST['nip_instruktur']);
    
    // Status ditentukan otomatis: Jika hari ini antara awal dan akhir pendaftaran
    $today = date('Y-m-d');
    $status = ($today >= $tgl_awal_pendaftaran && $today <= $tgl_akhir_pendaftaran) ? 'buka' : 'tutup';
    // Logic tambahan: jika hari ini > tgl_selesai pelatihan, maka 'selesai' -> opsional, tapi user minta hapus status manual.
    // Kita tetap simpan status 'buka'/'tutup' di DB untuk query mudah, tapi logic utamanya by date.
    
    // Validasi: Minimal ada Gambar ATAU Deskripsi
    if (empty($nama) || (empty($deskripsi) && empty($_FILES['gambar']['name']) && $action == 'add')) {
        $msg = "Error: Nama Pelatihan wajib diisi, dan minimal harus ada Deskripsi ATAU Gambar Flyer.";
    } else {
        // Handle Image Upload (Flyer Pelatihan)
        $gambar = "";
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $target_dir = "../uploads/pelatihan/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_extension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
            $new_filename = uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($file_extension, $allowed_types)) {
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
                    $gambar = $new_filename;
                } else {
                    $msg = "Error upload gambar.";
                }
            } else {
                $msg = "Format gambar tidak didukung (jpg, jpeg, png, gif).";
            }
        }
        
        // Handle Logo Perusahaan Upload
        if (isset($_FILES['logo_perusahaan']) && $_FILES['logo_perusahaan']['error'] == 0) {
            $logo_dir = "../uploads/logo_perusahaan/";
            if (!file_exists($logo_dir)) {
                mkdir($logo_dir, 0777, true);
            }
            $logo_extension = strtolower(pathinfo($_FILES["logo_perusahaan"]["name"], PATHINFO_EXTENSION));
            $new_logo_filename = uniqid() . '.' . $logo_extension;
            $logo_file = $logo_dir . $new_logo_filename;
            
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($logo_extension, $allowed_types)) {
                if (move_uploaded_file($_FILES["logo_perusahaan"]["tmp_name"], $logo_file)) {
                    $logo_perusahaan = $new_logo_filename;
                } else {
                    $msg = "Error upload logo perusahaan.";
                }
            } else {
                $msg = "Format logo tidak didukung (jpg, jpeg, png, gif).";
            }
        }

        if (empty($msg)) {
            if ($action === 'add') {
                $stmt = $conn->prepare("INSERT INTO pelatihan (nama_pelatihan, deskripsi, lokasi, kuota, metode, tgl_mulai, tgl_selesai, tgl_awal_pendaftaran, tgl_akhir_pendaftaran, harga, status, gambar, nama_perusahaan, logo_perusahaan, nama_instruktur, nip_instruktur) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssisssssdssssss", $nama, $deskripsi, $lokasi, $kuota, $metode, $tgl_mulai, $tgl_selesai, $tgl_awal_pendaftaran, $tgl_akhir_pendaftaran, $harga, $status, $gambar, $nama_perusahaan, $logo_perusahaan, $nama_instruktur, $nip_instruktur);
                if ($stmt->execute()) {
                    $_SESSION['msg'] = "Pelatihan berhasil ditambahkan!";
                } else {
                    $_SESSION['msg'] = "Error: " . $conn->error;
                }
            } elseif ($action === 'edit') {
                $id = (int)$_POST['id'];
                
                // Logic update: update fields including new company fields
                if (!empty($gambar) && !empty($logo_perusahaan)) {
                    // Both gambar and logo uploaded
                    $stmt = $conn->prepare("UPDATE pelatihan SET nama_pelatihan=?, deskripsi=?, lokasi=?, kuota=?, metode=?, tgl_mulai=?, tgl_selesai=?, tgl_awal_pendaftaran=?, tgl_akhir_pendaftaran=?, harga=?, status=?, gambar=?, nama_perusahaan=?, logo_perusahaan=?, nama_instruktur=?, nip_instruktur=? WHERE id=?");
                    $stmt->bind_param("sssisssssdssssssi", $nama, $deskripsi, $lokasi, $kuota, $metode, $tgl_mulai, $tgl_selesai, $tgl_awal_pendaftaran, $tgl_akhir_pendaftaran, $harga, $status, $gambar, $nama_perusahaan, $logo_perusahaan, $nama_instruktur, $nip_instruktur, $id);
                } elseif (!empty($gambar)) {
                    // Only gambar uploaded
                    $stmt = $conn->prepare("UPDATE pelatihan SET nama_pelatihan=?, deskripsi=?, lokasi=?, kuota=?, metode=?, tgl_mulai=?, tgl_selesai=?, tgl_awal_pendaftaran=?, tgl_akhir_pendaftaran=?, harga=?, status=?, gambar=?, nama_perusahaan=?, nama_instruktur=?, nip_instruktur=? WHERE id=?");
                    $stmt->bind_param("sssisssssdsssssi", $nama, $deskripsi, $lokasi, $kuota, $metode, $tgl_mulai, $tgl_selesai, $tgl_awal_pendaftaran, $tgl_akhir_pendaftaran, $harga, $status, $gambar, $nama_perusahaan, $nama_instruktur, $nip_instruktur, $id);
                } elseif (!empty($logo_perusahaan)) {
                    // Only logo uploaded
                    $stmt = $conn->prepare("UPDATE pelatihan SET nama_pelatihan=?, deskripsi=?, lokasi=?, kuota=?, metode=?, tgl_mulai=?, tgl_selesai=?, tgl_awal_pendaftaran=?, tgl_akhir_pendaftaran=?, harga=?, status=?, nama_perusahaan=?, logo_perusahaan=?, nama_instruktur=?, nip_instruktur=? WHERE id=?");
                    $stmt->bind_param("sssisssssdsssssi", $nama, $deskripsi, $lokasi, $kuota, $metode, $tgl_mulai, $tgl_selesai, $tgl_awal_pendaftaran, $tgl_akhir_pendaftaran, $harga, $status, $nama_perusahaan, $logo_perusahaan, $nama_instruktur, $nip_instruktur, $id);
                } else {
                    // No file uploads, just update data
                    $stmt = $conn->prepare("UPDATE pelatihan SET nama_pelatihan=?, deskripsi=?, lokasi=?, kuota=?, metode=?, tgl_mulai=?, tgl_selesai=?, tgl_awal_pendaftaran=?, tgl_akhir_pendaftaran=?, harga=?, status=?, nama_perusahaan=?, nama_instruktur=?, nip_instruktur=? WHERE id=?");
                    $stmt->bind_param("sssisssssdssssi", $nama, $deskripsi, $lokasi, $kuota, $metode, $tgl_mulai, $tgl_selesai, $tgl_awal_pendaftaran, $tgl_akhir_pendaftaran, $harga, $status, $nama_perusahaan, $nama_instruktur, $nip_instruktur, $id);
                }
                
                if ($stmt->execute()) {
                    $_SESSION['msg'] = "Pelatihan berhasil diperbarui!";
                } else {
                    $_SESSION['msg'] = "Error: " . $conn->error;
                }
            }
            // Redirect setelah sukses untuk mencegah duplikasi saat refresh (PRG Pattern)
            header("Location: pelatihan.php");
            exit;
        } else {
            $_SESSION['msg'] = $msg;
            header("Location: pelatihan.php");
            exit;
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM pelatihan WHERE id = $id");
    header("Location: pelatihan.php");
    exit;
}

// Filter Pencarian
$q = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
$where_search = "";
if (!empty($q)) {
    $where_search = " WHERE nama_pelatihan LIKE '%" . $conn->real_escape_string($q) . "%'";
}

$pelatihan = $conn->query("SELECT * FROM pelatihan $where_search ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelatihan - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex admin-wrapper">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="flex-grow-1 admin-content-area">
        <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-4 animate-up">
        <div>
            <h2 class="fw-black text-dark mb-1">Manajemen Pelatihan</h2>
            <p class="text-muted mb-0 small">Rancang program pelatihan, atur kuota, dan pantau detail pelaksanaan.</p>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <form method="GET" class="d-flex gap-2">
                <div class="input-group" style="width: 320px;">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 modern-input shadow-none" placeholder="Cari nama pelatihan..." value="<?php echo $q; ?>">
                    <?php if(!empty($q)): ?>
                        <a href="pelatihan.php" class="btn btn-outline-secondary border-start-0 border-end-0" title="Bersihkan Pencarian"><i class="bi bi-x"></i></a>
                    <?php endif; ?>
                </div>
            </form>
            <button class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAdd">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pelatihan
            </button>
        </div>
    </div>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-info"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>

    <div class="table-modern-wrapper">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th>Nama Pelatihan</th>
                        <th>Jadwal & Lokasi</th>
                        <th class="text-center">Kuota</th>
                        <th class="text-center">Gambar</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = $pelatihan->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                        <td>
                            <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['nama_pelatihan']); ?></div>
                            <span class="badge bg-soft-primary text-primary px-2 py-1 rounded small" style="font-size: 0.65rem;">
                                <i class="bi bi-briefcase me-1"></i><?php echo strtoupper($row['metode']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="small fw-bold text-dark"><i class="bi bi-calendar-event me-2 text-primary"></i><?php echo date('d/m/Y', strtotime($row['tgl_mulai'])); ?></div>
                            <div class="small text-muted"><i class="bi bi-geo-alt me-2 text-danger"></i><?php echo htmlspecialchars($row['lokasi']); ?></div>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-block px-3 py-1 rounded-pill bg-light border small fw-bold">
                                <?php echo $row['kuota']; ?>
                            </div>
                        </td>
                        <td class="text-center">
                            <?php if ($row['gambar']): ?>
                                <img src="../uploads/pelatihan/<?php echo $row['gambar']; ?>" class="rounded shadow-sm border" style="width: 50px; height: 35px; object-fit: cover;">
                            <?php else: ?>
                                <i class="bi bi-image text-light fs-4"></i>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-outline-primary btn-sm px-3 rounded-pill" onclick='editPelatihan(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)' data-bs-toggle="modal" data-bs-target="#modalEdit">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm p-2 rounded-circle shadow-none" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pelatihan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="add">
                    
                    <!-- Nama Pelatihan -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nama Pelatihan <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control modern-input" placeholder="Masukkan nama pelatihan..." required>
                    </div>

                    <!-- Informasi Penyelenggara & Instruktur -->
                    <div class="bg-light p-3 rounded mb-4 border">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-building me-2"></i>Penyelenggara & Instruktur</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nama Perusahaan / Instansi</label>
                                <input type="text" name="nama_perusahaan" class="form-control modern-input" placeholder="Contoh: Dinas Ketenagakerjaan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Logo Perusahaan (Opsional)</label>
                                <input type="file" name="logo_perusahaan" class="form-control modern-input" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Ketua Instruktur</label>
                                <input type="text" name="nama_instruktur" class="form-control modern-input" placeholder="Nama Lengkap & Gelar">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">NIP Instruktur</label>
                                <input type="text" name="nip_instruktur" class="form-control modern-input" placeholder="NIP">
                            </div>
                        </div>
                    </div>

                    <!-- Detail & Jadwal -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-week me-2"></i>Detail & Jadwal Pelaksanaan</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control modern-input" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Kuota</label>
                                <input type="number" name="kuota" class="form-control modern-input" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Metode</label>
                                <select name="metode" class="form-select modern-input">
                                    <option value="offline">Offline</option>
                                    <option value="online">Online</option>
                                    <option value="hybrid">Hybrid</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Harga (Rp)</label>
                                <input type="text" name="harga" id="add_harga" class="form-control modern-input" value="0" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small text-muted">Tanggal Mulai</label>
                                <input type="date" name="tgl_mulai" class="form-control modern-input" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Tanggal Selesai <span class="text-info fst-italic normal-font" style="font-size: 0.7rem;">(Opsional jika 1 hari)</span></label>
                                <input type="date" name="tgl_selesai" class="form-control modern-input">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-danger">Masa Pendaftaran</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white small">Mulai</span>
                                            <input type="date" name="tgl_awal_pendaftaran" class="form-control modern-input" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white small">Sampai</span>
                                            <input type="date" name="tgl_akhir_pendaftaran" class="form-control modern-input" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Media & Deskripsi -->
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-image me-2"></i>Media & Deskripsi</h6>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Upload Flyer / Gambar Utama</label>
                            <input type="file" name="gambar" class="form-control modern-input" accept="image/*">
                        </div>
                        <div>
                            <label class="form-label small text-muted">Deskripsi Lengkap</label>
                            <textarea name="deskripsi" id="summernote_add" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Pelatihan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Pelatihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <!-- Nama Pelatihan -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nama Pelatihan <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="edit_nama" class="form-control modern-input" required>
                    </div>

                    <!-- Informasi Penyelenggara & Instruktur -->
                    <div class="bg-light p-3 rounded mb-4 border">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-building me-2"></i>Penyelenggara & Instruktur</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Nama Perusahaan / Instansi</label>
                                <input type="text" name="nama_perusahaan" id="edit_nama_perusahaan" class="form-control modern-input">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Ganti Logo (Opsional)</label>
                                <div id="preview_logo_container" class="mb-2" style="display:none;">
                                    <img id="preview_logo_img" src="" class="rounded-circle shadow-sm border" style="width: 50px; height: 50px; object-fit: cover;">
                                    <span class="small text-muted ms-2 fst-italic">Logo saat ini</span>
                                </div>
                                <input type="file" name="logo_perusahaan" class="form-control modern-input" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Ketua Instruktur</label>
                                <input type="text" name="nama_instruktur" id="edit_nama_instruktur" class="form-control modern-input">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">NIP Instruktur</label>
                                <input type="text" name="nip_instruktur" id="edit_nip_instruktur" class="form-control modern-input">
                            </div>
                        </div>
                    </div>

                    <!-- Detail & Jadwal -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-week me-2"></i>Detail & Jadwal Pelaksanaan</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Lokasi</label>
                                <input type="text" name="lokasi" id="edit_lokasi" class="form-control modern-input" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-muted">Kuota</label>
                                <input type="number" name="kuota" id="edit_kuota" class="form-control modern-input" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Metode</label>
                                <select name="metode" id="edit_metode" class="form-select modern-input">
                                    <option value="offline">Offline</option>
                                    <option value="online">Online</option>
                                    <option value="hybrid">Hybrid</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Harga (Rp)</label>
                                <input type="text" name="harga" id="edit_harga" class="form-control modern-input" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small text-muted">Tanggal Mulai</label>
                                <input type="date" name="tgl_mulai" id="edit_mulai" class="form-control modern-input" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted">Tanggal Selesai <span class="text-info fst-italic normal-font" style="font-size: 0.7rem;">(Opsional jika 1 hari)</span></label>
                                <input type="date" name="tgl_selesai" id="edit_selesai" class="form-control modern-input">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-danger">Masa Pendaftaran</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white small">Mulai</span>
                                            <input type="date" name="tgl_awal_pendaftaran" id="edit_start_date" class="form-control modern-input" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white small">Sampai</span>
                                            <input type="date" name="tgl_akhir_pendaftaran" id="edit_deadline" class="form-control modern-input" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Media & Deskripsi -->
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-image me-2"></i>Media & Deskripsi</h6>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Ganti Flyer / Gambar Utama (Opsional)</label>
                            <div id="preview_flyer_container" class="mb-2" style="display:none;">
                                <img id="preview_flyer_img" src="" class="rounded shadow-sm border" style="max-height: 100px; object-fit: cover;">
                                <div class="small text-muted mt-1 fst-italic">Gambar saat ini</div>
                            </div>
                            <input type="file" name="gambar" class="form-control modern-input" accept="image/*">
                        </div>
                        <div>
                            <label class="form-label small text-muted">Deskripsi Lengkap</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Update Pelatihan</button>
                </div>
            </form>
        </div>
    </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function() {
    $('#summernote_add').summernote({
        placeholder: 'Masukkan deskripsi pelatihan...',
        tabsize: 2,
        height: 200,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });

    $('#edit_deskripsi').summernote({
        placeholder: 'Masukkan deskripsi pelatihan...',
        tabsize: 2,
        height: 200,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });

    // Validasi & Format Input Harga (Rupiah)
    function formatRupiahInput(input) {
        input.addEventListener('keyup', function(e) {
            // Hapus karakter selain angka
            let value = this.value.replace(/\D/g, '');
            // Format ke ribuan indonesia (titik)
            if (value !== '') {
                this.value = new Intl.NumberFormat('id-ID').format(value);
            } else {
                this.value = '';
            }
        });
    }

    const addHargaInput = document.getElementById('add_harga');
    const editHargaInput = document.getElementById('edit_harga');

    if (addHargaInput) formatRupiahInput(addHargaInput);
    if (editHargaInput) formatRupiahInput(editHargaInput);
});

function editPelatihan(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_nama').value = data.nama_pelatihan;
    // Set Summernote content correctly
    $('#edit_deskripsi').summernote('code', data.deskripsi);
    document.getElementById('edit_lokasi').value = data.lokasi;
    document.getElementById('edit_kuota').value = data.kuota;
    document.getElementById('edit_metode').value = data.metode;
    document.getElementById('edit_mulai').value = data.tgl_mulai;
    document.getElementById('edit_selesai').value = data.tgl_selesai;
    document.getElementById('edit_start_date').value = data.tgl_awal_pendaftaran;
    document.getElementById('edit_deadline').value = data.tgl_akhir_pendaftaran;
    document.getElementById('edit_deadline').value = data.tgl_akhir_pendaftaran;
    // Format harga untuk tampilan edit
    document.getElementById('edit_harga').value = new Intl.NumberFormat('id-ID').format(data.harga);
    document.getElementById('edit_nama_perusahaan').value = data.nama_perusahaan || '';
    document.getElementById('edit_nama_instruktur').value = data.nama_instruktur || '';
    document.getElementById('edit_nip_instruktur').value = data.nip_instruktur || '';

    // Handle Logo Preview
    if (data.logo_perusahaan) {
        document.getElementById('preview_logo_img').src = '../uploads/logo_perusahaan/' + data.logo_perusahaan;
        document.getElementById('preview_logo_container').style.display = 'flex';
        document.getElementById('preview_logo_container').classList.add('align-items-center');
    } else {
        document.getElementById('preview_logo_container').style.display = 'none';
        document.getElementById('preview_logo_img').src = '';
    }

    // Handle Flyer Preview
    if (data.gambar) {
        document.getElementById('preview_flyer_img').src = '../uploads/pelatihan/' + data.gambar;
        document.getElementById('preview_flyer_container').style.display = 'block';
    } else {
        document.getElementById('preview_flyer_container').style.display = 'none';
        document.getElementById('preview_flyer_img').src = '';
    }
}
</script>
</body>
</html>
