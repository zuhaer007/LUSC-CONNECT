<?php 
session_start();
require 'database.php';

// Fetch all events, ordered by newest first
$stmt = $conn->prepare("SELECT * FROM events ORDER BY created_at DESC");
$stmt->execute();
$all_events = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'navbar.php'; 
?>

    <header class="page-header events-header-bg d-flex align-items-center justify-content-center">
        <div class="container text-center text-white position-relative z-1">
            <h1 class="display-4 fw-bold">Club Events</h1>
            <p class="lead">Stay updated with our latest tournaments, matches, and activities.</p>
        </div>
        <div class="header-overlay"></div>
    </header>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">All Recent Events</h2>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">

                <?php if(empty($all_events)): ?>
                    <div class="col-12 text-center w-100">
                        <p class="text-muted">No events have been uploaded yet. Check back soon!</p>
                    </div>
                <?php else: ?>
                    <?php foreach($all_events as $event): ?>
                    <div class="col">
                        <div class="card event-card h-100 shadow-sm border-0">
                            <img src="<?php echo htmlspecialchars($event['image_path']); ?>" class="card-img-top" alt="Event Image" style="object-fit: cover; height: 200px;">
                            <div class="card-body d-flex flex-column text-center">
                                <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                
                                <?php if(!empty($event['social_link'])): ?>
                                    <a href="<?php echo htmlspecialchars($event['social_link']); ?>" target="_blank" class="btn btn-outline-primary btn-sm mt-auto mx-auto w-75">View More</a>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary btn-sm mt-auto mx-auto w-75" disabled>Coming Soon</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <?php if(count($all_events) > 12): ?>
            <nav aria-label="Events page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
            <?php endif; ?>
            
        </div>
    </section>

<?php include 'footer.php'; ?>