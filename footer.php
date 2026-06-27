<?php
require_once 'database.php';

// Fetch the website settings
$stmtFooter = $conn->prepare("SELECT * FROM website_settings WHERE id = 1");
$stmtFooter->execute();
$site_info = $stmtFooter->fetch(PDO::FETCH_ASSOC);

$footer_desc = $site_info['short_description'] ?? 'Leading University Sports Club promotes sportsmanship, teamwork, and health.';
$footer_address = $site_info['address'] ?? 'Leading University Campus, Surma';
$footer_phone = $site_info['phone'] ?? '+880 1234 567890';
$footer_email = $site_info['email'] ?? 'info@lusports.com';
?>

<footer class="footer pt-5 pb-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <img src="img/logo.png" alt="LUSC Logo" class="footer-logo mb-3">
                <p class="text-light-50"><?php echo htmlspecialchars($footer_desc); ?></p>
                <p class="text-light-50"><i class="fas fa-map-marker-alt me-2"></i>
                    <?php echo htmlspecialchars($footer_address); ?></p>
            </div>
            <div class="col-lg-4 mb-4">
                <h5 class="text-white mb-3">Quick Links</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="committee.php">Committee</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-4 mb-4" id="contact">
                <h5 class="text-white mb-3">Contact Us</h5>
                <p class="text-light-50"><i class="fas fa-phone-alt me-2"></i>
                    <?php echo htmlspecialchars($footer_phone); ?></p>
                <p class="text-light-50"><i class="fas fa-envelope me-2"></i>
                    <?php echo htmlspecialchars($footer_email); ?></p>
                <div class="footer-social mt-3">

                    <?php if (!empty($site_info['facebook'])): ?>
                        <a href="<?php echo htmlspecialchars($site_info['facebook']); ?>" target="_blank"><i
                                class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>

                    <?php if (!empty($site_info['instagram'])): ?>
                        <a href="<?php echo htmlspecialchars($site_info['instagram']); ?>" target="_blank"><i
                                class="fab fa-instagram"></i></a>
                    <?php endif; ?>

                    <?php if (!empty($site_info['linkedin'])): ?>
                        <a href="<?php echo htmlspecialchars($site_info['linkedin']); ?>" target="_blank"><i
                                class="fab fa-linkedin-in"></i></a>
                    <?php endif; ?>

                    <?php if (!empty($site_info['discord'])): ?>
                        <a href="<?php echo htmlspecialchars($site_info['discord']); ?>" target="_blank"><i
                                class="fa-brands fa-discord"></i></a>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <hr class="border-secondary mt-2 mb-3">
        <div class="text-center text-light-50 small">
            &copy; <?php echo date("Y"); ?> Leading University Sports Club. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="script.js"></script>
</body>

</html>