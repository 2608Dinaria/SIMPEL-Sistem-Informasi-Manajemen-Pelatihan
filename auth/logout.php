<?php
require_once '../config/config.php';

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

// Hapus cookie preferensi role
setcookie('SIMPEL_VIEW_SCOPE', '', time() - 3600, '/');

// Hancurkan sesi
session_destroy();

// Redirect ke homepage
header("Location: " . base_url());
exit;
?>
