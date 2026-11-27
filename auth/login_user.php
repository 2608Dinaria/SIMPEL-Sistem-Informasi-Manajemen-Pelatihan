<?php
require_once '../config/config.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: " . base_url('admin/dashboard.php'));
    } else {
        header("Location: " . base_url('user/dashboard.php'));
    }
    exit;
}

$error = '';
$registered = false;

if (isset($_SESSION['registered'])) {
    $registered = true;
    unset($_SESSION['registered']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, nama_lengkap, password, role FROM users WHERE email = ? AND role = 'user'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            
            // Set role preference cookie to 'user'
            setcookie('SIMPEL_VIEW_SCOPE', 'user', time() + 3600, '/');
            
            // Flag untuk trigger popup di client-side
            $login_success = true;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan atau belum terdaftar!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peserta - SIMPEL</title>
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
            background: white;
            border-radius: 15px;
            overflow: hidden;
            display: flex;
            width: 100%;
            max-width: 1100px; /* Diperbesar dari 900px */
            min-height: 600px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .auth-left {
            flex: 0.8; /* Mengecilkan porsi form sedikit */
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .auth-right {
            flex: 1.2; /* Memperbesar porsi gambar agar tidak terpotong */
            background: linear-gradient(rgba(18, 29, 88, 0.75), rgba(10, 15, 45, 0.85)), 
                        url('<?php echo base_url('img/kantor.jpg'); ?>');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 60px 40px;
            color: white;
        }
        .auth-logo { color: #121D58; text-align: center; margin-bottom: 2rem; }
        /* Button colors handled by custom.css */
        .text-primary-custom {
            color: #121D58 !important;
        }
        .main-logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }
        .main-logo-container img {
            height: 60px;
            margin-right: 15px;
        }
        @media (max-width: 768px) {
            .auth-right { display: none; }
            .auth-box { max-width: 450px; }
        }
    </style>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="auth-container">
    <div>
        <div class="main-logo-container text-center">
            <img src="<?php echo base_url('img/logo simpel.png'); ?>" alt="Logo Disnaker" style="height: 60px;" class="me-3">
            <h1 class="logo-brand mb-0" style="font-size: 3.5rem;">SIMPEL<span class="logo-dot">.</span></h1>
        </div>
        <div class="auth-box">
            <div class="auth-left">
            <div class="auth-logo">
                <i class="bi bi-person-circle display-1"></i>
                <h3 class="mt-3">Login Peserta</h3>
                <p class="text-muted">Masuk untuk mendaftar pelatihan</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="text-end mb-3">
                    <a href="forgot_password.php" class="text-primary-custom text-decoration-none">
                        <i class="bi bi-question-circle"></i> Lupa Password?
                    </a>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-custom">Masuk</button>
                </div>
            </form>
            
            <div class="text-center mt-3">
                <p>Belum punya akun? <a href="register.php" class="text-primary-custom fw-bold">Daftar disini</a></p>
            </div>
        </div>
        <div class="auth-right text-center">
            <p class="lead fw-bold">Sistem Informasi Manajemen Pelatihan</p>
            <hr class="bg-white">
            <p>Tingkatkan kompetensi Anda melalui program pelatihan berkualitas bersama Dinas Ketenagakerjaan Kota Medan.</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePassword').addEventListener('click', function (e) {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });

    // Success Popups
    <?php if ($registered): ?>
        Swal.fire({
            icon: 'success',
            title: 'Registrasi Berhasil!',
            text: 'Silakan login dengan akun Anda.',
            confirmButtonColor: '#121D58'
        });
    <?php endif; ?>

    <?php if (isset($login_success)): ?>
        Swal.fire({
            icon: 'success',
            title: 'Selamat Datang!',
            text: 'Login berhasil, mengalihkan ke dashboard...',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: () => {
                Swal.showLoading()
            }
        }).then(() => {
            window.location.href = '<?php echo base_url('user/dashboard.php'); ?>';
        });
    <?php endif; ?>
</script>
</body>
</html>
