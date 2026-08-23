<?php
/**
 * ADMIN HEADER
 * Common header for all admin panel pages
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();
$currentPageAdmin = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($adminPageTitle) ? $adminPageTitle . ' | Admin' : 'Admin Panel'; ?> | Jahanzaib Mobile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center">
                <div style="width:34px;height:34px;background:linear-gradient(135deg, var(--primary) 0%, #3B8BFF 100%);border-radius:var(--radius-xs);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-phone-fill" style="color:white;font-size:0.95rem;"></i>
                </div>
                <div style="margin-left:10px;">
                    <h5 style="color:white;font-weight:700;margin-bottom:0;font-size:0.85rem;">Jahanzaib Mobile</h5>
                    <small style="color:rgba(255,255,255,0.35);font-size:0.7rem;">Admin Panel</small>
                </div>
            </div>
        </div>
        
        <nav class="nav flex-column px-2">
            <a class="nav-link <?php echo $currentPageAdmin === 'dashboard' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?php echo $currentPageAdmin === 'products' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/products.php">
                <i class="bi bi-box-seam"></i> Products
            </a>
            <a class="nav-link <?php echo $currentPageAdmin === 'services' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/services.php">
                <i class="bi bi-tools"></i> Services
            </a>
            <a class="nav-link <?php echo $currentPageAdmin === 'gallery' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/gallery.php">
                <i class="bi bi-images"></i> Gallery
            </a>
            <a class="nav-link <?php echo $currentPageAdmin === 'messages' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/admin/messages.php">
                <i class="bi bi-envelope"></i> Messages
            </a>
            
            <hr class="border-secondary my-2">
            
            <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php" target="_blank">
                <i class="bi bi-globe"></i> View Website
            </a>
            <a class="nav-link text-danger" href="<?php echo BASE_URL; ?>/admin/logout.php">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-content">
        <!-- Top Bar -->
        <div class="admin-topbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-outline-secondary me-3 d-lg-none" id="sidebarToggle" style="border-radius:var(--radius-xs);font-size:1rem;">
                    <i class="bi bi-list"></i>
                </button>
                <h5 style="margin:0;font-family:var(--font-display);font-weight:600;font-size:1.1rem;color:var(--text-primary);"><?php echo isset($adminPageTitle) ? $adminPageTitle : 'Dashboard'; ?></h5>
            </div>
            <div class="d-flex align-items-center">
                <span style="color:var(--text-muted);font-size:0.85rem;font-weight:500;">
                    <i class="bi bi-person-circle me-1"></i>
                    <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
                </span>
            </div>
        </div>
        
        <!-- Flash Messages -->
        <?php displayFlash(); ?>
        
        <div class="container-fluid">
