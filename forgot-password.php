<?php
session_start();
require 'database.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/PHPMailer/src/Exception.php';
require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Check if email exists
    $stmt = $conn->prepare("SELECT id, full_name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $otp_code = sprintf("%06d", mt_rand(1, 999999));
        
        // Save new OTP to database
        $update = $conn->prepare("UPDATE users SET otp_code = ? WHERE email = ?");
        $update->execute([$otp_code, $email]);

        // Send OTP Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'zuhaertanjim889@gmail.com'; 
            $mail->Password   = 'nvwwxsncwhojgivb';          
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->SMTPOptions = array('ssl' => array('verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true));

            $mail->setFrom('zuhaertanjim889@gmail.com', 'LUSC Admin');
            $mail->addAddress($email, $user['full_name']);
            $mail->isHTML(true);
            $mail->Subject = 'LUSC Password Reset OTP';
            $mail->Body    = "Hello {$user['full_name']},<br><br>You requested a password reset. Your verification code is: <b style='font-size: 20px; color: #DD282E;'>{$otp_code}</b><br><br>If you did not request this, please ignore this email.";

            $mail->send();
            
            // Set sessions and redirect
            $_SESSION['verify_email'] = $email;
            $_SESSION['is_password_reset'] = true; // Crucial flag for verify-otp.php
            
            header("Location: verify-otp.php");
            exit();
        } catch (Exception $e) {
            $error = "Email could not be sent. Error: {$mail->ErrorInfo}";
        }
    } else {
        $error = "If that email exists in our system, an OTP has been sent."; // Vague error for security
    }
}
?>

<?php include 'navbar.php'; ?>

<section class="section-padding min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <div class="bg-light text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-envelope-open-text fa-2x"></i>
                        </div>
                        <h4 class="fw-bold text-primary">Forgot Password</h4>
                        <p class="text-muted small">Enter your email address and we'll send you a 6-digit verification code to reset your password.</p>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-danger small py-2"><i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="forgot-password.php">
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-primary">Email Address</label>
                            <input type="email" name="email" class="form-control custom-input" placeholder="name@example.com" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Send OTP</button>
                    </form>
                    <div class="text-center mt-4">
                        <a href="login.php" class="text-secondary small fw-bold text-decoration-none hover-primary"><i class="fas fa-arrow-left me-1"></i> Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>