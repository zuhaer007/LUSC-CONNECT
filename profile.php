<?php
session_start();
require 'database.php';

// Security Check: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// Handle Form Submission (Updates)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize text inputs
    $phone = trim($_POST['phone'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $linkedin = trim($_POST['linkedin'] ?? '');

    $profile_photo_path = null;
    if (isset($_FILES['new_profile_photo']) && $_FILES['new_profile_photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir))
            mkdir($upload_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['new_profile_photo']['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed_exts)) {
            $file_name = uniqid('profile_') . '.' . $file_ext;
            $destination = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['new_profile_photo']['tmp_name'], $destination)) {
                $profile_photo_path = $destination;
            } else {
                $error_msg = "Failed to save the uploaded image.";
            }
        } else {
            $error_msg = "Invalid file format. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    }

    // Process Database Update
    if (empty($error_msg)) {
        try {
            if ($profile_photo_path) {
                $sql = "UPDATE users SET phone = ?, whatsapp = ?, facebook = ?, linkedin = ?, profile_photo = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$phone, $whatsapp, $facebook, $linkedin, $profile_photo_path, $user_id]);

                $_SESSION['profile_photo'] = $profile_photo_path;
            } else {
                $sql = "UPDATE users SET phone = ?, whatsapp = ?, facebook = ?, linkedin = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$phone, $whatsapp, $facebook, $linkedin, $user_id]);
            }
            $success_msg = "Profile updated successfully!";
        } catch (PDOException $e) {
            $error_msg = "Database error: " . $e->getMessage();
        }
    }

    // Handle Review Submission
    if (isset($_POST['submit_review'])) {
        $review_text = trim($_POST['review_text']);
        if (!empty($review_text)) {
            $stmt = $conn->prepare("INSERT INTO reviews (user_id, review_text) VALUES (?, ?)");
            $stmt->execute([$user_id, $review_text]);
            $success_msg = "Your review has been submitted and is pending admin approval. Thank you!";
        } else {
            $error_msg = "Please write something before submitting.";
        }
    }
}

// Fetch Latest User Data to Display
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Safety Fallbacks for Display
$display_name = htmlspecialchars($user['full_name']);
$display_role = ucfirst(str_replace('_', ' ', $user['user_type']));
$display_photo = !empty($user['profile_photo']) ? htmlspecialchars($user['profile_photo']) : 'https://ui-avatars.com/api/?name=' . urlencode($display_name) . '&background=1C2A48&color=fff';
$joined_date = date("F Y", strtotime($user['created_at']));
?>

<?php include 'navbar.php'; ?>

<header class="page-header dynamic-header overflow-hidden d-flex align-items-center justify-content-center"
    style="height: 250px;">
    <img src="https://images.unsplash.com/photo-1518605368461-1ee134dd722c?q=80&w=2000&auto=format&fit=crop"
        alt="Profile Background" class="header-bg-img" style="filter: brightness(0.5);">
    <div class="header-overlay"></div>
    <div class="container text-center text-white position-relative z-1">
        <h1 class="display-5 fw-bold">Account Settings</h1>
    </div>
</header>

<section class="section-padding">
    <div class="container">

        <?php if ($success_msg): ?>
            <div class="alert alert-success mb-4 fw-bold"><i
                    class="fas fa-check-circle me-2"></i><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger mb-4 fw-bold"><i
                    class="fas fa-exclamation-circle me-2"></i><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm profile-overview-card text-center overflow-hidden h-100">
                    <div class="bg-primary" style="height: 100px;"></div>

                    <div class="card-body px-4 pb-5 position-relative">
                        <div class="profile-avatar-container mx-auto mb-3">
                            <img src="<?php echo $display_photo; ?>" alt="Profile Avatar"
                                class="rounded-circle profile-avatar shadow bg-white p-1">
                        </div>

                        <h4 class="fw-bold text-primary mb-1"><?php echo $display_name; ?></h4>
                        <span class="badge bg-secondary mb-3 px-3 py-2 rounded-pill"><?php echo $display_role; ?></span>

                        <hr class="text-muted opacity-25">

                        <ul class="list-unstyled text-start text-muted small mt-4 mb-0">
                            <?php if ($user['user_type'] === 'alumni'): ?>
                                <li class="mb-3 d-flex align-items-center">
                                    <div
                                        class="contact-icon-box-small bg-light rounded d-flex align-items-center justify-content-center me-3">
                                        <i class="fas fa-sitemap text-primary"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block">Designation</span>
                                        <?php echo htmlspecialchars($user['designation'] ?? 'N/A'); ?>
                                    </div>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <div
                                        class="contact-icon-box-small bg-light rounded d-flex align-items-center justify-content-center me-3">
                                        <i class="fas fa-calendar-alt text-primary"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block">Committee Term</span>
                                        <?php echo htmlspecialchars($user['committee_term'] ?? 'N/A'); ?>
                                    </div>
                                </li>
                            <?php else: ?>
                                <li class="mb-3 d-flex align-items-center">
                                    <div
                                        class="contact-icon-box-small bg-light rounded d-flex align-items-center justify-content-center me-3">
                                        <i class="fas fa-id-card text-primary"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block">Student ID</span>
                                        <?php echo htmlspecialchars($user['student_id'] ?? 'N/A'); ?>
                                    </div>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <div
                                        class="contact-icon-box-small bg-light rounded d-flex align-items-center justify-content-center me-3">
                                        <i class="fas fa-graduation-cap text-primary"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block">Batch & Section</span>
                                        <?php echo htmlspecialchars(($user['batch'] ?? 'N/A') . " Batch, Section " . ($user['section'] ?? 'N/A')); ?>
                                    </div>
                                </li>
                            <?php endif; ?>

                            <li class="d-flex align-items-center">
                                <div
                                    class="contact-icon-box-small bg-light rounded d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-calendar-check text-primary"></i>
                                </div>
                                <div>
                                    <span class="fw-bold text-dark d-block">Joined Club</span>
                                    <?php echo $joined_date; ?>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100 p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-primary mb-0">Edit Credentials</h4>
                        <a href="change-password.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i
                                class="fas fa-lock me-2"></i>Change Password</a>
                    </div>

                    <form method="POST" action="profile.php" enctype="multipart/form-data">
                        <div class="row g-4">

                            <div class="col-12">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Contact Information</h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-primary">Email Address <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i
                                            class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control custom-input border-start-0 ps-0 text-muted"
                                        value="<?php echo htmlspecialchars($user['email']); ?>" readonly
                                        title="Email cannot be changed for security reasons.">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-primary">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i
                                            class="fas fa-phone-alt"></i></span>
                                    <input type="tel" name="phone" class="form-control custom-input border-start-0 ps-0"
                                        value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">Social Connections</h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-primary">WhatsApp Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-success border-end-0"><i
                                            class="fab fa-whatsapp fa-lg"></i></span>
                                    <input type="tel" name="whatsapp"
                                        class="form-control custom-input border-start-0 ps-0" placeholder="+880..."
                                        value="<?php echo htmlspecialchars($user['whatsapp'] ?? ''); ?>">
                                </div>
                                <div class="form-text small">Used for internal club communication.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-primary">Facebook Profile URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary border-end-0"><i
                                            class="fab fa-facebook-f"></i></span>
                                    <input type="url" name="facebook"
                                        class="form-control custom-input border-start-0 ps-0"
                                        placeholder="https://facebook.com/yourprofile"
                                        value="<?php echo htmlspecialchars($user['facebook'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-primary">LinkedIn Profile URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-info border-end-0"><i
                                            class="fab fa-linkedin-in"></i></span>
                                    <input type="url" name="linkedin"
                                        class="form-control custom-input border-start-0 ps-0"
                                        placeholder="https://linkedin.com/in/yourprofile"
                                        value="<?php echo htmlspecialchars($user['linkedin'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-primary">Update Profile Photo</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-secondary border-end-0"><i
                                            class="fas fa-camera"></i></span>
                                    <input type="file" name="new_profile_photo"
                                        class="form-control custom-input border-start-0 ps-0 bg-white" accept="image/*">
                                </div>
                                <div class="form-text small">Leave empty to keep your current photo.</div>
                            </div>

                            <div class="col-12 mt-5 text-end">
                                <a href="profile.php" class="btn btn-light border px-4 me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary px-5 fw-bold"><i
                                        class="fas fa-save me-2"></i>Save Changes</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4 p-4 p-lg-5">
                <h4 class="fw-bold text-primary mb-3">Say Something About Our Club</h4>
                <p class="text-muted small mb-4">Share your experience! Your review will be featured on our website
                    after approval.</p>

                <form method="POST" action="profile.php">
                    <input type="hidden" name="submit_review" value="1">
                    <div class="mb-3">
                        <textarea name="review_text" class="form-control custom-input" rows="4"
                            placeholder="I have learned so much since joining the club..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-primary fw-bold px-4"><i
                            class="fas fa-paper-plane me-2"></i>Submit Review</button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>