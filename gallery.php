<?php 
session_start();
require 'database.php';

// Fetch gallery images from the database, newest first
$stmt = $conn->prepare("SELECT * FROM gallery ORDER BY created_at DESC");
$stmt->execute();
$gallery_images = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'navbar.php'; 
?>

    <header class="page-header dynamic-header overflow-hidden d-flex align-items-center justify-content-center">
        <img src="img/galleryBG.jpg"
            alt="Gallery Background" class="header-bg-img">
        <div class="header-overlay"></div>
        <div class="container text-center text-white position-relative z-1">
            <h1 class="display-4 fw-bold">Photo Gallery</h1>
            <p class="lead">Capturing the unforgettable moments of our champions.</p>
        </div>
    </header>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Club Memories</h2>
                <p class="text-muted mt-2">Click on any image to view it in full screen.</p>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 gallery-grid">

                <?php if(empty($gallery_images)): ?>
                    <div class="col-12 text-center w-100">
                        <p class="text-muted">No images have been added to the gallery yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($gallery_images as $img): ?>
                        <div class="col">
                            <div class="gallery-img-container shadow-sm overflow-hidden rounded">
                                <img src="<?php echo htmlspecialchars($img['image_path']); ?>"
                                    class="img-fluid gallery-grid-img" 
                                    alt="Gallery Image" 
                                    data-bs-toggle="modal"
                                    data-bs-target="#galleryModal"
                                    data-img-src="<?php echo htmlspecialchars($img['image_path']); ?>"
                                    style="width: 100%; height: 250px; object-fit: cover; cursor: pointer;">
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <?php if(count($gallery_images) > 12): ?>
                <div class="text-center mt-5">
                    <button class="btn btn-outline-primary px-4 py-2">Load More Images</button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body text-center position-relative p-0">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                        data-bs-dismiss="modal" aria-label="Close" style="z-index: 1055; background-color: rgba(0,0,0,0.5);"></button>
                    <img src="" id="lightboxImage" class="img-fluid rounded shadow-lg" alt="Enlarged Gallery Image"
                        style="max-height: 90vh; object-fit: contain; width: auto; margin: 0 auto;">
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>