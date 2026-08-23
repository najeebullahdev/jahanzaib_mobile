<?php
/**
 * PRODUCT DETAILS PAGE - Jahanzaib Mobile
 * Shows detailed information about a single product
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Product Details';

// Get product ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: " . BASE_URL . "/products.php");
    exit();
}

// Fetch product with category
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header("Location: " . BASE_URL . "/products.php");
    exit();
}

$pageTitle = $product['name'];

// Fetch related products (same category, excluding current)
$related = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? ORDER BY RAND() LIMIT 4");
$related->bind_param("ii", $product['category_id'], $id);
$related->execute();
$relatedProducts = $related->get_result();
$related->close();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header" style="padding: 3rem 0 2rem;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/products.php">Products</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="section-padding pt-4">
    <div class="container">
        <div class="row g-5">
            <!-- Product Image -->
            <div class="col-lg-6 fade-in">
                <div class="product-detail-img text-center">
                    <?php if ($product['image'] && imageExists($product['image'], 'products')): ?>
                        <img src="<?php echo getImageUrl($product['image'], 'products'); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             class="img-fluid">
                    <?php else: ?>
                        <div class="product-placeholder" style="height: 400px; border-radius: var(--radius-md);">
                            <i class="bi bi-phone" style="font-size: 5rem;"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6 fade-in">
                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($product['category_name']); ?></span>
                <h2 class="fw-bold mb-3" style="font-family: 'Poppins', sans-serif;"><?php echo htmlspecialchars($product['name']); ?></h2>
                
                <div class="mb-3">
                    <?php echo getStockBadge($product['stock_status']); ?>
                </div>

                <h3 class="text-primary fw-bold mb-4"><?php echo formatPrice($product['price']); ?></h3>

                <div class="mb-4">
                    <h6 class="fw-bold">Description</h6>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <div class="mb-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="detail-label">Category:</span>
                        <span><?php echo htmlspecialchars($product['category_name']); ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="detail-label">Availability:</span>
                        <span><?php echo ucfirst(str_replace('_', ' ', $product['stock_status'])); ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="detail-label">Added:</span>
                        <span><?php echo date('M d, Y', strtotime($product['created_at'])); ?></span>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <a href="https://wa.me/923001234567" class="btn btn-primary btn-lg px-4" target="_blank">
                        <i class="bi bi-whatsapp me-2"></i> Inquire Now
                    </a>
                    <a href="<?php echo BASE_URL; ?>/products.php" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-arrow-left me-2"></i> Back to Products
                    </a>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if ($relatedProducts->num_rows > 0): ?>
        <div class="mt-5 pt-5">
            <h4 class="fw-bold mb-4">Related Products</h4>
            <div class="row g-4">
                <?php while ($rel = $relatedProducts->fetch_assoc()): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <?php if ($rel['image'] && imageExists($rel['image'], 'products')): ?>
                                <img src="<?php echo getImageUrl($rel['image'], 'products'); ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>">
                            <?php else: ?>
                                <div class="product-placeholder"><i class="bi bi-phone"></i></div>
                            <?php endif; ?>
                            <span class="card-badge"><?php echo htmlspecialchars($rel['category_name']); ?></span>
                        </div>
                        <div class="card-body-custom">
                            <h6 class="card-title"><?php echo htmlspecialchars($rel['name']); ?></h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="card-price"><?php echo formatPrice($rel['price']); ?></span>
                                <a href="<?php echo BASE_URL; ?>/product-details.php?id=<?php echo $rel['id']; ?>" class="btn btn-sm btn-primary">View</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
