<?php
// Pastikan config sudah dipanggil di file induk sebelum include header ini
// atau bisa kita panggil lagi dengan include_once untuk aman
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'SIMPEL - Disnaker'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <!-- Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&family=Montserrat:wght@900&display=swap" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo base_url('public/index.php'); ?>">
            <img src="<?php echo base_url('img/logo simpel.png'); ?>" alt="Logo" class="d-inline-block align-text-top me-2" style="height: 40px; width: auto;">
            <span class="logo-brand fs-4 me-1">SIMPEL<span class="logo-dot">.</span></span>
            <span class="fw-bold text-primary">DISNAKER</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$page_home = ($current_page == 'index.php' || $current_page == '');
$page_pelatihan = ($current_page == 'pelatihan.php'); 
$page_tentang = ($current_page == 'tentang.php');
$page_login = ($current_page == 'login_user.php');
$page_register = ($current_page == 'register.php');

// Helper untuk menjaga parameter role admin saat navigasi
$role_param = '';
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $role_param = '?role=admin';
}
?>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?php echo $page_home ? 'text-primary active' : 'text-secondary'; ?>" href="<?php echo base_url('public/index.php' . $role_param); ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?php echo $page_pelatihan ? 'text-primary active' : 'text-secondary'; ?>" href="<?php echo base_url('public/pelatihan.php' . $role_param); ?>">Pelatihan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold <?php echo $page_tentang ? 'text-primary active' : 'text-secondary'; ?>" href="<?php echo base_url('public/tentang.php' . $role_param); ?>">Tentang</a>
                </li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link fw-semibold text-primary" href="<?php echo base_url('admin/dashboard.php'); ?>">Dashboard Admin</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link fw-semibold text-primary" href="<?php echo base_url('user/dashboard.php'); ?>">Dashboard Saya</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="btn btn-danger btn-sm text-white px-3 ms-2 rounded-pill mt-1" href="<?php echo base_url('auth/logout.php'); ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold <?php echo $page_login ? 'text-primary active' : 'text-secondary'; ?>" href="<?php echo base_url('auth/login_user.php'); ?>">Masuk</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary text-white btn-sm px-4 fw-bold rounded-pill shadow-sm mt-1" href="<?php echo base_url('auth/register.php'); ?>">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Content Wrapper -->
<main class="flex-grow-1">
