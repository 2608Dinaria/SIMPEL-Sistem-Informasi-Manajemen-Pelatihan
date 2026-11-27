<?php
// Import PHPMailer classes at the top of file
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Send Email using PHPMailer with Gmail SMTP
 * 
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $message Email body (HTML)
 * @return bool Success status
 */
function send_email($to, $subject, $message) {
    require_once __DIR__ . '/../config/config.php';
    require_once __DIR__ . '/../vendor/autoload.php';
    
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->CharSet = 'UTF-8';
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email Error: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Get password reset email template
 */
function get_reset_password_email($reset_link, $user_name = 'Pengguna') {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #198754 0%, #20c997 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
            .button { display: inline-block; background: #198754; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; font-weight: bold; }
            .footer { text-align: center; margin-top: 20px; color: #6c757d; font-size: 12px; }
            .warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🔐 Reset Password</h1>
                <p>SIMPEL - Sistem Pelatihan</p>
            </div>
            <div class="content">
                <p>Halo <strong>' . htmlspecialchars($user_name) . '</strong>,</p>
                
                <p>Kami menerima permintaan untuk mereset password akun Anda. Klik tombol di bawah ini untuk membuat password baru:</p>
                
                <div style="text-align: center;">
                    <a href="' . $reset_link . '" class="button">Reset Password Saya</a>
                </div>
                
                <p>Atau copy dan paste link berikut ke browser Anda:</p>
                <p style="background: white; padding: 10px; border-radius: 5px; word-break: break-all;">
                    <a href="' . $reset_link . '">' . $reset_link . '</a>
                </p>
                
                <div class="warning">
                    <strong>⚠️ Penting:</strong>
                    <ul>
                        <li>Link ini akan <strong>kadaluarsa dalam 1 jam</strong></li>
                        <li>Jika Anda tidak meminta reset password, abaikan email ini</li>
                        <li>Jangan bagikan link ini kepada siapapun</li>
                    </ul>
                </div>
                
                <p>Terima kasih,<br>
                <strong>Tim SIMPEL</strong></p>
            </div>
            <div class="footer">
                <p>Email ini dikirim otomatis, mohon tidak membalas email ini.</p>
                <p>&copy; ' . date('Y') . ' SIMPEL - Sistem Informasi Manajemen Pelatihan</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    return $html;
}
?>
