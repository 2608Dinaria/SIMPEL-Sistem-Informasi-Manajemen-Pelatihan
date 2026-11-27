<?php
require_once '../config/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic Info
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    
    // Expanded Info
    $nama_depan = mysqli_real_escape_string($conn, $_POST['nama_depan']);
    $nama_belakang = mysqli_real_escape_string($conn, $_POST['nama_belakang']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $agama = mysqli_real_escape_string($conn, $_POST['agama']);
    $status_perkawinan = mysqli_real_escape_string($conn, $_POST['status_perkawinan']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $provinsi = mysqli_real_escape_string($conn, $_POST['provinsi']);
    $kab_kota = mysqli_real_escape_string($conn, $_POST['kab_kota']);
    $alamat_lengkap = mysqli_real_escape_string($conn, $_POST['alamat_lengkap']);
    
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Validation
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Email sudah digunakan oleh pengguna lain.";
        header("Location: profil.php");
        exit;
    }

    // 2. Handle Profile Picture (Display only)
    $foto_update_sql = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_name = "profile_" . $user_id . "_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], "../img/" . $new_name)) {
                $old_data = $conn->query("SELECT foto FROM users WHERE id = $user_id")->fetch_assoc();
                if ($old_data['foto'] !== 'default.png' && file_exists("../img/" . $old_data['foto'])) {
                    @unlink("../img/" . $old_data['foto']);
                }
                $foto_update_sql = ", foto = '$new_name'";
            }
        }
    }

    // 3. Handle Document Vault (Permanent Docs)
    $doc_vault_sql = "";
    $docs_dir = "../uploads/berkas/";
    if (!is_dir($docs_dir)) mkdir($docs_dir, 0777, true);

    $doc_fields = ['pas_foto_dok', 'scan_ktp_dok', 'scan_ijazah_dok'];
    foreach ($doc_fields as $field) {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
            $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $new_doc_name = $field . "_" . $user_id . "_" . time() . "." . $ext;
                if (move_uploaded_file($_FILES[$field]['tmp_name'], $docs_dir . $new_doc_name)) {
                    // Delete old doc
                    $old_doc = $conn->query("SELECT $field FROM users WHERE id = $user_id")->fetch_assoc();
                    if ($old_doc[$field] && file_exists($docs_dir . $old_doc[$field])) {
                        @unlink($docs_dir . $old_doc[$field]);
                    }
                    $doc_vault_sql .= ", $field = '$new_doc_name'";
                }
            }
        }
    }

    // 4. Handle Password Update
    $pass_update_sql = "";
    if (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $_SESSION['error'] = "Konfirmasi password tidak cocok.";
            header("Location: profil.php");
            exit;
        }
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $pass_update_sql = ", password = '$hashed'";
    }

    // 5. Update Database
    $sql = "UPDATE users SET 
            nama_lengkap = '$nama', 
            nama_depan = '$nama_depan',
            nama_belakang = '$nama_belakang',
            email = '$email', 
            no_hp = '$no_hp',
            tempat_lahir = '$tempat_lahir',
            tanggal_lahir = " . ($tanggal_lahir ? "'$tanggal_lahir'" : "NULL") . ",
            agama = '$agama',
            status_perkawinan = '$status_perkawinan',
            jenis_kelamin = '$jenis_kelamin',
            provinsi = '$provinsi',
            kab_kota = '$kab_kota',
            alamat_lengkap = '$alamat_lengkap'
            $foto_update_sql $doc_vault_sql $pass_update_sql 
            WHERE id = $user_id";
    
    if ($conn->query($sql)) {
        $_SESSION['nama_lengkap'] = $nama;
        $_SESSION['success'] = "Profil dan Brangkas Dokumen berhasil diperbarui.";
    } else {
        $_SESSION['error'] = "Terjadi kesalahan: " . $conn->error;
    }

    header("Location: profil.php");
    exit;
}
