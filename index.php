<?php
/**
 * HOME PAGE - Jahanzaib Mobile
 * Main landing page with hero, featured products, services, and CTAs
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';

// Fetch featured products
$featuredProducts = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 ORDER BY p.created_at DESC LIMIT 4");

// Fetch services
$services = $conn->query("SELECT * FROM services WHERE is_active = 1 ORDER BY created_at DESC LIMIT 4");

// Fetch categories count
$catCount = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc();
$prodCount = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
$servCount = $conn->query("SELECT COUNT(*) as total FROM services")->fetch_assoc();

// Fetch recent gallery items
$galleryItems = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 6");

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <span class="hero-badge"><i class="bi bi-geo-alt-fill"></i> Quetta, Balochistan</span>
                    <h1 class="hero-title">
                        Your Trusted <span class="highlight">Mobile Partner</span> in Quetta
                    </h1>
                    <p class="hero-text">
                        Discover the latest smartphones, premium accessories, and expert repair services at Jahanzaib Mobile. Quality products, trusted service, and competitive prices.
                    </p>
                    <div class="hero-buttons">
                        <a href="<?php echo BASE_URL; ?>/products.php" class="btn-primary-custom">
                            <i class="bi bi-shop"></i> Explore Products
                        </a>
                        <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-outline-custom">
                            <i class="bi bi-chat-dots"></i> Get in Touch
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <h3><?php echo $prodCount['total']; ?>+</h3>
                            <p>Products</p>
                        </div>
                        <div class="hero-stat">
                            <h3><?php echo $servCount['total']; ?>+</h3>
                            <p>Services</p>
                        </div>
                        <div class="hero-stat">
                            <h3>5+</h3>
                            <p>Years</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-image text-center">
                    <div class="hero-visual">
                        <div style="width:320px;height:320px;border-radius:50%;background:radial-gradient(circle, rgba(0,102,255,0.15) 0%, rgba(0,102,255,0.03) 60%, transparent 80%);display:flex;align-items:center;justify-content:center;margin:0 auto;position:relative;">
                            <div style="width:220px;height:220px;border-radius:50%;background:radial-gradient(circle, rgba(0,102,255,0.12) 0%, transparent 70%);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-phone-fill" style="font-size: 6rem; color: rgba(0,102,255,0.6); filter: drop-shadow(0 8px 24px rgba(0,102,255,0.3));"></i>
                            </div>
                            <div style="position:absolute;top:20px;right:30px;background:rgba(0,196,140,0.15);border:1px solid rgba(0,196,140,0.25);border-radius:var(--radius-sm);padding:8px 14px;display:flex;align-items:center;gap:6px;">
                                <i class="bi bi-shield-check" style="color:#00C48C;font-size:0.9rem;"></i>
                                <span style="color:#00C48C;font-size:0.75rem;font-weight:600;">Verified Quality</span>
                            </div>
                            <div style="position:absolute;bottom:30px;left:20px;background:rgba(255,255,255,0.1);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.1);border-radius:var(--radius-sm);padding:8px 14px;display:flex;align-items:center;gap:6px;">
                                <i class="bi bi-tools" style="color:#6CB4FF;font-size:0.9rem;"></i>
                                <span style="color:rgba(255,255,255,0.8);font-size:0.75rem;font-weight:500;">Expert Repair</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section-padding bg-light-custom">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Handpicked smartphones and accessories at the best prices in Quetta</p>
        </div>
        
        <div class="row g-4">
            <?php if ($featuredProducts->num_rows > 0): ?>
                <?php while ($product = $featuredProducts->fetch_assoc()): ?>
                <div class="col-lg-3 col-md-6 fade-in product-item" data-category="<?php echo $product['category_id']; ?>">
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
                            <p class="card-text"><?php echo htmlspecialchars(truncate($product['description'], 80)); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="card-price"><?php echo formatPrice($product['price']); ?></span>
                                <a href="<?php echo BASE_URL; ?>/product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">View</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-box-seam"></i>
                        <p>Products coming soon!</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4 fade-in">
            <a href="<?php echo BASE_URL; ?>/products.php" class="btn-primary-custom">
                <i class="bi bi-grid"></i> View All Products
            </a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Professional mobile repair and maintenance services by skilled technicians</p>
        </div>
        
        <div class="row g-4">
            <?php if ($services->num_rows > 0): ?>
                <?php while ($service = $services->fetch_assoc()): ?>
                <div class="col-lg-3 col-md-6 fade-in">
                    <div class="service-card p-4 text-center h-100">
                        <div class="service-icon-box mx-auto">
                            <i class="bi <?php echo htmlspecialchars($service['icon']); ?>"></i>
                        </div>
                        <h5 class="fw-bold"><?php echo htmlspecialchars($service['name']); ?></h5>
                        <p class="text-muted small mb-3"><?php echo htmlspecialchars(truncate($service['description'], 100)); ?></p>
                        <?php if ($service['price']): ?>
                            <span class="fw-bold text-primary"><?php echo formatPrice($service['price']); ?></span>
                        <?php else: ?>
                            <span class="fw-bold text-primary">Contact for Price</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4 fade-in">
            <a href="<?php echo BASE_URL; ?>/products.php#services" class="btn-primary-custom">
                <i class="bi bi-tools"></i> All Services
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding bg-light-custom">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Why Choose Us</h2>
            <p class="section-subtitle">We are committed to providing the best mobile solutions in Quetta</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <h5>Authentic Products</h5>
                    <p>100% genuine products with manufacturer warranty and quality guarantee.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h5>Best Prices</h5>
                    <p>Competitive pricing with no hidden charges. Best deals in the market.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-tools"></i>
                    </div>
                    <h5>Expert Repair</h5>
                    <p>Skilled technicians with years of experience in mobile repair services.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5>Customer Support</h5>
                    <p>Dedicated after-sales support to ensure your complete satisfaction.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
<section class="section-padding">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Our Store</h2>
            <p class="section-subtitle">Take a look at our professional showroom and service center</p>
        </div>
        
        <div class="row g-3">
            <?php if ($galleryItems->num_rows > 0): ?>
                <?php while ($item = $galleryItems->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="gallery-item">
                        <?php if ($item['image'] && imageExists($item['image'], 'gallery')): ?>
                            <img src="<?php echo getImageUrl($item['image'], 'gallery'); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        <?php else: ?>
                            <div class="product-placeholder"><i class="bi bi-image"></i></div>
                        <?php endif; ?>
                        <div class="gallery-overlay">
                            <h6><?php echo htmlspecialchars($item['title']); ?></h6>
                            <p><?php echo htmlspecialchars($item['category']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4 fade-in">
            <a href="<?php echo BASE_URL; ?>/gallery.php" class="btn-primary-custom">
                <i class="bi bi-images"></i> View Full Gallery
            </a>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="section-padding" style="background: linear-gradient(160deg, #050C18 0%, #0A1628 40%, #0D1F3C 100%); color: white;">
    <div class="container text-center fade-in">
        <h2 class="fw-bold mb-3" style="font-family: var(--font-display); font-size: 2rem; letter-spacing: -0.02em; color: #FFFFFF !important;">Ready to Get Started?</h2>
        <p class="mb-4" style="color: var(--text-on-dark-muted); max-width: 500px; margin: 0 auto; font-size: 1rem;">
            Visit our store in Quetta or contact us today. We are here to help you find the perfect mobile solution.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-primary-custom">
                <i class="bi bi-envelope"></i> Contact Us
            </a>
            <a href="https://wa.me/923001234567" class="btn-outline-custom" target="_blank">
                <i class="bi bi-whatsapp"></i> WhatsApp Us
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
