<?php
session_start();
require 'database.php';

require 'PHPMailer/PHPMailer/src/Exception.php';
require 'PHPMailer/PHPMailer/src/PHPMailer.php';
require 'PHPMailer/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_type = $_POST['user_type'] ?? '';
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT status FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingUser) {
        if ($existingUser['status'] === 'pending_approval') {
            $error = "Your account is currently awaiting admin approval.";
        } elseif ($existingUser['status'] === 'unverified') {

            $_SESSION['verify_email'] = $email;
            header("Location: verify-otp.php");
            exit();
        } else {
            $error = "An account with this email already exists.";
        }
    } else {
        $full_name = trim($_POST['full_name']);
        $password = $_POST['password'];
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $otp_code = sprintf("%06d", mt_rand(1, 999999));

        $profile_photo = null;
        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir))
                mkdir($upload_dir, 0777, true);
            $file_ext = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid('profile_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $destination)) {
                $profile_photo = $destination;
            }
        }

        $student_id = $_POST['student_id'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $batch = $_POST['batch'] ?? null;
        $section = $_POST['section'] ?? null;

        $designation = $_POST['designation'] ?? null;
        $committee_term = $_POST['committee_term'] ?? null;
        $whatsapp = $_POST['whatsapp'] ?? null;
        $facebook = $_POST['facebook'] ?? null;
        $linkedin = $_POST['linkedin'] ?? null;

        $payment_platform = $_POST['payment_platform'] ?? null;
        $transaction_id = $_POST['transaction_id'] ?? null;

        $sql = "INSERT INTO users (user_type, full_name, student_id, email, phone, batch, section, profile_photo, password_hash, designation, committee_term, whatsapp, facebook, linkedin, payment_platform, transaction_id, status, otp_code) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'unverified', ?)";

        $stmt = $conn->prepare($sql);
        $inserted = $stmt->execute([
            $user_type,
            $full_name,
            $student_id,
            $email,
            $phone,
            $batch,
            $section,
            $profile_photo,
            $password_hash,
            $designation,
            $committee_term,
            $whatsapp,
            $facebook,
            $linkedin,
            $payment_platform,
            $transaction_id,
            $otp_code
        ]);

        if ($inserted) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'zuhaertanjim889@gmail.com';
                $mail->Password = 'nvwwxsncwhojgivb';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                $mail->setFrom('zuhaertanjim889@gmail.com', 'LUSC Admin');
                $mail->addAddress($email, $full_name);
                $mail->isHTML(true);
                $mail->Subject = 'LUSC Account Verification OTP';
                $mail->Body = "Hello {$full_name},<br><br>Your verification code is: <b>{$otp_code}</b><br>Please enter this on the verification page to activate your account.";

                $mail->send();

                $_SESSION['verify_email'] = $email;
                header("Location: verify-otp.php");
                exit();
            } catch (Exception $e) {
                $error = "Registration successful but OTP email could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            $error = "Something went wrong during registration.";
        }
    }
}
?>

<?php include 'navbar.php'; ?>

<section class="section-padding min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-xl-11 col-lg-12">
                <div class="card auth-card border-0 shadow-lg overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-block position-relative auth-bg-img">
                            <img src="img/signupBG.jpg" alt="Signup Banner"
                                class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
                            <div class="header-overlay"></div>
                            <div
                                class="position-relative z-1 h-100 d-flex flex-column justify-content-center align-items-center text-white p-5 text-center">
                                <h2 class="fw-bold mb-3">Join The Legacy</h2>
                                <p class="lead mb-0">Become a part of the most dynamic sports community.</p>
                            </div>
                        </div>

                        <div class="col-md-7 py-5 px-4 px-lg-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-primary">Create an Account</h3>
                            </div>

                            <div class="custom-tabs-container mb-4">
                                <ul class="nav nav-pills nav-justified w-100" id="signupTab" role="tablist">
                                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill"
                                            data-bs-target="#regular">Regular Member</button></li>
                                    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                            data-bs-target="#alumni">Alumni</button></li>
                                    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                            data-bs-target="#join">Be A Member?</button></li>
                                </ul>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="regular">
                                    <form action="signup.php" method="POST" enctype="multipart/form-data"
                                        class="custom-validate-form">
                                        <input type="hidden" name="user_type" value="regular">
                                        <div class="row g-3">
                                            <div class="col-md-6"><label class="small text-primary">Full
                                                    Name</label><input type="text" name="full_name"
                                                    class="form-control custom-input val-name" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Student
                                                    ID</label><input type="text" name="student_id"
                                                    class="form-control custom-input" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Email
                                                    Address</label><input type="email" name="email"
                                                    class="form-control custom-input val-email" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Phone
                                                    Number</label><input type="tel" name="phone"
                                                    class="form-control custom-input" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Batch</label><input
                                                    type="text" name="batch" class="form-control custom-input" required>
                                            </div>
                                            <div class="col-md-6"><label
                                                    class="small text-primary">Section</label><input type="text"
                                                    name="section" class="form-control custom-input" required></div>
                                            <div class="col-12"><label class="small text-primary">Profile
                                                    Photo</label><input type="file" name="profile_photo"
                                                    class="form-control custom-input bg-white" accept="image/*"
                                                    required></div>
                                            <div class="col-md-6"><label
                                                    class="small text-primary">Password</label><input type="password"
                                                    name="password"
                                                    class="form-control custom-input val-pass password-input" required>
                                            </div>
                                            <div class="col-md-6"><label class="small text-primary">Confirm
                                                    Password</label><input type="password"
                                                    class="form-control custom-input confirm-password-input" required>
                                            </div>
                                            <div class="col-12 mt-4"><button type="submit"
                                                    class="btn btn-primary w-100 py-2 fw-bold">Register as
                                                    Regular</button></div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane fade" id="alumni">
                                    <form action="signup.php" method="POST" enctype="multipart/form-data"
                                        class="custom-validate-form">
                                        <input type="hidden" name="user_type" value="alumni">
                                        <div class="row g-3">
                                            <div class="col-md-6"><label class="small text-primary">Full
                                                    Name</label><input type="text" name="full_name"
                                                    class="form-control custom-input val-name" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Email
                                                    Address</label><input type="email" name="email"
                                                    class="form-control custom-input val-email" required></div>
                                            <div class="col-md-6"><label
                                                    class="small text-primary">Designation</label><input type="text"
                                                    name="designation" class="form-control custom-input" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Committee
                                                    Term</label><input type="text" name="committee_term"
                                                    class="form-control custom-input" required></div>
                                            <div class="col-12"><label class="small text-primary">WhatsApp
                                                    Number</label><input type="tel" name="whatsapp"
                                                    class="form-control custom-input" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Facebook
                                                    Link</label><input type="url" name="facebook"
                                                    class="form-control custom-input" required></div>
                                            <div class="col-md-6"><label class="small text-primary">LinkedIn
                                                    Link</label><input type="url" name="linkedin"
                                                    class="form-control custom-input" required></div>
                                            <div class="col-12"><label class="small text-primary">Profile
                                                    Photo</label><input type="file" name="profile_photo"
                                                    class="form-control custom-input bg-white" accept="image/*"
                                                    required></div>
                                            <div class="col-md-6"><label
                                                    class="small text-primary">Password</label><input type="password"
                                                    name="password"
                                                    class="form-control custom-input val-pass password-input" required>
                                            </div>
                                            <div class="col-md-6"><label class="small text-primary">Confirm
                                                    Password</label><input type="password"
                                                    class="form-control custom-input confirm-password-input" required>
                                            </div>
                                            <div class="col-12 mt-4"><button type="submit"
                                                    class="btn btn-primary w-100 py-2 fw-bold">Register as
                                                    Alumni</button></div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane fade" id="join">
                                    <form action="signup.php" method="POST" enctype="multipart/form-data"
                                        class="custom-validate-form">
                                        <input type="hidden" name="user_type" value="new_member">
                                        <div class="row g-3">
                                            <div class="col-md-6"><label class="small text-primary">Full
                                                    Name</label><input type="text" name="full_name"
                                                    class="form-control custom-input val-name" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Student
                                                    ID</label><input type="text" name="student_id"
                                                    class="form-control custom-input" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Email</label><input
                                                    type="email" name="email"
                                                    class="form-control custom-input val-email" required></div>
                                            <div class="col-md-6"><label class="small text-primary">Phone</label><input
                                                    type="tel" name="phone" class="form-control custom-input" required>
                                            </div>
                                            <div class="col-md-4"><label class="small text-primary">Batch</label><input
                                                    type="text" name="batch" class="form-control custom-input" required>
                                            </div>
                                            <div class="col-md-4"><label
                                                    class="small text-primary">Section</label><input type="text"
                                                    name="section" class="form-control custom-input" required></div>
                                            <div class="col-md-4"><label class="small text-primary">Profile
                                                    Photo</label><input type="file" name="profile_photo"
                                                    class="form-control custom-input bg-white p-2" accept="image/*"
                                                    required></div>

                                            <div class="col-12 mt-3">
                                                <div
                                                    class="p-3 bg-light rounded border border-primary border-opacity-25">
                                                    <h6 class="fw-bold text-primary mb-3"><i
                                                            class="fas fa-wallet me-2"></i>Payment Details</h6>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="small text-primary">Platform</label>
                                                            <select name="payment_platform"
                                                                class="form-select custom-input" required>
                                                                <option value="" selected disabled>Select...</option>
                                                                <option value="bkash">bKash</option>
                                                                <option value="nagad">Nagad</option>
                                                                <option value="rocket">Rocket</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="small text-primary">Transaction ID</label>
                                                            <input type="text" name="transaction_id"
                                                                class="form-control custom-input val-trx" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mt-3"><label
                                                    class="small text-primary">Password</label><input type="password"
                                                    name="password"
                                                    class="form-control custom-input val-pass password-input" required>
                                            </div>
                                            <div class="col-md-6 mt-3"><label
                                                    class="small text-primary">Confirm</label><input type="password"
                                                    class="form-control custom-input confirm-password-input" required>
                                            </div>
                                            <div class="col-12 mt-4"><button type="submit"
                                                    class="btn btn-primary w-100 py-2 fw-bold">Submit
                                                    Application</button></div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>