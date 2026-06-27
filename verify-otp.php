<?php
session_start();
require 'database.php';

// Redirect to signup if no email in session to verify
if (!isset($_SESSION['verify_email'])) {
    header("Location: signup.php");
    exit();
}

$email = $_SESSION['verify_email'];
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submitted_otp = trim($_POST['otp_code']);

    $stmt = $conn->prepare("SELECT id, user_type, otp_code, status, full_name, profile_photo FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $user['otp_code'] === $submitted_otp) {

        if (isset($_SESSION['is_password_reset']) && $_SESSION['is_password_reset'] === true) {

            // Clear OTP
            $update = $conn->prepare("UPDATE users SET otp_code = NULL WHERE email = ?");
            $update->execute([$email]);

            // Setup session for change-password.php
            unset($_SESSION['verify_email']);
            unset($_SESSION['is_password_reset']);
            $_SESSION['reset_email'] = $email;

            header("Location: change-password.php");
            exit();
        }
        else {
            if ($user['user_type'] === 'regular') {
                $update = $conn->prepare("UPDATE users SET status = 'active', otp_code = NULL WHERE email = ?");
                $update->execute([$email]);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['profile_photo'] = $user['profile_photo'];
                unset($_SESSION['verify_email']);

                header("Location: profile.php");
                exit();
            } else {
                $update = $conn->prepare("UPDATE users SET status = 'pending_approval', otp_code = NULL WHERE email = ?");
                $update->execute([$email]);

                $success = "Verification successful! Your account is now pending Admin Approval.";
                unset($_SESSION['verify_email']);
            }
        }
    } else {
        $error = "Invalid OTP code. Please try again.";
    }
}
?>

<?php include 'navbar.php'; ?>

<section class="section-padding min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12">
                <div class="card auth-card border-0 shadow-lg overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-6 d-none d-md-block position-relative auth-bg-img">
                            <img src="img/loginBG.jpg" alt="Verification Banner"
                                class="w-100 h-100 object-fit-cover position-absolute top-0 start-0"
                                style="filter: brightness(0.7);">
                            <div
                                class="position-relative z-1 h-100 d-flex flex-column justify-content-center align-items-center text-white p-5 text-center">
                                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center mb-4 shadow"
                                    style="width: 80px; height: 80px;"><i class="fas fa-shield-alt fa-3x"></i></div>
                                <h2 class="fw-bold mb-3">Secure Verification</h2>
                            </div>
                        </div>

                        <div class="col-md-6 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black w-100 text-center">

                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>

                                <?php if ($success): ?>
                                    <div class="alert alert-success">
                                        <h5 class="fw-bold"><i class="fas fa-check-circle me-2"></i>Success!</h5>
                                        <?php echo $success; ?>
                                        <div class="mt-4"><a href="login.php" class="btn btn-outline-primary w-100">Go to
                                                Login Page</a></div>
                                    </div>
                                <?php else: ?>
                                    <div class="mb-4">
                                        <h3 class="fw-bold text-primary mb-2">Check Your Email</h3>
                                        <p class="text-muted small px-3">We've sent a 6-digit code to
                                            <b><?php echo htmlspecialchars($email); ?></b>
                                        </p>
                                    </div>

                                    <form method="POST" action="verify-otp.php" class="px-md-4">
                                        <div class="mb-4">
                                            <input type="text" name="otp_code"
                                                class="form-control custom-input otp-input border-primary shadow-sm"
                                                placeholder="------" maxlength="6" autocomplete="off" required />
                                        </div>
                                        <div class="pt-1 mb-4">
                                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Verify
                                                Code</button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>