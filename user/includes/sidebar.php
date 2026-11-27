<?php
$current_page = basename($_SERVER['PHP_SELF']);
$user_id = $_SESSION['user_id'];
$user_sidebar_data = $conn->query("SELECT foto FROM users WHERE id = $user_id")->fetch_assoc();
$user_photo = $user_sidebar_data['foto'] ?? 'default.png';
?>
<div class="d-flex flex-column flex-shrink-0 p-3 text-white user-sidebar" style="width: 280px; height: 100vh; overflow-y: auto;">
    <!-- Branding Section (Personalized for User) -->
    <div class="d-flex align-items-center mb-4 px-2 mt-3">
        <div class="me-3">
            <?php if (!empty($user_sidebar_data['foto']) && file_exists('../img/' . $user_sidebar_data['foto'])): ?>
                <img src="../img/<?php echo $user_sidebar_data['foto']; ?>" alt="Profile" class="rounded-circle shadow-sm" style="height: 52px; width: 52px; object-fit: cover; border: 2px solid rgba(255,255,255,0.2);">
            <?php else: ?>
                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="height: 52px; width: 52px; border: 2px solid rgba(255,255,255,0.2);">
                    <i class="bi bi-person-fill text-white fs-3"></i>
                </div>
            <?php endif; ?>
        </div>
        <div>
            <div class="fs-4 fw-bold lh-1 text-white shadow-sm" style="letter-spacing: 1.5px;">SIMPEL</div>
            <div class="fw-bold text-info mt-1" style="font-size: 0.65rem; letter-spacing: 0.8px; text-transform: uppercase;">Area Peserta</div>
        </div>
    </div>
    
    <div class="sidebar-heading text-white-50 small fw-bold px-3 mb-2" style="letter-spacing: 1px; text-transform: uppercase; font-size: 0.7rem; opacity: 0.8;">UTAMA</div>
    
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-1">
            <a href="dashboard.php" class="nav-link text-white <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        
        <div class="sidebar-heading text-white-50 small fw-bold px-3 mt-4 mb-2" style="letter-spacing: 1px; text-transform: uppercase; font-size: 0.7rem; opacity: 0.8;">DATA PELATIHAN</div>
        
        <li>
            <a href="riwayat_pelatihan.php" class="nav-link text-white <?php echo ($current_page == 'riwayat_pelatihan.php') ? 'active' : ''; ?>">
                <i class="bi bi-clock-history me-2"></i> Riwayat Pelatihan
            </a>
        </li>
        <li>
            <a href="sertifikat_saya.php" class="nav-link text-white <?php echo ($current_page == 'sertifikat_saya.php') ? 'active' : ''; ?>">
                <i class="bi bi-award me-2"></i> Sertifikat Saya
            </a>
        </li>

        <div class="sidebar-heading text-white-50 small fw-bold px-3 mt-4 mb-2" style="letter-spacing: 1px; text-transform: uppercase; font-size: 0.7rem; opacity: 0.8;">PENGATURAN</div>
        
        <li>
            <a href="profil.php" class="nav-link text-white <?php echo ($current_page == 'profil.php') ? 'active' : ''; ?>">
                <i class="bi bi-person-gear me-2"></i> Profil Saya
            </a>
        </li>
    </ul>
    
    <hr class="opacity-25 my-4">
    
    <!-- User Profile Section -->
    <div class="dropdown mt-2">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 36px; height: 36px; border: 2px solid rgba(255,255,255,0.4);">
                <i class="bi bi-person-fill text-white"></i>
            </div>
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate" style="max-width: 150px;"><?php echo isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Peserta'; ?></div>
                <div class="small text-white-50" style="font-size: 0.7rem;">Peserta</div>
            </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow-lg border-0" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item py-2" href="profil.php"><i class="bi bi-person me-2"></i> Profil</a></li>
            <li><a class="dropdown-item py-2" href="../public/index.php?role=user"><i class="bi bi-globe me-2"></i> Lihat Website</a></li>
            <li><hr class="dropdown-divider opacity-25"></li>
            <li><a class="dropdown-item py-2 text-danger fw-bold" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Sign out</a></li>
        </ul>
    </div>
</div>
