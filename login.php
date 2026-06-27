<?php
session_start();
require 'database.php';

// Redirect to profile if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'admin') {
        header("Location: admindashboard.php");
    } else {
        header("Location: profile.php");
    }
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, user_type, full_name, profile_photo, password_hash, status FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {

            if ($user['status'] === 'active') {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['profile_photo'] = $user['profile_photo'];

                if ($user['user_type'] === 'admin') {
                    header("Location: admindashboard.php");
                } else {
                    header("Location: profile.php");
                }
                exit();

            } elseif ($user['status'] === 'pending_approval') {
                $error = "Your account is currently awaiting admin approval. Please check back later.";
            } elseif ($user['status'] === 'banned') {
                $error = "Your account has been banned. Please contact support.";
            } elseif ($user['status'] === 'unverified') {
                $_SESSION['verify_email'] = $email;
                header("Location: verify-otp.php");
                exit();
            }
        } else {
            $error = "Invalid email or password.";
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
                            <img src="img/loginBG.jpg"
                                alt="Login Banner" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
                            <div class="header-overlay"></div>
                            <div
                                class="position-relative z-1 h-100 d-flex flex-column justify-content-center align-items-center text-white p-5 text-center">
                                <h2 class="fw-bold mb-3">Welcome Back!</h2>
                                <p class="lead mb-0">Log in to access your dashboard, register for events, and
                                    connect with the community.</p>
                            </div>
                        </div>

                        <div class="col-md-6 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black">

                                <div class="d-flex align-items-center mb-4 pb-1">
                                    <img src="img/logo.png" alt="LUSC Logo" style="height: 45px;" class="me-2">
                                    <span class="h4 fw-bold mb-0 text-primary">LUSC Portal</span>
                                </div>

                                <h5 class="fw-normal mb-3 pb-3 text-muted" style="letter-spacing: 1px;">Sign into
                                    your account</h5>

                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger py-2 small fw-bold">
                                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                                    </div>
                                <?php endif; ?>

                                <form id="loginForm" method="POST" action="login.php">
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold small text-primary" for="loginEmail">Email
                                            address</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                    class="fas fa-envelope"></i></span>
                                            <input type="email" id="loginEmail" name="email"
                                                class="form-control custom-input border-start-0 ps-0"
                                                placeholder="name@example.com" required
                                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" />
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-label fw-semibold small text-primary mb-0"
                                                for="loginPassword">Password</label>
                                            <a href="forgot-password.php"
                                                class="small text-secondary fw-semibold text-decoration-none hover-primary">Forgot
                                                password?</a>
                                        </div>
                                        <div class="input-group mt-2">
                                            <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                    class="fas fa-lock"></i></span>
                                            <input type="password" id="loginPassword" name="password"
                                                class="form-control custom-input border-start-0 border-end-0 ps-0"
                                                placeholder="••••••••" required />
                                            <span
                                                class="input-group-text bg-light border-start-0 text-muted cursor-pointer"
                                                id="togglePassword">
                                                <i class="far fa-eye" id="toggleIcon"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mb-4 form-check">
                                        <input type="checkbox" class="form-check-input" id="rememberMe"
                                            name="remember_me">
                                        <label class="form-check-label small text-muted" for="rememberMe">Remember
                                            me for 30 days</label>
                                    </div>

                                    <div class="pt-1 mb-4">
                                        <button class="btn btn-primary w-100 py-2 fw-bold" type="submit">Login</button>
                                    </div>

                                    <p class="mb-5 pb-lg-2 text-muted text-center">Don't have an account? <a
                                            href="signup.php"
                                            class="text-secondary fw-bold text-decoration-none hover-primary">Sign
                                            up here</a></p>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>