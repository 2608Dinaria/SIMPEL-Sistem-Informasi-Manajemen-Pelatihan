<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="d-flex flex-column flex-shrink-0 p-3 text-white admin-sidebar" style="width: 280px; height: 100vh; overflow-y: auto;">
    <!-- Branding Section -->
    <div class="d-flex align-items-center mb-4 px-2 mt-3">
        <img src="../img/disnaker.png" alt="Logo" class="me-3" style="height: 52px; width: auto;">
        <div>
            <div class="fs-4 fw-bold lh-1 text-white shadow-sm" style="letter-spacing: 1.5px;">SIMPEL</div>
            <div class="fw-bold text-info mt-1" style="font-size: 0.65rem; letter-spacing: 0.8px; text-transform: uppercase;">Disnaker Medan</div>
        </div>
    </div>
    
    <div class="sidebar-heading">UTAMA</div>
    
    <ul class="nav nav-pills flex-column mb-auto mt-2">
        <!-- Dashboard Section -->
        <li class="nav-item mb-1">
            <a href="dashboard.php" class="nav-link text-white <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        
        <div class="sidebar-heading">MANAJEMEN DATA</div>
        
        <li>
            <a href="pelatihan.php" class="nav-link text-white <?php echo ($current_page == 'pelatihan.php') ? 'active' : ''; ?>">
                <i class="bi bi-briefcase me-2"></i> Pelatihan
            </a>
        </li>
        <li>
            <a href="peserta.php" class="nav-link text-white <?php echo ($current_page == 'peserta.php') ? 'active' : ''; ?>">
                <i class="bi bi-people me-2"></i> Verifikasi Peserta
            </a>
        </li>
        <li>
            <a href="users_ak1.php" class="nav-link text-white <?php echo ($current_page == 'users_ak1.php') ? 'active' : ''; ?>">
                <i class="bi bi-card-checklist me-2"></i> Data AK 1
            </a>
        </li>
        <li>
            <a href="sync_ak1.php" class="nav-link text-white <?php echo ($current_page == 'sync_ak1.php') ? 'active' : ''; ?>">
                <i class="bi bi-arrow-repeat me-2"></i> Sinkronisasi
            </a>
        </li>
        
        <div class="sidebar-heading">OUTPUT & LAPORAN</div>
        
        <li>
            <a href="sertifikat.php" class="nav-link text-white <?php echo ($current_page == 'sertifikat.php') ? 'active' : ''; ?>">
                <i class="bi bi-award me-2"></i> Sertifikat
            </a>
        </li>
        <li>
            <a href="laporan.php" class="nav-link text-white <?php echo ($current_page == 'laporan.php') ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan
            </a>
        </li>
    </ul>
    
    <hr class="opacity-25 my-4">
    
    <!-- User Profile Section -->
    <div class="dropdown mt-3">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 36px; height: 36px; border: 2px solid rgba(255,255,255,0.4);">
                <i class="bi bi-person-fill text-white"></i>
            </div>
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate" style="max-width: 150px;"><?php echo isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Admin'; ?></div>
                <div class="small text-white-50" style="font-size: 0.7rem;">Administrator</div>
            </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow-lg border-0" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item py-2" href="../public/index.php?role=admin"><i class="bi bi-globe me-2"></i> Lihat Website</a></li>
            <li><hr class="dropdown-divider opacity-25"></li>
            <li><a class="dropdown-item py-2 text-danger fw-bold" href="../auth/logout_admin.php"><i class="bi bi-box-arrow-right me-2"></i> Sign out</a></li>
        </ul>
    </div>
</div>
