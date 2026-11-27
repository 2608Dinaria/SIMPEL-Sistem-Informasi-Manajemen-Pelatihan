<?php
require_once '../config/config.php';

// Check if user is logged in as admin
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header("Location: " . base_url('admin/dashboard.php'));
    exit;
} else {
    // Redirect to Admin Login
    header("Location: " . base_url('auth/login_admin.php'));
    exit;
}
?>
