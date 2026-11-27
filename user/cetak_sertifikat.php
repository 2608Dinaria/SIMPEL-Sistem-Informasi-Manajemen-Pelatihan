<?php
require_once '../config/config.php';

// Validasi session (Admin or User)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login_user.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT s.*, p.user_id, u.nama_lengkap, u.nik, pl.nama_pelatihan, pl.tgl_mulai, pl.tgl_selesai, pl.lokasi 
          FROM sertifikat s
          JOIN pendaftaran p ON s.pendaftaran_id = p.id
          JOIN users u ON p.user_id = u.id
          JOIN pelatihan pl ON p.pelatihan_id = pl.id
          WHERE s.id = $id";
$result = $conn->query($query);
$cert = $result->fetch_assoc();

if (!$cert) {
    die("Sertifikat tidak ditemukan.");
}

// Cek hak akses (Hanya pemilik sertifikat atau admin)
if ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] != $cert['user_id']) {
    die("Akses ditolak.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat - <?php echo $cert['no_sertifikat']; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.3.0/paper.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:wght@400&family=Lora:wght@400;700&family=Satisfy&family=Arvo:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 landscape; margin: 0; }
        body { 
            margin: 0; 
            padding: 0; 
            font-family: 'Arvo', serif; 
            background: #ccc; 
            -webkit-print-color-adjust: exact !important; 
            print-color-adjust: exact !important;
        }
        @media print {
             @page { 
                size: landscape;
                margin: 0;
            }
            body { 
                background: none; 
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .sheet { 
                box-shadow: none; 
                margin: 0; 
                width: 297mm !important;
                height: 210mm !important;
                page-break-after: always;
            }
            .no-print { display: none; }
        }
        .sheet {
            width: 297mm;
            height: 210mm;
            margin: 0 auto;
            background-color: white;
            position: relative;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            overflow: hidden;
            background-image: url('<?php echo base_url('img/template_sertifikat.png'); ?>') !important;
            background-size: 100% 100% !important;
            background-repeat: no-repeat !important;
            background-position: center !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        
        .cert-content {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
        }

        .cert-title {
            position: absolute;
            top: 12%; /* Safe Margin Limit 2.5cm */
            left: 0;
            right: 0;
            font-family: 'DM Serif Display', serif;
            font-size: 53.5pt;
            font-weight: bold;
            color: #1a2a47;
            text-transform: uppercase;
        }

        .no-sertifikat {
            position: absolute;
            top: 22%; 
            left: 0;
            right: 0;
            font-family: 'Lora', serif;
            font-size: 12.6pt;
            font-weight: normal;
            color: #1a2a47;
        }

        .label-penerima {
            position: absolute;
            top: 26%;
            left: 0;
            right: 0;
            font-family: 'Lora', serif;
            font-size: 12.6pt;
            font-weight: normal;
            color: #333;
            text-transform: uppercase;
        }

        .recipient-name {
            position: absolute;
            top: 30%;
            left: 0;
            right: 0;
            font-family: 'Satisfy', cursive;
            font-size: 54pt;
            font-weight: bold;
            color: #2c4a7c;
            line-height: 1.1;
            padding: 0 80px; 
        }

        .divider {
            position: absolute;
            top: 39%; 
            left: 50%;
            transform: translateX(-50%);
            width: 70%;
            height: 2px;
            background: #333;
        }
        .divider:before, .divider:after {
            content: '';
            position: absolute;
            width: 8px;
            height: 8px;
            background: #333;
            border-radius: 50%;
            top: -3px;
        }
        .divider:before { left: 0; }
        .divider:after { right: 0; }

        .pelatihan-info {
            position: absolute;
            top: 42%; 
            left: 10%; 
            right: 10%; 
            font-family: 'Arvo', serif;
            font-size: 15pt;
            line-height: 1.6;
            color: #1a1a1a;
            text-align: center;
        }

        .pelatihan-info b {
            font-weight: bold;
        }

        .signature-date {
            position: absolute;
            bottom: 31%; 
            left: 0;
            right: 0;
            font-family: 'Arvo', serif;
            font-size: 13.6pt;
            color: #333;
            text-align: center;
        }

        .signature-name {
            position: absolute;
            bottom: 14.5%; 
            left: 0;
            right: 0;
            font-family: 'Arvo', serif;
            font-size: 14pt;
            font-weight: bold;
            color: #1a1a1a;
            text-align: center;
            text-decoration: underline;
        }

        .signature-title {
            position: absolute;
            bottom: 27%; 
            left: 0;
            right: 0;
            font-family: 'Arvo', serif;
            font-size: 12.6pt;
            color: #333;
            text-align: center;
            font-weight: bold;
        }

        .signature-nip {
            position: absolute;
            bottom: 12%; /* Safe Margin Limit 2.5cm */
            left: 0;
            right: 0;
            font-family: 'Arvo', serif;
            font-size: 12.6pt;
            color: #333;
            text-align: center;
        }

        .signature-img {
            position: absolute;
            bottom: 16.5%; 
            left: 0;
            right: 0;
            margin: 0 auto;
            height: 75px; 
            width: auto;
            z-index: 10;
            mix-blend-mode: multiply; 
        }

        
        /* Media Query Print moved to top styles */
    </style>
</head>
<body class="A4 landscape">

    <?php
    // Logic: Tanggal terbit adalah 2 hari setelah pelatihan selesai
    $original_issue_date = $cert['tgl_terbit'];
    $training_end_date = $cert['tgl_selesai'];
    
    if (!empty($training_end_date) && $training_end_date != '0000-00-00') {
        $final_issue_date = date('Y-m-d', strtotime($training_end_date . ' +2 days'));
    } else {
        $final_issue_date = $original_issue_date;
    }
    ?>

    <div class="sheet">
        <div class="cert-content">
            <!-- Judul Sertifikat -->
            <div class="cert-title">
                SERTIFIKAT
            </div>

            <!-- Nomor Sertifikat -->
            <div class="no-sertifikat">
                NOMOR : <?php echo $cert['no_sertifikat']; ?>
            </div>

            <!-- Label -->
            <div class="label-penerima">
                DIBERIKAN KEPADA :
            </div>

            <!-- Nama Peserta -->
            <div class="recipient-name">
                <?php echo ucwords(strtolower(htmlspecialchars($cert['nama_lengkap']))); ?>
            </div>

            <!-- Garis Pemisah -->
            <div class="divider"></div>

            <!-- Detail Pelatihan -->
            <div class="pelatihan-info">
                Atas partisipasinya sebagai <b>PESERTA</b> pada kegiatan Pelatihan <b><?php echo htmlspecialchars($cert['nama_pelatihan']); ?></b><br>
                Pada tanggal <b><?php echo formatIndoDateRange($cert['tgl_mulai'], $cert['tgl_selesai']); ?></b><br>
                Di <b><?php echo htmlspecialchars($cert['lokasi']); ?></b>
            </div>

            <!-- Tanggal Terbit (Diatas Tanda Tangan) -->
            <div class="signature-date">
                Medan, <?php echo formatIndoDate($final_issue_date); ?>
            </div>

            <!-- Jabatan Penandatangan -->
            <div class="signature-title">
                Kepala Dinas Ketenagakerjaan
            </div>

            <!-- Nama & NIP Pejabat -->
            <?php if (!empty($cert['signature_image']) && file_exists('../uploads/signatures/' . $cert['signature_image'])): ?>
                <img src="<?php echo base_url('uploads/signatures/' . $cert['signature_image']); ?>" class="signature-img" alt="Tanda Tangan">
            <?php endif; ?>
            
            <div class="signature-name">
                <?php echo !empty($cert['nama_pejabat_sertifikat']) ? htmlspecialchars($cert['nama_pejabat_sertifikat']) : "KUSUMAWATI, S.Sos, M.AP"; ?>
            </div>
            <div class="signature-nip">
                NIP. <?php echo !empty($cert['nip_pejabat_sertifikat']) ? htmlspecialchars($cert['nip_pejabat_sertifikat']) : "19681024 198903 2 001"; ?>
            </div>
        </div>
    </div>


    <div style="position: fixed; top: 20px; right: 20px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; background: #121D58; color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
            <i class="bi bi-printer"></i> Cetak Sekarang
        </button>
        <a href="dashboard.php" style="display: block; text-align: center; margin-top: 10px; color: #333; text-decoration: none; background: #eee; padding: 5px; border-radius: 4px; font-size: 14px;">Kembali ke Dashboard</a>
    </div>

</body>
</html>


