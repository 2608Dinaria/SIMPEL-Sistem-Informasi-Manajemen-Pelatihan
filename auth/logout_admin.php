<?php
require_once '../config/config.php';

// Config sudah otomatis mendeteksi 'logout_admin.php' dan memilih SIMPEL_ADMIN_SESSION
// Jadi session_destroy() di sini akan menghancurkan sesi admin

// Hapus semua variabel sesi
session_unset();

// Hapus cookie sesi jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hapus cookie preferensi role (reset ke default)
setcookie('SIMPEL_VIEW_SCOPE', '', time() - 3600, '/');

// Hancurkan sesi
session_destroy();

header("Location: login_admin.php");
exit;
?>
