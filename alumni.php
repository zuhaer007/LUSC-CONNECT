<?php
session_start();
require 'database.php';

// Fetch approved alumni from the database
$stmt = $conn->prepare("SELECT * FROM users WHERE user_type = 'alumni' AND status = 'active' ORDER BY created_at ASC");
$stmt->execute();
$alumni_members = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'navbar.php';
?>

<header class="page-header dynamic-header overflow-hidden d-flex align-items-center justify-content-center">
    <img src="img/alumniBg.jpg"
        alt="Alumni Background" class="header-bg-img">
    <div class="header-overlay"></div>
    <div class="container text-center text-white position-relative z-1">
        <h1 class="display-4 fw-bold">Our Alumni</h1>
        <p class="lead">Honoring the leaders who paved the way for our club's legacy.</p>
    </div>
</header>

<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Honorable Alumni</h2>
            <p class="text-muted mt-2">Connecting past leaders with the present.</p>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 justify-content-center">

            <?php if (empty($alumni_members)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No alumni members have been approved yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($alumni_members as $alumni):
                    // Set photo fallback if they didn't upload one
                    $photo = !empty($alumni['profile_photo']) ? $alumni['profile_photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($alumni['full_name']);
                    ?>
                    <div class="col">
                        <div class="card team-card text-center border-0 shadow-sm h-100">
                            <div class="card-body p-3 d-flex flex-column">
                                <img src="<?php echo htmlspecialchars($photo); ?>" class="committee-member-img executive-img"
                                    alt="Alumni">
                                <h6 class="card-title fw-bold"><?php echo htmlspecialchars($alumni['full_name']); ?></h6>
                                <p class="text-primary small fw-bold mb-1">
                                    <?php echo htmlspecialchars($alumni['designation']); ?></p>
                                <p class="text-muted small mb-3" style="font-size: 0.75rem;">Steering Committee
                                    <?php echo htmlspecialchars($alumni['committee_term']); ?></p>
                                <div class="social-links mt-auto">
                                    <?php if (!empty($alumni['facebook'])): ?>
                                        <a href="<?php echo htmlspecialchars($alumni['facebook']); ?>" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a>
                                    <?php endif; ?>

                                    <?php if (!empty($alumni['linkedin'])): ?>
                                        <a href="<?php echo htmlspecialchars($alumni['linkedin']); ?>" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a>
                                    <?php endif; ?>

                                    <?php if (!empty($alumni['whatsapp'])): ?>
                                        <?php $wa_num = preg_replace('/[^0-9]/', '', $alumni['whatsapp']); ?>
                                        <a href="https://wa.me/<?php echo $wa_num; ?>" target="_blank"><i
                                                class="fab fa-whatsapp"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>