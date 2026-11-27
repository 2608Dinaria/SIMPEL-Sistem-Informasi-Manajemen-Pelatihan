<?php
require_once '../config/config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: " . base_url('user/dashboard.php'));
    exit;
}

$error = '';
$success = '';
$token = isset($_GET['token']) ? $_GET['token'] : '';
$token_valid = false;
$email = '';

// Validate token
if ($token) {
    $token_hash = hash('sha256', $token);
    
    // Check if token exists and not expired (1 hour)
    $stmt = $conn->prepare("SELECT email, created_at FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token_hash);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $reset = $result->fetch_assoc();
        $email = $reset['email'];
        
        // Check if token is expired (1 hour = 3600 seconds)
        $created_time = strtotime($reset['created_at']);
        $current_time = time();
        $time_diff = $current_time - $created_time;
        
        if ($time_diff <= 3600) {
            $token_valid = true;
        } else {
            $error = "Link reset password sudah kadaluarsa. Silakan request ulang.";
        }
    } else {
        $error = "Link reset password tidak valid atau sudah digunakan.";
    }
} else {
    $error = "Token tidak ditemukan.";
}

// Process password reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token_valid) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Update password
        $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->bind_param("ss", $hashed_password, $email);
        
        if ($update->execute()) {
            // Delete used token
            $token_hash = hash('sha256', $token);
            $conn->query("DELETE FROM password_resets WHERE token = '$token_hash'");
            
            $success = "Password berhasil diubah! Silakan login dengan password baru Anda.";
            $token_valid = false; // Prevent form from showing
        } else {
            $error = "Gagal mengubah password. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SIMPEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <style>
        .auth-container {
            background: url('<?php echo base_url('img/background.png'); ?>') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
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
            <i class="bi bi-shield-lock-fill display-1"></i>
            <h3 class="mt-3">Reset Password</h3>
            <p class="text-muted">Masukkan password baru Anda</p>
        </div>

        <?php // Alerts replaced by SweetAlert2 ?>

        <?php if ($token_valid && !$success): ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="password" class="form-label fw-bold">Password Baru <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label for="confirm_password" class="form-label fw-bold">Konfirmasi Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi password baru" required minlength="6">
                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-check-circle"></i> Ubah Password
                </button>
            </div>
        </form>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="<?php echo base_url(); ?>" class="text-decoration-none text-muted">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function setupToggle(buttonId, inputId) {
        const button = document.getElementById(buttonId);
        if (button) {
            button.addEventListener('click', function (e) {
                const input = document.getElementById(inputId);
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });
        }
    }

    setupToggle('togglePassword', 'password');
    setupToggle('toggleConfirmPassword', 'confirm_password');

    <?php if ($error): ?>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '<?php echo $error; ?>',
        confirmButtonColor: '#121D58'
    });
    <?php endif; ?>

    <?php if ($success): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?php echo $success; ?>',
        confirmButtonColor: '#121D58'
    }).then(() => {
        window.location.href = 'login_user.php';
    });
    <?php endif; ?>
</script>
</body>
</html>
