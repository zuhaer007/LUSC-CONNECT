<?php
session_start();
require 'database.php';


$user_id = $_SESSION['user_id'] ?? null;
$reset_email = $_SESSION['reset_email'] ?? null;

if (!$user_id && !$reset_email) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['newPassword'];
    $confirm_password = $_POST['confirmPassword'];

    // Validation (Mirrors your JS validation)
    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (!preg_match('/^(?=.*\d)(?=.*[a-zA-Z]).{8,}$/', $new_password)) {
        $error = "Password must be at least 8 characters and contain at least one letter and one number.";
    } else {
        // Hash the new password
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        try {
            if ($user_id) {
                // Context 1: User changing password from their Profile
                $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $stmt->execute([$password_hash, $user_id]);
                $success = "Password successfully updated! You can now <a href='profile.php' class='alert-link'>return to your profile</a>.";
            } elseif ($reset_email) {
                // Context 2: User changing password via Forgot Password flow
                $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
                $stmt->execute([$password_hash, $reset_email]);
                unset($_SESSION['reset_email']); // Destroy the reset session for security
                $success = "Password successfully reset! You can now <a href='login.php' class='alert-link'>login with your new password</a>.";
            }
        } catch (PDOException $e) {
            $error = "Something went wrong updating your password.";
        }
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
                            <img src="img/changepassBG.jpg"
                                alt="Reset Password Banner"
                                class="w-100 h-100 object-fit-cover position-absolute top-0 start-0"
                                style="filter: brightness(0.6);">
                            <div
                                class="position-relative z-1 h-100 d-flex flex-column justify-content-center align-items-center text-white p-5 text-center">
                                <div class="bg-white text-secondary rounded-circle d-flex align-items-center justify-content-center mb-4 shadow"
                                    style="width: 80px; height: 80px;">
                                    <i class="fas fa-key fa-3x"></i>
                                </div>
                                <h2 class="fw-bold mb-3">Create New Password</h2>
                                <p class="lead mb-0">Your new password must be different from previously used
                                    passwords.</p>
                            </div>
                        </div>

                        <div class="col-md-6 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black">

                                <h4 class="fw-bold mb-4 text-primary text-center">Reset Password</h4>

                                <?php if ($error): ?>
                                    <div class="alert alert-danger py-2 small"><i
                                            class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?></div>
                                <?php endif; ?>

                                <?php if ($success): ?>
                                    <div class="alert alert-success py-3"><i
                                            class="fas fa-check-circle me-2"></i><?php echo $success; ?></div>
                                <?php else: ?>
                                    <form method="POST" action="change-password.php">
                                        <div class="mb-4">
                                            <label class="form-label fw-semibold small text-primary" for="newPassword">New
                                                Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="fas fa-lock"></i></span>
                                                <input type="password" id="newPassword" name="newPassword"
                                                    class="form-control custom-input border-start-0 border-end-0 ps-0 reset-pw-field"
                                                    placeholder="Must be at least 8 characters" required />
                                                <span
                                                    class="input-group-text bg-light border-start-0 text-muted cursor-pointer toggle-reset-pw">
                                                    <i class="far fa-eye toggle-reset-icon"></i>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label fw-semibold small text-primary"
                                                for="confirmPassword">Confirm Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="fas fa-check-circle"></i></span>
                                                <input type="password" id="confirmPassword" name="confirmPassword"
                                                    class="form-control custom-input border-start-0 border-end-0 ps-0 reset-pw-field"
                                                    placeholder="Type your new password again" required />
                                                <span
                                                    class="input-group-text bg-light border-start-0 text-muted cursor-pointer toggle-reset-pw">
                                                    <i class="far fa-eye toggle-reset-icon"></i>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="pt-1 mb-4">
                                            <button class="btn btn-primary w-100 py-2 fw-bold" type="submit">Update
                                                Password</button>
                                        </div>

                                        <?php if ($user_id): ?>
                                            <div class="text-center mt-3">
                                                <a href="profile.php" class="text-muted small text-decoration-none">Cancel and
                                                    return to Profile</a>
                                            </div>
                                        <?php endif; ?>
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