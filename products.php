<?php
/**
 * PRODUCTS PAGE - Jahanzaib Mobile
 * Displays all products with category filtering and search
 * Also displays services section
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Products & Services';

// Fetch all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");

// Fetch all products with category info
$products = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");

// Fetch all active services
$services = $conn->query("SELECT * FROM services WHERE is_active = 1 ORDER BY created_at DESC");

// Get category filter if set
$filterCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Products & Services</h1>
        <p>Browse our extensive collection of mobile products and professional services</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Products & Services</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Products Section -->
<section class="section-padding" id="products">
    <div class="container">
        <div class="text-center fade-in" style="margin-bottom: 2.5rem;">
            <h2 class="section-title">Our Products</h2>
            <p class="section-subtitle">Find the best smartphones, accessories, and mobile gear at competitive prices</p>
        </div>

        <!-- Search & Filter -->
        <div class="row mb-4 fade-in">
            <div class="col-md-6 mb-3 mb-md-0">
                <input type="text" id="productSearch" class="search-box" placeholder="Search products...">
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                    <button class="filter-btn <?php echo !$filterCategory ? 'active' : ''; ?>" data-filter="all">All</button>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <button class="filter-btn <?php echo $filterCategory == $cat['id'] ? 'active' : ''; ?>" data-filter="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></button>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            <?php if ($products->num_rows > 0): ?>
                <?php while ($product = $products->fetch_assoc()): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 fade-in product-item" data-category="<?php echo $product['category_id']; ?>">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <?php if ($product['image'] && imageExists($product['image'], 'products')): ?>
                                <img src="<?php echo getImageUrl($product['image'], 'products'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <div class="product-placeholder"><i class="bi bi-phone"></i></div>
                            <?php endif; ?>
                            <span class="card-badge"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        </div>
                        <div class="card-body-custom">
                            <h6 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                            <p class="card-text small"><?php echo htmlspecialchars(truncate($product['description'], 80)); ?></p>
                            <div class="mb-2"><?php echo getStockBadge($product['stock_status']); ?></div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="card-price"><?php echo formatPrice($product['price']); ?></span>
                                <a href="<?php echo BASE_URL; ?>/product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-box-seam"></i>
                        <h5>No Products Found</h5>
                        <p>We are updating our inventory. Check back soon!</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding bg-light-custom" id="services">
    <div class="container">
        <div class="text-center fade-in" style="margin-bottom: 2.5rem;">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Professional mobile repair and maintenance services by expert technicians</p>
        </div>

        <div class="row g-4">
            <?php if ($services->num_rows > 0): ?>
                <?php while ($service = $services->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6 fade-in service-item">
                    <div class="service-card p-4 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="service-icon-box flex-shrink-0" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                <i class="bi <?php echo htmlspecialchars($service['icon']); ?>"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($service['name']); ?></h5>
                                <p class="text-muted small mb-2"><?php echo htmlspecialchars($service['description']); ?></p>
                                <?php if ($service['price']): ?>
                                    <span class="fw-bold text-primary"><?php echo formatPrice($service['price']); ?></span>
                                <?php else: ?>
                                    <span class="fw-bold text-primary">Contact for Quote</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- Service CTA -->
        <div class="text-center mt-5 fade-in">
            <div style="background: linear-gradient(160deg, #050C18 0%, #0A1628 40%, #0D1F3C 100%); color: white; border-radius: var(--radius-xl); padding: 3rem 2rem;">
                <h4 class="fw-bold mb-2" style="font-family: var(--font-display); color: #FFFFFF;">Need a Repair?</h4>
                <p class="mb-3" style="color: var(--text-on-dark-muted); max-width: 450px; margin: 0 auto;">Bring your device to our store or call us for a free diagnosis.</p>
                <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-primary-custom">
                    <i class="bi bi-telephone"></i> Contact Us Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
