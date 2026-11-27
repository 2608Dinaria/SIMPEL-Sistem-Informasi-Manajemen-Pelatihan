<?php
// Konfigurasi Database
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password kosong
$db   = 'simpel_db';

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Konfigurasi Base URL (sesuaikan dengan nama folder di htdocs)
// Jika folder project bernama 'simpel', maka:
$base_url = 'http://localhost/simpel/';

function base_url($path = '') {
    global $base_url;
    return $base_url . $path;
}

// Start Session
if (session_status() == PHP_SESSION_NONE) {
    // Pisahkan sesi Admin dan User agar bisa login bersamaan di browser yang sama
    $request_uri = $_SERVER['REQUEST_URI'];
    
    // Cek apakah sedang mengakses halaman admin (folder /admin/ atau file login/logout admin)
    if (stripos($request_uri, '/admin/') !== false || 
        stripos($request_uri, 'login_admin.php') !== false || 
        stripos($request_uri, 'logout_admin.php') !== false ||
        isset($_GET['adm'])) {
        
        session_name('SIMPEL_ADMIN_SESSION');
        
    } elseif (stripos($request_uri, '/user/') !== false) {
        // Cek halaman user (folder /user/) - HARUS User Session
        session_name('SIMPEL_USER_SESSION');
        
    } else {
        // 1. Cek opsi role dari URL (misal: ?role=admin)
        $role_param = isset($_GET['role']) ? $_GET['role'] : '';

        // 2. Tentukan sesi berdasarkan halaman khusus
        if (stripos($request_uri, 'login_user.php') !== false || 
            stripos($request_uri, 'register.php') !== false ||
            stripos($request_uri, 'forgot_password.php') !== false) {
            
            session_name('SIMPEL_USER_SESSION');
            
        } else {
            // 3. Halaman Public (Index, Pelatihan, dll)
            if ($role_param === 'admin' && isset($_COOKIE['SIMPEL_ADMIN_SESSION'])) {
                session_name('SIMPEL_ADMIN_SESSION');
            } else {
                session_name('SIMPEL_USER_SESSION');
            }
        }
    }
    
    session_start();
}

// Email Configuration (Gmail SMTP)
// PENTING: Untuk menggunakan Gmail, Anda harus:
// 1. Aktifkan 2-Step Verification di akun Gmail
// 2. Generate App Password di https://myaccount.google.com/apppasswords
// 3. Gunakan App Password tersebut, BUKAN password Gmail biasa

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-gmail-app-password');
define('SMTP_FROM_EMAIL', 'your-email@gmail.com');
define('SMTP_FROM_NAME', 'SIMPEL - Sistem Pelatihan');

// App URL (untuk link di email)
define('APP_URL', $base_url);

/**
 * Fungsi untuk memformat tanggal ke format Indonesia
 */
function formatIndoDate($date) {
    if (!$date || $date == '0000-00-00' || $date == '0000-00-00 00:00:00') return '-';
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $dt = strtotime($date);
    if (!$dt) return '-';
    $day = date('d', $dt);
    $month = (int)date('m', $dt);
    $year = date('Y', $dt);
    return "$day " . $months[$month] . " $year";
}

/**
 * Fungsi untuk memformat range tanggal ke format Indonesia yang ringkas
 */
function formatIndoDateRange($start, $end) {
    if (!$start || $start == '0000-00-00' || !$end || $end == '0000-00-00') {
        if ($start && $start != '0000-00-00') return formatIndoDate($start);
        if ($end && $end != '0000-00-00') return formatIndoDate($end);
        return '-';
    }
    
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $start_dt = strtotime($start);
    $end_dt = strtotime($end);
    
    if (!$start_dt || !$end_dt) return '-';
    
    $start_day = date('d', $start_dt);
    $start_month = (int)date('m', $start_dt);
    $start_year = date('Y', $start_dt);
    
    $end_day = date('d', $end_dt);
    $end_month = (int)date('m', $end_dt);
    $end_year = date('Y', $end_dt);
    
    if ($start_year == $end_year) {
        if ($start_month == $end_month) {
            return "$start_day - $end_day " . $months[$start_month] . " $start_year";
        } else {
            return "$start_day " . $months[$start_month] . " - $end_day " . $months[$end_month] . " $start_year";
        }
    } else {
        return "$start_day " . $months[$start_month] . " $start_year - $end_day " . $months[$end_month] . " $end_year";
    }
}
?>
