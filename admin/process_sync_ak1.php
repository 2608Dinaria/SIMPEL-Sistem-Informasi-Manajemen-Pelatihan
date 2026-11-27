<?php
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    
    if (($handle = fopen($file, "r")) !== FALSE) {
        $header = fgetcsv($handle, 1000, ","); // Skip header
        
        $count_success = 0;
        $count_error = 0;
        
        // Prepare statement for UPSERT (MySQL specific)
        $stmt = $conn->prepare("INSERT INTO ak1_reference (nik, no_ak1, status_ak1, ak1_berlaku_sampai) 
                                VALUES (?, ?, ?, ?) 
                                ON DUPLICATE KEY UPDATE 
                                no_ak1 = VALUES(no_ak1), 
                                status_ak1 = VALUES(status_ak1), 
                                ak1_berlaku_sampai = VALUES(ak1_berlaku_sampai)");
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if (count($data) >= 4) {
                $nik = trim($data[0]);
                $no_ak1 = trim($data[1]);
                $status = strtolower(trim($data[2]));
                $expiry = trim($data[3]);
                
                // Simple validation
                if (strlen($nik) == 16 && !empty($no_ak1)) {
                    $stmt->bind_param("ssss", $nik, $no_ak1, $status, $expiry);
                    if ($stmt->execute()) {
                        $count_success++;
                    } else {
                        $count_error++;
                    }
                } else {
                    $count_error++;
                }
            }
        }
        fclose($handle);
        
        $_SESSION['sync_success'] = "Sinkronisasi selesai. Berhasil: $count_success data. Gagal/Format salah: $count_error data.";
    } else {
        $_SESSION['sync_error'] = "Gagal membuka file CSV.";
    }
}

header("Location: sync_ak1.php");
exit;
