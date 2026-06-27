<?php
session_start();
require 'database.php';

// Fetch Committee Speeches
$stmtSpeeches = $conn->prepare("SELECT * FROM committee_speeches ORDER BY created_at ASC");
$stmtSpeeches->execute();
$speeches = $stmtSpeeches->fetchAll(PDO::FETCH_ASSOC);

// Fetch 8 recent images from the gallery
$stmtGallery = $conn->prepare("SELECT image_path FROM gallery ORDER BY created_at DESC LIMIT 8");
$stmtGallery->execute();
$gallery_images = $stmtGallery->fetchAll(PDO::FETCH_ASSOC);

include 'navbar.php';
?>

<header class="page-header about-header-bg d-flex align-items-center justify-content-center">
    <div class="container text-center text-white position-relative z-1">
        <h1 class="display-4 fw-bold">About Our Club</h1>
        <p class="lead">Discover our history, our goals, and the people who drive us forward.</p>
    </div>
    <div class="header-overlay"></div>
</header>

<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="section-title">Our History</h2>
                <p>Founded to bring athletes together, the Leading University Sports Club started as a small
                    initiative by a group of passionate students. Over the years, it has grown into the university's
                    most active and dynamic organization. From organizing intra-departmental matches on campus to
                    participating in divisional championships, our journey is built on sweat, determination, and
                    unyielding team spirit.</p>

                <h3 class="h5 text-primary mt-4 fw-bold">Our Goal</h3>
                <p>Our primary goal is to foster a culture of physical fitness, mental toughness, and sportsmanship.
                    We aim to provide every student with the opportunity to discover their athletic potential,
                    regardless of their starting skill level, while promoting a healthy balance between academics
                    and physical well-being.</p>

                <h3 class="h5 text-primary mt-4 fw-bold">Where We Are Now</h3>
                <p>Today, we are a fully structured club with dedicated training programs for football, cricket,
                    badminton, and more. We boast a strong committee, a vast network of successful alumni, and
                    top-tier events like the Annual Sports Week that engage thousands of students across the campus.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <?php $img1 = $gallery_images[0]['image_path'] ?? 'https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?w=600'; ?>
                        <img src="<?php echo htmlspecialchars($img1); ?>" alt="Club Activity"
                            class="img-fluid rounded shadow-sm" style="height: 300px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-6 mt-5">
                        <?php $img2 = $gallery_images[1]['image_path'] ?? 'https://images.unsplash.com/photo-1526676037777-05a232554f77?w=600'; ?>
                        <img src="<?php echo htmlspecialchars($img2); ?>" alt="Club Activity"
                            class="img-fluid rounded shadow-sm" style="height: 300px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Messages from the Leadership</h2>
        <div class="row g-4">
            <?php if (empty($speeches)): ?>
                <div class="col-12 text-center text-muted">
                    <p>Leadership messages coming soon.</p>
                </div>
            <?php else: ?>
                <?php foreach ($speeches as $speech): ?>
                    <div class="col-lg-6">
                        <div
                            class="speech-card p-4 d-flex flex-column flex-md-row gap-4 h-100 shadow-sm border-0 bg-white rounded">
                            <div class="speech-img-wrapper text-center">
                                <img src="<?php echo htmlspecialchars($speech['image_path']); ?>" alt="Speaker"
                                    class="speech-img shadow-sm" style="object-fit: cover; width: 120px; height: 120px;">
                                <h5 class="mt-3 mb-0 fw-bold"><?php echo htmlspecialchars($speech['name']); ?></h5>
                                <span
                                    class="text-primary small fw-bold"><?php echo htmlspecialchars($speech['designation']); ?></span>
                            </div>
                            <div class="speech-content d-flex flex-column justify-content-center">
                                <i class="fas fa-quote-left text-muted opacity-25 fa-2x mb-2"></i>
                                <p class="fst-italic text-muted">"<?php echo nl2br(htmlspecialchars($speech['speech'])); ?>"</p>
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
        <h2 class="section-title text-center mb-5">Moments in History</h2>
        <div class="row g-3">
            <?php
            // Array of historical captions to match your original design
            $captions = [
                "First Inter-University Cup (2018)",
                "Campus Ground Inauguration (2019)",
                "Victory Celebration (2021)",
                "Annual Cricket Fest (2022)",
                "Winter Badminton Open (2023)",
                "Record Match Attendance (2024)"
            ];

            // Fetch images from index 2 to 7 (since 0 and 1 were used above)
            for ($i = 2; $i < 8; $i++):
                // Fallback to Unsplash if there aren't enough images in the DB
                $history_img = $gallery_images[$i]['image_path'] ?? 'https://images.unsplash.com/photo-1518605368461-1ee134dd722c?w=600';
                $caption_text = $captions[$i - 2] ?? "Memorable Moment";
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="history-img-wrapper">
                        <img src="<?php echo htmlspecialchars($history_img); ?>"
                            class="img-fluid rounded gallery-img shadow-sm" alt="History"
                            style="height: 250px; width: 100%; object-fit: cover;">
                        <div class="history-caption text-center mt-2 font-monospace small text-muted">
                            <?php echo $caption_text; ?>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>