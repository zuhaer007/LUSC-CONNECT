<?php
session_start();
require 'database.php';

// Fetch Website Basic Info for the left column
$stmtInfo = $conn->prepare("SELECT * FROM website_settings WHERE id = 1");
$stmtInfo->execute();
$site_info = $stmtInfo->fetch(PDO::FETCH_ASSOC);

$loc = $site_info['address'] ?? 'Leading University Campus, Surma';
$phone = $site_info['phone'] ?? '+880 1234 567890';
$email = $site_info['email'] ?? 'info@lusports.com';

// Pre-fill user data if authenticated
$user_name = '';
$user_email = '';
$user_phone = '';

if (isset($_SESSION['user_id'])) {
    $stmtUser = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
    $stmtUser->execute([$_SESSION['user_id']]);
    $u = $stmtUser->fetch(PDO::FETCH_ASSOC);
    if ($u) {
        $user_name = $u['full_name'];
        $user_email = $u['email'];
        $user_phone = $u['phone'] ?? '';
    }
}

$success = '';
$error = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $c_name = trim($_POST['full_name']);
    $c_email = trim($_POST['email']);
    $c_phone = trim($_POST['phone']);
    $c_subject = trim($_POST['subject']);
    $c_message = trim($_POST['message']);

    if (empty($c_name) || empty($c_email) || empty($c_subject) || empty($c_message)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO contact_messages (full_name, email, phone, subject, message, status) VALUES (?, ?, ?, ?, ?, 'unreplied')");
            if ($stmt->execute([$c_name, $c_email, $c_phone, $c_subject, $c_message])) {
                $success = "Thank you! Your message has been sent successfully. Our team will contact you soon.";

                if(!isset($_SESSION['user_id'])) {
                    $user_name = $user_email = $user_phone = ''; 
                }
            } else {
                $error = "Failed to send your message. Please try again.";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<?php include 'navbar.php'; ?>

    <header class="page-header dynamic-header overflow-hidden d-flex align-items-center justify-content-center">
        <img src="img/contactBG.jpg"
            alt="Contact Background" class="header-bg-img">
        <div class="header-overlay"></div>
        <div class="container text-center text-white position-relative z-1">
            <h1 class="display-4 fw-bold">Get In Touch</h1>
            <p class="lead">Have a question or want to join? We'd love to hear from you.</p>
        </div>
    </header>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Contact Us</h2>
                <p class="text-muted mt-2">Reach out to the steering committee for any inquiries.</p>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success text-center mb-5 fw-bold"><i class="fas fa-check-circle me-2"></i><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger text-center mb-5 fw-bold"><i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="row g-5 justify-content-center">

                <div class="col-lg-5">
                    <div class="contact-info-wrapper bg-white p-5 rounded shadow-sm h-100 border-top border-4 border-primary">
                        <h4 class="fw-bold mb-4 text-primary">Contact Information</h4>
                        <p class="text-muted mb-4">Fill out the form and our team will get back to you within 24 hours.</p>

                        <div class="d-flex align-items-center mb-4 contact-detail-item">
                            <div class="contact-icon-box bg-light text-secondary rounded-circle d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-map-marker-alt fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Our Location</h6>
                                <p class="text-muted mb-0 small"><?php echo htmlspecialchars($loc); ?></p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-4 contact-detail-item">
                            <div class="contact-icon-box bg-light text-secondary rounded-circle d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-phone-alt fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Phone Number</h6>
                                <p class="text-muted mb-0 small"><?php echo htmlspecialchars($phone); ?></p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-5 contact-detail-item">
                            <div class="contact-icon-box bg-light text-secondary rounded-circle d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-envelope fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email Address</h6>
                                <p class="text-muted mb-0 small"><?php echo htmlspecialchars($email); ?></p>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3 text-primary">Follow Us</h6>
                        <div class="social-links">
                            <?php if(!empty($site_info['facebook'])): ?><a href="<?php echo htmlspecialchars($site_info['facebook']); ?>" class="shadow-sm" target="_blank"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
                            <?php if(!empty($site_info['linkedin'])): ?><a href="<?php echo htmlspecialchars($site_info['linkedin']); ?>" class="shadow-sm" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
                            <?php if(!empty($site_info['instagram'])): ?><a href="<?php echo htmlspecialchars($site_info['instagram']); ?>" class="shadow-sm" target="_blank"><i class="fab fa-instagram"></i></a><?php endif; ?>
                            <?php if(!empty($site_info['discord'])): ?><a href="<?php echo htmlspecialchars($site_info['discord']); ?>" class="shadow-sm" target="_blank"><i class="fa-brands fa-discord"></i></a><?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="bg-white p-5 rounded shadow-sm h-100">
                        <h4 class="fw-bold mb-4 text-primary">Send us a Message</h4>
                        <form method="POST" action="contact.php">
                            <input type="hidden" name="submit_contact" value="1">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold small">Full Name</label>
                                    <input type="text" name="full_name" class="form-control custom-input" placeholder="e.g. John Doe" value="<?php echo htmlspecialchars($user_name); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Email Address</label>
                                    <input type="email" name="email" class="form-control custom-input" placeholder="john@example.com" value="<?php echo htmlspecialchars($user_email); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control custom-input" placeholder="+880 1..." value="<?php echo htmlspecialchars($user_phone); ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Subject</label>
                                    <input type="text" name="subject" class="form-control custom-input" placeholder="How can we help you?" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Your Message</label>
                                    <textarea name="message" class="form-control custom-input" rows="5" placeholder="Write your message here..." required></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Send Message <i class="fas fa-paper-plane ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>