<?php
/**
 * ABOUT PAGE - Jahanzaib Mobile
 * Business story, mission, vision, team, and statistics
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'About Us';

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>About Jahanzaib Mobile</h1>
        <p>Your trusted mobile technology partner in Quetta since 2019</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">About Us</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Our Story -->
<section class="section-padding bg-surface">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 fade-in">
                <div class="about-image-wrapper text-center">
                    <div style="background: linear-gradient(160deg, var(--primary-light) 0%, #CCE0FF 100%); border-radius: var(--radius-xl); padding: 4rem 3rem; border: 1px solid rgba(0,102,255,0.1);">
                        <div style="width:100px;height:100px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;box-shadow:0 8px 24px rgba(0,102,255,0.2);">
                            <i class="bi bi-phone-fill" style="font-size: 2.5rem; color: white;"></i>
                        </div>
                        <h5 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:0.5rem;">Jahanzaib Mobile</h5>
                        <p style="color:var(--text-secondary);font-size:0.875rem;margin-bottom:1.5rem;">Serving Quetta with Quality</p>
                        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
                            <div style="background:white;border-radius:var(--radius-sm);padding:0.5rem 1rem;box-shadow:var(--shadow-xs);">
                                <div style="font-weight:700;color:var(--primary);font-size:1.1rem;">500+</div>
                                <div style="font-size:0.7rem;color:var(--text-muted);">Customers</div>
                            </div>
                            <div style="background:white;border-radius:var(--radius-sm);padding:0.5rem 1rem;box-shadow:var(--shadow-xs);">
                                <div style="font-weight:700;color:var(--primary);font-size:1.1rem;">200+</div>
                                <div style="font-size:0.7rem;color:var(--text-muted);">Products</div>
                            </div>
                            <div style="background:white;border-radius:var(--radius-sm);padding:0.5rem 1rem;box-shadow:var(--shadow-xs);">
                                <div style="font-weight:700;color:var(--primary);font-size:1.1rem;">5+</div>
                                <div style="font-size:0.7rem;color:var(--text-muted);">Years</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <h2 class="section-title" style="text-align: left;">Our Story</h2>
                <p style="color:var(--text-secondary);line-height:1.75;margin-bottom:1rem;">
                    Jahanzaib Mobile was founded in 2019 with a simple mission — to bring the latest mobile technology to the people of Quetta at fair prices, backed by exceptional customer service.
                </p>
                <p style="color:var(--text-secondary);line-height:1.75;margin-bottom:1rem;">
                    What started as a small shop on Jinnah Road has grown into one of Quetta's most trusted mobile retail and service destinations. We stock a wide range of smartphones from leading brands including Samsung, Xiaomi, Apple, and more, along with quality accessories and professional repair services.
                </p>
                <p style="color:var(--text-secondary);line-height:1.75;margin-bottom:1.5rem;">
                    Our team of skilled technicians and knowledgeable sales staff is dedicated to providing every customer with personalized attention and the best mobile solutions.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <div class="d-flex align-items-center" style="color:var(--text-primary);font-weight:500;font-size:0.9rem;">
                        <i class="bi bi-check-circle-fill me-2" style="color:var(--accent);"></i> Trusted by 500+ Customers
                    </div>
                    <div class="d-flex align-items-center" style="color:var(--text-primary);font-weight:500;font-size:0.9rem;">
                        <i class="bi bi-check-circle-fill me-2" style="color:var(--accent);"></i> Quality Guaranteed
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values -->
<section class="section-padding bg-light-custom">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 fade-in">
                <div class="feature-box h-100 bg-white rounded p-4">
                    <div class="feature-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h5>Our Mission</h5>
                    <p>To provide the people of Quetta with access to quality mobile technology, reliable repair services, and exceptional customer care — all at competitive prices.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="feature-box h-100 bg-white rounded p-4">
                    <div class="feature-icon">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <h5>Our Vision</h5>
                    <p>To become Quetta's leading mobile retail and service brand, recognized for quality, trust, and innovation in the local technology market.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in">
                <div class="feature-box h-100 bg-white rounded p-4">
                    <div class="feature-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h5>Our Values</h5>
                    <p>Honesty, quality, and customer-first approach. We believe in building long-term relationships through transparency and reliable service.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="section-padding">
    <div class="container">
        <div class="text-center fade-in mb-5">
            <h2 class="section-title">Our Achievements</h2>
            <p class="section-subtitle">Numbers that reflect our commitment to excellence</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stat-card">
                    <div class="stat-number" data-target="500">0</div>
                    <p class="fw-semibold text-muted mb-0">Happy Customers</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stat-card">
                    <div class="stat-number" data-target="200">0</div>
                    <p class="fw-semibold text-muted mb-0">Products Available</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stat-card">
                    <div class="stat-number" data-target="300">0</div>
                    <p class="fw-semibold text-muted mb-0">Repairs Completed</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="stat-card">
                    <div class="stat-number" data-target="5">0</div>
                    <p class="fw-semibold text-muted mb-0">Years of Service</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section-padding bg-light-custom">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Meet Our Team</h2>
            <p class="section-subtitle">Dedicated professionals committed to your satisfaction</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h5 class="fw-bold">Jahanzaib Khan</h5>
                    <p class="text-primary fw-semibold small mb-2">Founder & CEO</p>
                    <p class="text-muted small">Leading Jahanzaib Mobile with a vision to bring the best mobile technology to Quetta.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="bi bi-tools"></i>
                    </div>
                    <h5 class="fw-bold">Senior Technician</h5>
                    <p class="text-primary fw-semibold small mb-2">Head of Repairs</p>
                    <p class="text-muted small">Expert in mobile diagnostics, screen replacement, and software solutions with 8+ years experience.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5 class="fw-bold">Sales Team</h5>
                    <p class="text-primary fw-semibold small mb-2">Customer Support</p>
                    <p class="text-muted small">Knowledgeable staff ready to help you find the perfect phone, accessory, or service solution.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding">
    <div class="container">
        <div class="text-center fade-in">
            <h2 class="section-title">Why Quetta Trusts Us</h2>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="d-flex align-items-start p-3">
                    <i class="bi bi-shield-check text-primary fs-3 me-3 mt-1"></i>
                    <div>
                        <h6 class="fw-bold">Genuine Products</h6>
                        <p class="text-muted small mb-0">All products come with official warranty and authenticity guarantee.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="d-flex align-items-start p-3">
                    <i class="bi bi-currency-dollar text-primary fs-3 me-3 mt-1"></i>
                    <div>
                        <h6 class="fw-bold">Fair Pricing</h6>
                        <p class="text-muted small mb-0">Transparent pricing with no hidden fees. Best value for your money.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="d-flex align-items-start p-3">
                    <i class="bi bi-clock-history text-primary fs-3 me-3 mt-1"></i>
                    <div>
                        <h6 class="fw-bold">Quick Service</h6>
                        <p class="text-muted small mb-0">Most repairs completed within the same day. Your time matters to us.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="d-flex align-items-start p-3">
                    <i class="bi bi-arrow-return-left text-primary fs-3 me-3 mt-1"></i>
                    <div>
                        <h6 class="fw-bold">Return Policy</h6>
                        <p class="text-muted small mb-0"> hassle-free return and exchange policy for your peace of mind.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="d-flex align-items-start p-3">
                    <i class="bi bi-geo-alt text-primary fs-3 me-3 mt-1"></i>
                    <div>
                        <h6 class="fw-bold">Prime Location</h6>
                        <p class="text-muted small mb-0">Conveniently located on Jinnah Road, easily accessible from anywhere in Quetta.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in">
                <div class="d-flex align-items-start p-3">
                    <i class="bi bi-laptop text-primary fs-3 me-3 mt-1"></i>
                    <div>
                        <h6 class="fw-bold">Online Presence</h6>
                        <p class="text-muted small mb-0">Browse our catalog online and visit us in-store for the best experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
