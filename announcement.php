<?php 
session_start();
require 'database.php';

// Set the correct timezone for accurate time comparisons
date_default_timezone_set('Asia/Dhaka');

// Get the exact current Date AND Time
$current_datetime = date('Y-m-d H:i:s');

// Fetch the SINGLE closest Upcoming Event
$stmtUpcoming = $conn->prepare("
    SELECT * FROM announcements 
    WHERE CONCAT(event_date, ' ', event_time) > ? 
    ORDER BY event_date ASC, event_time ASC 
    LIMIT 1
");
$stmtUpcoming->execute([$current_datetime]);
$featured_event = $stmtUpcoming->fetch(PDO::FETCH_ASSOC);

// Fetch all Past Events
$stmtPast = $conn->prepare("
    SELECT * FROM announcements 
    WHERE CONCAT(event_date, ' ', event_time) <= ? 
    ORDER BY event_date DESC, event_time DESC
");
$stmtPast->execute([$current_datetime]);
$past_events = $stmtPast->fetchAll(PDO::FETCH_ASSOC);

include 'navbar.php'; 
?>

<header class="page-header dynamic-header overflow-hidden d-flex align-items-center justify-content-center">
    <img src="img/announcementBG.jpg"
        alt="Announcements Background" class="header-bg-img">
    <div class="header-overlay"></div>
    <div class="container text-center text-white position-relative z-1">
        <h1 class="display-4 fw-bold">Club Announcements</h1>
        <p class="lead">Stay tuned for upcoming tournaments and recent news.</p>
    </div>
</header>

<section class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Upcoming Event</h2>

        <?php if ($featured_event):
            $img_path = !empty($featured_event['image_path']) ? $featured_event['image_path'] : 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=800';
            ?>
            <div class="card border-0 shadow-lg overflow-hidden featured-event-card">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-6">
                        <img src="<?php echo htmlspecialchars($img_path); ?>" class="img-fluid w-100 h-100 object-fit-cover"
                            alt="Featured Event Banner" style="min-height: 400px;">
                    </div>
                    <div class="col-lg-6">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center mb-3">
                                <span class="badge bg-danger me-2 px-3 py-2">LIVE</span>
                                <span class="text-muted"><i
                                        class="fas fa-calendar-alt me-2 text-primary"></i><?php echo date("F d, Y", strtotime($featured_event['event_date'])); ?></span>
                            </div>
                            <h3 class="card-title fw-bold text-primary mb-3">
                                <?php echo htmlspecialchars($featured_event['title']); ?></h3>
                            <p class="card-text text-muted mb-4">
                                <?php echo nl2br(htmlspecialchars($featured_event['description'])); ?></p>

                            <ul class="list-unstyled mb-4">
                                <li class="mb-2"><i
                                        class="fas fa-map-marker-alt text-secondary me-2"></i><strong>Venue:</strong>
                                    <?php echo htmlspecialchars($featured_event['venue']); ?></li>
                                <li><i class="fas fa-clock text-secondary me-2"></i><strong>Time:</strong>
                                    <?php echo date("h:i A", strtotime($featured_event['event_time'])); ?></li>
                            </ul>

                            <input type="hidden" id="countdown-target"
                                value="<?php echo $featured_event['event_date'] . 'T' . $featured_event['event_time']; ?>">

                            <div class="countdown-wrapper d-flex gap-3 mb-4" id="event-countdown">
                                <div class="countdown-box"><span class="countdown-number" id="days">00</span><span
                                        class="countdown-label">Days</span></div>
                                <div class="countdown-box"><span class="countdown-number" id="hours">00</span><span
                                        class="countdown-label">Hours</span></div>
                                <div class="countdown-box"><span class="countdown-number" id="minutes">00</span><span
                                        class="countdown-label">Mins</span></div>
                                <div class="countdown-box"><span class="countdown-number" id="seconds">00</span><span
                                        class="countdown-label">Secs</span></div>
                            </div>

                            <?php if (!empty($featured_event['form_link'])): ?>
                                <a href="<?php echo htmlspecialchars($featured_event['form_link']); ?>" target="_blank"
                                    class="btn btn-primary px-4 py-2 fw-bold">Register Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <p class="text-muted lead">No upcoming events at the moment. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <h2 class="section-title text-center mb-5">Concluded Events</h2>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php if (empty($past_events)): ?>
                <div class="col-12 text-center w-100">
                    <p class="text-muted">No past events to display.</p>
                </div>
            <?php else: ?>
                <?php foreach ($past_events as $past):
                    $p_img = !empty($past['image_path']) ? $past['image_path'] : 'https://images.unsplash.com/photo-1551280857-2b9bbe5240ce?w=600';
                    ?>
                    <div class="col">
                        <div class="card post-card h-100 border-0 shadow-sm past-event-card">
                            <div class="position-relative">
                                <img src="<?php echo htmlspecialchars($p_img); ?>" class="card-img-top" alt="Past Event"
                                    style="height: 200px; object-fit: cover;">
                                <div class="ended-badge">ENDED</div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="text-muted small mb-2"><i
                                        class="far fa-calendar-alt me-2"></i><?php echo date("M d, Y", strtotime($past['event_date'])); ?></span>
                                <h5 class="card-title"><?php echo htmlspecialchars($past['title']); ?></h5>
                                <p class="card-text small text-muted">
                                    <?php echo htmlspecialchars(substr($past['description'], 0, 80)) . '...'; ?></p>

                                <a href="gallery.php" class="btn btn-outline-secondary btn-sm mt-auto w-50">View Gallery</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>