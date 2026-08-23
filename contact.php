<?php
/**
 * CONTACT PAGE - Jahanzaib Mobile
 * Contact form with validation, business info, and map placeholder
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Us';

$formSuccess = '';
$formError = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    // Server-side validation
    $errors = [];
    if (strlen($name) < 2) $errors[] = "Name must be at least 2 characters.";
    if (!validateEmail($email)) $errors[] = "Please enter a valid email address.";
    if (strlen($subject) < 3) $errors[] = "Subject must be at least 3 characters.";
    if (strlen($message) < 10) $errors[] = "Message must be at least 10 characters.";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

        if ($stmt->execute()) {
            $formSuccess = "Thank you for contacting us! We will get back to you shortly.";
            $name = $email = $phone = $subject = $message = '';
        } else {
            $formError = "Something went wrong. Please try again later.";
        }
        $stmt->close();
    } else {
        $formError = implode(' ', $errors);
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We would love to hear from you. Reach out to us anytime!</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Contact Us</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="section-padding pb-0">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="contact-info-card text-center">
                    <div class="contact-icon mx-auto">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h6 class="fw-bold">Our Address</h6>
                    <p class="text-muted small mb-0">Shop #12, Main Boulevard, Jinnah Road, Quetta, Balochistan</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="contact-info-card text-center">
                    <div class="contact-icon mx-auto">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h6 class="fw-bold">Phone</h6>
                    <p class="text-muted small mb-1"><a href="https://wa.me/923001234567" class="text-muted text-decoration-none" target="_blank">+92 300 1234567</a></p>
                    <p class="text-muted small mb-0"><a href="https://wa.me/923331234567" class="text-muted text-decoration-none" target="_blank">+92 333 1234567</a></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="contact-info-card text-center">
                    <div class="contact-icon mx-auto">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h6 class="fw-bold">Email</h6>
                    <p class="text-muted small mb-0"><a href="mailto:info@jahanzaibmobile.com" class="text-muted text-decoration-none">info@jahanzaibmobile.com</a></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-in">
                <div class="contact-info-card text-center">
                    <div class="contact-icon mx-auto">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <h6 class="fw-bold">Business Hours</h6>
                    <p class="text-muted small mb-0">Mon - Sat: 10:00 AM - 9:00 PM<br>Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Map -->
<section class="section-padding" style="padding-bottom: 5rem; margin-bottom: 0;">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7 fade-in">
                <div class="contact-form-card">
                    <h4 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1.5rem;">Send Us a Message</h4>
                    
                    <?php if ($formSuccess): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i><?php echo $formSuccess; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($formError): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo $formError; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form id="contactForm" method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="contactName" name="name" placeholder="Your name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="contactEmail" name="email" placeholder="your@email.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contactPhone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="contactPhone" name="phone" placeholder="+92 300 1234567" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="contactSubject" class="form-label">Subject *</label>
                                <input type="text" class="form-control" id="contactSubject" name="subject" placeholder="How can we help?" value="<?php echo htmlspecialchars($subject ?? ''); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="contactMessage" class="form-label">Message *</label>
                                <textarea class="form-control" id="contactMessage" name="message" rows="5" placeholder="Write your message here..." required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-primary-custom" style="border:none;padding:0.8rem 2rem;">
                                    <i class="bi bi-send"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Map & Info -->
            <div class="col-lg-5 fade-in">
                <!-- Map Placeholder -->
                <div class="overflow-hidden mb-4" style="height: 250px; background: var(--surface-muted); border-radius: var(--radius-lg); border: 1px solid var(--border-light);">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3401.4!2d67.0!3d30.18!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sQuetta!5e0!3m2!1sen!2spk!4v1" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <!-- Quick Contact -->
                <div class="contact-info-card mb-0">
                    <h6 style="font-family:var(--font-display);font-weight:600;color:var(--text-primary);margin-bottom:1rem;">Quick Contact</h6>
                    <div class="d-flex align-items-center mb-3" style="gap:12px;">
                        <div style="width:40px;height:40px;background:#DCFCE7;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-whatsapp" style="color:#16A34A;font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:1px;">WhatsApp</div>
                            <div style="font-weight:600;color:var(--text-primary);font-size:0.9rem;">+92 300 1234567</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3" style="gap:12px;">
                        <div style="width:40px;height:40px;background:var(--primary-light);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-telephone" style="color:var(--primary);font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:1px;">Call Us</div>
                            <div style="font-weight:600;color:var(--text-primary);font-size:0.9rem;">+92 300 1234567</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center" style="gap:12px;">
                        <div style="width:40px;height:40px;background:#FEF2F2;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-envelope" style="color:#DC2626;font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:1px;">Email</div>
                            <div style="font-weight:600;color:var(--text-primary);font-size:0.9rem;">info@jahanzaibmobile.com</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
