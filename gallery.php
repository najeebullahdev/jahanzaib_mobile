<?php
/**
 * GALLERY PAGE - Jahanzaib Mobile
 * Displays gallery images managed by admin
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Gallery';

// Fetch all gallery items
$gallery = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");

// Get unique categories for filtering
$galleryCats = $conn->query("SELECT DISTINCT category FROM gallery ORDER BY category");

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Our Gallery</h1>
        <p>Explore our store, products, and service center</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Gallery</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Gallery Section -->
<section class="section-padding">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="text-center mb-4 fade-in">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php while ($cat = $galleryCats->fetch_assoc()): ?>
                <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat['category']); ?>"><?php echo ucfirst(htmlspecialchars($cat['category'])); ?></button>
            <?php endwhile; ?>
        </div>

        <!-- Gallery Grid -->
        <div class="row g-3">
            <?php if ($gallery->num_rows > 0): ?>
                <?php while ($item = $gallery->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6 fade-in gallery-item-wrapper" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                    <div class="gallery-item" data-title="<?php echo htmlspecialchars($item['title']); ?>">
                        <?php if ($item['image'] && imageExists($item['image'], 'gallery')): ?>
                            <img src="<?php echo getImageUrl($item['image'], 'gallery'); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        <?php else: ?>
                            <div class="product-placeholder"><i class="bi bi-image"></i></div>
                        <?php endif; ?>
                        <div class="gallery-overlay">
                            <h6><?php echo htmlspecialchars($item['title']); ?></h6>
                            <p><?php echo htmlspecialchars(ucfirst($item['category'])); ?></p>
                            <?php if ($item['description']): ?>
                                <p class="small"><?php echo htmlspecialchars(truncate($item['description'], 60)); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-images"></i>
                        <h5>Gallery Coming Soon</h5>
                        <p>We are adding more photos. Check back later!</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Gallery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-white fw-bold"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img src="" class="img-fluid rounded" alt="Gallery Image" style="max-height: 70vh;">
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('.filter-btn').click(function() {
        var filter = $(this).data('filter');
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        if (filter === 'all') {
            $('.gallery-item-wrapper').fadeIn(300);
        } else {
            $('.gallery-item-wrapper').each(function() {
                if ($(this).data('category') === filter) {
                    $(this).fadeIn(300);
                } else {
                    $(this).fadeOut(300);
                }
            });
        }
    });
});
</script>
