<?php
require_once '../config/config.php';
require_once '../includes/mailer.php';

if (isset($_SESSION['user_id'])) {
    header("Location: " . base_url('user/dashboard.php'));
    exit;
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = htmlspecialchars($_POST['email']);
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT id, nama_lengkap FROM users WHERE email = ? AND role = 'user'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Generate unique token
        $token = bin2hex(random_bytes(32));
        $token_hash = hash('sha256', $token);
        
        // Delete old tokens for this email
        $conn->query("DELETE FROM password_resets WHERE email = '$email'");
        
        // Insert new token
        $insert = $conn->prepare("INSERT INTO password_resets (email, token) VALUES (?, ?)");
        $insert->bind_param("ss", $email, $token_hash);
        
        if ($insert->execute()) {
            // Create reset link
            $reset_link = APP_URL . "auth/reset_password.php?token=" . $token;
            
            // Send email
            $email_subject = "Reset Password - SIMPEL";
            $email_body = get_reset_password_email($reset_link, $user['nama_lengkap']);
            
            if (send_email($email, $email_subject, $email_body)) {
                $message = "Link reset password telah dikirim ke email Anda. Silakan cek inbox atau folder spam.";
                $message_type = "success";
            } else {
                $message = "Gagal mengirim email. Silakan coba lagi atau hubungi administrator.";
                $message_type = "danger";
            }
        } else {
            $message = "Terjadi kesalahan sistem. Silakan coba lagi.";
            $message_type = "danger";
        }
    } else {
        // Don't reveal if email exists or not (security best practice)
        $message = "Jika email terdaftar, link reset password akan dikirim ke email Anda.";
        $message_type = "info";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <style>
        .auth-container {
            background: url('<?php echo base_url('img/background.png'); ?>') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-box {
            max-width: 450px;
            width: 100%;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .auth-logo { 
            color: #121D58; 
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-primary-custom {
            background-color: #121D58;
            border-color: #121D58;
            color: white;
        }
        .btn-primary-custom:hover {
            background-color: #0c143e;
        }
        .text-primary-custom {
            color: #121D58 !important;
        }
    </style>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-logo">
            <i class="bi bi-key-fill display-1"></i>
            <h3 class="mt-3">Lupa Password?</h3>
            <p class="text-muted">Masukkan email Anda untuk reset password</p>
        </div>

        <?php // Alerts replaced by SweetAlert2 ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label for="email" class="form-label fw-bold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required autofocus>
                </div>
                <small class="text-muted">Kami akan mengirim link reset password ke email ini</small>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-send"></i> Kirim Link Reset
                </button>
            </div>
        </form>
        
        <div class="text-center mt-4">
            <p class="mb-2">Ingat password Anda? <a href="login_user.php" class="text-primary-custom fw-bold">Login disini</a></p>
            <a href="<?php echo base_url(); ?>" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    <?php if ($message): ?>
    Swal.fire({
        icon: '<?php echo ($message_type == "danger") ? "error" : $message_type; ?>',
        title: '<?php echo ($message_type == "success") ? "Berhasil!" : "Informasi"; ?>',
        text: '<?php echo $message; ?>',
        confirmButtonColor: '#121D58'
    });
    <?php endif; ?>
</script>
</body>
</html>
