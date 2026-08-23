<?php $currentPage = getCurrentPage(); ?>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>/index.php">
            <span class="brand-icon"><i class="bi bi-phone-fill"></i></span>
            <span class="brand-text">
                <span class="brand-name">Jahanzaib</span>
                <span class="brand-sub">Mobile</span>
            </span>
        </a>
        
        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage === 'index' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage === 'about' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage === 'products' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/products.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage === 'gallery' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage === 'contact' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/contact.php">Contact</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link nav-cta" href="https://wa.me/923001234567" target="_blank">
                        <i class="bi bi-whatsapp me-1"></i> WhatsApp Us
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
