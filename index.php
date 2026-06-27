<?php
require_once 'database.php';

// Fetch all banners
$stmt = $conn->prepare("SELECT * FROM home_banners ORDER BY created_at DESC");
$stmt->execute();
$home_banners = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch latest 10 events
$stmt_events = $conn->prepare("SELECT * FROM events ORDER BY created_at DESC LIMIT 10");
$stmt_events->execute();
$recent_events = $stmt_events->fetchAll(PDO::FETCH_ASSOC);

// Fetch latest 10 gallery images for the homepage
$stmt_gallery = $conn->prepare("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 10");
$stmt_gallery->execute();
$recent_gallery = $stmt_gallery->fetchAll(PDO::FETCH_ASSOC);

// Fetch latest 10 announcements for the homepage slider
$stmt_news = $conn->prepare("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 10");
$stmt_news->execute();
$recent_news = $stmt_news->fetchAll(PDO::FETCH_ASSOC);

// Fetch Advisory Panel for homepage
$stmt_adv = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'advisory' ORDER BY priority ASC, created_at ASC");
$stmt_adv->execute();
$index_advisory = $stmt_adv->fetchAll(PDO::FETCH_ASSOC);

// Fetch Steering Committee for homepage slider
$stmt_steer = $conn->prepare("SELECT * FROM committee WHERE committee_type = 'steering' ORDER BY priority ASC, created_at ASC");
$stmt_steer->execute();
$index_steering = $stmt_steer->fetchAll(PDO::FETCH_ASSOC);

// Fetch approved reviews, joining with the users table to get the name
$stmt_reviews = $conn->prepare("
    SELECT r.review_text, u.full_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.status = 'approved' 
    ORDER BY r.created_at DESC 
    LIMIT 10
");
$stmt_reviews->execute();
$approved_reviews = $stmt_reviews->fetchAll(PDO::FETCH_ASSOC);

include 'navbar.php';
?>

<section id="home" class="hero-section">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">

            <?php if (empty($home_banners)): ?>
                <div class="swiper-slide banner-slide"
                    style="background-image: linear-gradient(rgba(28, 42, 72, 0.7), rgba(28, 42, 72, 0.7)), url('https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?q=80&w=2000');">
                    <div class="banner-content text-center text-white">
                        <h1 class="display-3 fw-bold">Welcome to Leading University Sports Club</h1>
                        <p class="lead">Empowering athletes, building champions.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($home_banners as $banner): ?>
                    <div class="swiper-slide banner-slide"
                        style="background-image: linear-gradient(rgba(28, 42, 72, 0.7), rgba(28, 42, 72, 0.7)), url('<?php echo htmlspecialchars($banner['image_path']); ?>');">
                        <div class="banner-content text-center text-white px-3">
                            <h1 class="display-3 fw-bold"><?php echo htmlspecialchars($banner['title']); ?></h1>
                            <p class="lead"><?php echo htmlspecialchars($banner['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
        <div class="swiper-pagination hero-pagination"></div>
    </div>
</section>

<section id="about" class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="img/about.jpg" alt="About Us" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title">About Our Club</h2>
                <p>The Leading University Sports Club is dedicated to fostering a culture of physical fitness,
                    teamwork, and competitive excellence among students. We believe that sports are integral to
                    holistic education and character development.</p>
                <p>From inter-departmental tournaments to representing the university on national stages, our club
                    provides the platform and resources needed for every athlete to thrive.</p>
                <a href="#" class="btn btn-primary mt-3">Read More</a>
            </div>
        </div>
    </div>
</section>

<section id="events" class="section-padding">
    <div class="container">
        <h2 class="section-title text-center mb-5">Event Highlights</h2>
        <div class="swiper events-swiper">
            <div class="swiper-wrapper">

                <?php if (empty($recent_events)): ?>
                    <div class="swiper-slide w-100 text-center">
                        <p class="text-muted py-5">No recent events to display.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recent_events as $event): ?>
                        <div class="swiper-slide">
                            <div class="card event-card">
                                <img src="<?php echo htmlspecialchars($event['image_path']); ?>" class="card-img-top"
                                    alt="Event" style="height: 200px; object-fit: cover;">
                                <div class="card-body text-center d-flex flex-column">
                                    <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                    <?php if (!empty($event['social_link'])): ?>
                                        <a href="<?php echo htmlspecialchars($event['social_link']); ?>" target="_blank"
                                            class="btn btn-outline-primary btn-sm mt-2 mx-auto w-75">View More</a>
                                    <?php else: ?>
                                        <span class="text-muted small mt-2">More details soon</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<section id="announcement" class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Latest Club News</h2>
        <div class="swiper post-swiper">
            <div class="swiper-wrapper">

                <?php if (empty($recent_news)): ?>
                    <div class="swiper-slide w-100 text-center">
                        <p class="text-muted py-5">No recent news to display.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recent_news as $news):
                        $n_img = !empty($news['image_path']) ? $news['image_path'] : 'https://images.unsplash.com/photo-1508344928928-7137b2f60285?w=600';
                        ?>
                        <div class="swiper-slide">
                            <div class="card post-card h-100 shadow-sm border-0">
                                <img src="<?php echo htmlspecialchars($n_img); ?>" class="card-img-top" alt="News"
                                    style="height: 200px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <span class="text-muted small mb-2"><i
                                            class="far fa-calendar-alt me-2"></i><?php echo date("M d, Y", strtotime($news['created_at'])); ?></span>
                                    <h5 class="card-title fw-bold text-dark"><?php echo htmlspecialchars($news['title']); ?>
                                    </h5>
                                    <a href="announcement.php" class="btn btn-outline-secondary btn-sm mt-auto w-50">View
                                        Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>


<section class="section-padding">
    <div class="container">
        <h2 class="section-title text-center mb-5">Advisory Panel</h2>
        <div class="row justify-content-center g-4">
            <?php if (empty($index_advisory)): ?>
                <p class="text-center text-muted w-100">Advisory panel coming soon.</p>
            <?php else: ?>
                <?php foreach ($index_advisory as $adv):
                    $photo = !empty($adv['image_path']) ? $adv['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($adv['name']);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card team-card text-center border-0 shadow-sm h-100">
                            <div class="card-body d-flex flex-column">
                                <img src="<?php echo htmlspecialchars($photo); ?>" class="rounded-circle mb-3 team-img mx-auto"
                                    alt="Advisor" style="object-fit: cover;">
                                <h5 class="fw-bold"><?php echo htmlspecialchars($adv['name']); ?></h5>
                                <p class="text-primary fw-bold mb-1"><?php echo htmlspecialchars($adv['designation']); ?></p>
                                <?php if (!empty($adv['university_designation'])): ?>
                                    <p class="text-muted small"><?php echo htmlspecialchars($adv['university_designation']); ?></p>
                                <?php endif; ?>

                                <div class="social-links mt-auto">
                                    <?php if (!empty($adv['facebook'])): ?><a
                                            href="<?php echo htmlspecialchars($adv['facebook']); ?>" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a><?php endif; ?>
                                    <?php if (!empty($adv['linkedin'])): ?><a
                                            href="<?php echo htmlspecialchars($adv['linkedin']); ?>" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a><?php endif; ?>
                                    <?php if (!empty($adv['email'])): ?><a
                                            href="mailto:<?php echo htmlspecialchars($adv['email']); ?>"><i
                                                class="fas fa-envelope"></i></a><?php endif; ?>
                                    <?php if (!empty($adv['whatsapp'])): ?><a
                                            href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $adv['whatsapp']); ?>" target="_blank"><i
                                                class="fab fa-whatsapp"></i></a><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>


<section id="committee" class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Current Steering Committee</h2>
        <div class="swiper committee-swiper">
            <div class="swiper-wrapper">

                <?php if (empty($index_steering)): ?>
                    <div class="swiper-slide text-center w-100">
                        <p class="text-muted py-4">Steering committee coming soon.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($index_steering as $steer):
                        $photo = !empty($steer['image_path']) ? $steer['image_path'] : 'https://ui-avatars.com/api/?name=' . urlencode($steer['name']);
                        ?>
                        <div class="swiper-slide h-auto">
                            <div class="card team-card text-center border-0 shadow-sm h-100">
                                <div class="card-body d-flex flex-column">
                                    <img src="<?php echo htmlspecialchars($photo); ?>"
                                        class="rounded-circle mb-3 team-img mx-auto" alt="Member" style="object-fit: cover;">
                                    <h5 class="fw-bold"><?php echo htmlspecialchars($steer['name']); ?></h5>
                                    <p class="text-primary fw-bold mb-1"><?php echo htmlspecialchars($steer['designation']); ?>
                                    </p>

                                    <div class="social-links mt-auto pt-3">
                                        <?php if (!empty($steer['facebook'])): ?><a
                                                href="<?php echo htmlspecialchars($steer['facebook']); ?>" target="_blank"><i
                                                    class="fab fa-facebook-f"></i></a><?php endif; ?>
                                        <?php if (!empty($steer['linkedin'])): ?><a
                                                href="<?php echo htmlspecialchars($steer['linkedin']); ?>" target="_blank"><i
                                                    class="fab fa-linkedin-in"></i></a><?php endif; ?>
                                        <?php if (!empty($steer['whatsapp'])): ?><a
                                                href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $steer['whatsapp']); ?>"
                                                target="_blank"><i class="fab fa-whatsapp"></i></a><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<section id="gallery" class="section-padding">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our Gallery</h2>

        <div class="row g-3">
            <?php if (empty($recent_gallery)): ?>
                <div class="col-12 text-center w-100">
                    <p class="text-muted py-4">No gallery images uploaded yet.</p>
                </div>
            <?php else: ?>
                <?php
                $count = 0;
                foreach ($recent_gallery as $img):
                    // Dynamic Grid Logic to match your masonry layout
                    if ($count < 8) {
                        $col_class = "col-6 col-md-4 col-lg-3";
                        $img_height = "250px";
                    } elseif ($count == 8) {
                        $col_class = "col-6 col-md-4 col-lg-6";
                        $img_height = "350px";
                    } else {
                        $col_class = "col-6 col-md-8 col-lg-6";
                        $img_height = "350px";
                    }
                    ?>
                    <div class="<?php echo $col_class; ?>">
                        <img src="<?php echo htmlspecialchars($img['image_path']); ?>"
                            class="img-fluid rounded gallery-img shadow-sm" alt="Gallery Image"
                            style="width: 100%; height: <?php echo $img_height; ?>; object-fit: cover;">
                    </div>
                    <?php
                    $count++;
                endforeach;
                ?>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="gallery.php" class="btn btn-primary px-4 py-2 fw-bold">View More Images</a>
        </div>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">What Members Say</h2>
        <div class="swiper review-swiper">
            <div class="swiper-wrapper">
                
                <?php if(empty($approved_reviews)): ?>
                    <div class="swiper-slide w-100 text-center">
                        <p class="text-muted py-4">No reviews have been approved yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($approved_reviews as $review): ?>
                    <div class="swiper-slide h-auto">
                        <div class="card review-card border-0 shadow-sm p-4 text-center h-100 d-flex flex-column">
                            <i class="fas fa-quote-left fa-2x text-muted mb-3 opacity-25"></i>
                            <p class="fst-italic flex-grow-1">"<?php echo htmlspecialchars($review['review_text']); ?>"</p>
                            <h6 class="mt-auto fw-bold text-primary mb-0">- <?php echo htmlspecialchars($review['full_name']); ?></h6>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>