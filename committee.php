<?php
session_start();
require 'database.php';

// Fetch each committee group
$stmtAdv = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'advisory' ORDER BY priority ASC, created_at ASC");
$stmtAdv->execute();
$advisory = $stmtAdv->fetchAll(PDO::FETCH_ASSOC);

$stmtSteer = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'steering' ORDER BY priority ASC, created_at ASC");
$stmtSteer->execute();
$steering = $stmtSteer->fetchAll(PDO::FETCH_ASSOC);

$stmtMid = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'mid_level' ORDER BY created_at ASC");
$stmtMid->execute();
$mid_level = $stmtMid->fetchAll(PDO::FETCH_ASSOC);

$stmtExec = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'executive' ORDER BY created_at ASC");
$stmtExec->execute();
$executive = $stmtExec->fetchAll(PDO::FETCH_ASSOC);

include 'navbar.php';
?>

<header class="page-header dynamic-header overflow-hidden d-flex align-items-center justify-content-center">
    <img src="img/commBg.jpg"
        alt="Committee Background" class="header-bg-img">
    <div class="header-overlay"></div>
    <div class="container text-center text-white position-relative z-1">
        <h1 class="display-4 fw-bold">Our Committee</h1>
        <p class="lead">The dedicated individuals guiding our club to success.</p>
    </div>
</header>

<section class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Advisory Panel</h2>
        <div class="row justify-content-center g-4">
            <?php if (empty($advisory)): ?>
                <p class="text-center text-muted">Advisory panel details coming soon.</p>
            <?php else: ?>
                <?php foreach ($advisory as $member):
                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card team-card text-center border-0 shadow-sm h-100">
                            <div class="card-body d-flex flex-column">
                                <img src="<?php echo htmlspecialchars($photo); ?>" class="committee-member-img" alt="Advisor">
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($member['name']); ?></h5>
                                <p class="text-primary fw-bold mb-1"><?php echo htmlspecialchars($member['designation']); ?></p>
                                <?php if (!empty($member['university_designation'])): ?>
                                    <p class="text-muted small mb-3">
                                        <?php echo htmlspecialchars($member['university_designation']); ?></p>
                                <?php endif; ?>

                                <div class="social-links mt-auto">
                                    <?php if (!empty($member['facebook'])): ?><a
                                            href="<?php echo htmlspecialchars($member['facebook']); ?>" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a><?php endif; ?>
                                    <?php if (!empty($member['linkedin'])): ?><a
                                            href="<?php echo htmlspecialchars($member['linkedin']); ?>" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a><?php endif; ?>
                                    <?php if (!empty($member['email'])): ?><a
                                            href="mailto:<?php echo htmlspecialchars($member['email']); ?>"><i
                                                class="fas fa-envelope"></i></a><?php endif; ?>
                                    <?php if (!empty($member['whatsapp'])): ?><a
                                            href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $member['whatsapp']); ?>"
                                            target="_blank"><i class="fab fa-whatsapp"></i></a><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <h2 class="section-title text-center mb-5">Current Steering Committee</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">
            <?php if (empty($steering)): ?>
                <p class="text-center text-muted w-100">Steering committee details coming soon.</p>
            <?php else: ?>
                <?php foreach ($steering as $member):
                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                    ?>
                    <div class="col">
                        <div class="card team-card text-center border-0 shadow-sm h-100">
                            <div class="card-body d-flex flex-column">
                                <img src="<?php echo htmlspecialchars($photo); ?>" class="committee-member-img"
                                    alt="Steering Member">
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($member['name']); ?></h5>
                                <p class="text-primary fw-bold mb-1"><?php echo htmlspecialchars($member['designation']); ?></p>
                                <?php if (!empty($member['term'])): ?>
                                    <p class="text-muted small mb-3">Steering Committee
                                        <?php echo htmlspecialchars($member['term']); ?></p>
                                <?php endif; ?>

                                <div class="social-links mt-auto">
                                    <?php if (!empty($member['facebook'])): ?><a
                                            href="<?php echo htmlspecialchars($member['facebook']); ?>" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a><?php endif; ?>
                                    <?php if (!empty($member['linkedin'])): ?><a
                                            href="<?php echo htmlspecialchars($member['linkedin']); ?>" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a><?php endif; ?>
                                    <?php if (!empty($member['email'])): ?><a
                                            href="mailto:<?php echo htmlspecialchars($member['email']); ?>"><i
                                                class="fas fa-envelope"></i></a><?php endif; ?>
                                    <?php if (!empty($member['whatsapp'])): ?><a
                                            href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $member['whatsapp']); ?>"
                                            target="_blank"><i class="fab fa-whatsapp"></i></a><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section-padding bg-light border-top">
    <div class="container">
        <h2 class="section-title text-center mb-5">Mid Level Members</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 justify-content-center">
            <?php if (empty($mid_level)): ?>
                <p class="text-center text-muted w-100">Mid level members coming soon.</p>
            <?php else: ?>
                <?php foreach ($mid_level as $member):
                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                    ?>
                    <div class="col">
                        <div class="card team-card text-center border-0 shadow-sm h-100">
                            <div class="card-body p-3 d-flex flex-column">
                                <img src="<?php echo htmlspecialchars($photo); ?>" class="committee-member-img executive-img"
                                    alt="Mid Level Member">
                                <h6 class="card-title fw-bold"><?php echo htmlspecialchars($member['name']); ?></h6>
                                <p class="text-primary small fw-bold mb-1">
                                    <?php echo htmlspecialchars($member['designation']); ?></p>

                                <div class="social-links mt-auto">
                                    <?php if (!empty($member['facebook'])): ?><a
                                            href="<?php echo htmlspecialchars($member['facebook']); ?>" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a><?php endif; ?>
                                    <?php if (!empty($member['linkedin'])): ?><a
                                            href="<?php echo htmlspecialchars($member['linkedin']); ?>" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a><?php endif; ?>
                                    <?php if (!empty($member['whatsapp'])): ?><a
                                            href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $member['whatsapp']); ?>"
                                            target="_blank"><i class="fab fa-whatsapp"></i></a><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section-padding border-top">
    <div class="container">
        <h2 class="section-title text-center mb-5">Executive Members</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 justify-content-center">
            <?php if (empty($executive)): ?>
                <p class="text-center text-muted w-100">Executive members coming soon.</p>
            <?php else: ?>
                <?php foreach ($executive as $member):
                    $photo = !empty($member['image_path']) ? $member['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']);
                    ?>
                    <div class="col">
                        <div class="card team-card text-center border-0 shadow-sm h-100">
                            <div class="card-body p-3 d-flex flex-column">
                                <img src="<?php echo htmlspecialchars($photo); ?>" class="committee-member-img executive-img"
                                    alt="Executive Member">
                                <h6 class="card-title fw-bold"><?php echo htmlspecialchars($member['name']); ?></h6>
                                <p class="text-primary small fw-bold mb-1">
                                    <?php echo htmlspecialchars($member['designation']); ?></p>

                                <div class="social-links mt-auto">
                                    <?php if (!empty($member['facebook'])): ?><a
                                            href="<?php echo htmlspecialchars($member['facebook']); ?>" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a><?php endif; ?>
                                    <?php if (!empty($member['linkedin'])): ?><a
                                            href="<?php echo htmlspecialchars($member['linkedin']); ?>" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a><?php endif; ?>
                                    <?php if (!empty($member['whatsapp'])): ?><a
                                            href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $member['whatsapp']); ?>"
                                            target="_blank"><i class="fab fa-whatsapp"></i></a><?php endif; ?>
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