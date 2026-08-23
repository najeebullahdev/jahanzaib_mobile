<?php
/**
 * Helper Functions
 * Common utility functions used throughout the application
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if admin is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Require admin to be logged in, redirect to login if not
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "/admin/login.php");
        exit();
    }
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8'));
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message HTML
 */
function displayFlash() {
    $flash = getFlash();
    if ($flash) {
        $type = $flash['type'] === 'success' ? 'success' : 'danger';
        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">';
        echo $flash['message'];
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

/**
 * Format price in PKR
 */
function formatPrice($price) {
    return 'Rs. ' . number_format($price, 0);
}

/**
 * Get stock status badge HTML
 */
function getStockBadge($status) {
    $labels = [
        'in_stock' => '<span class="badge bg-success">In Stock</span>',
        'out_of_stock' => '<span class="badge bg-danger">Out of Stock</span>',
        'pre_order' => '<span class="badge bg-warning text-dark">Pre-Order</span>'
    ];
    return $labels[$status] ?? '<span class="badge bg-secondary">Unknown</span>';
}

/**
 * Validate email address
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Get a safe file extension from upload
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Validate image file
 */
function validateImage($file) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'File upload error.'];
    }

    if ($file['size'] > $maxSize) {
        return ['valid' => false, 'error' => 'File size must be less than 5MB.'];
    }

    $ext = getFileExtension($file['name']);
    if (!in_array($ext, $allowedExtensions)) {
        return ['valid' => false, 'error' => 'Only JPG, PNG, GIF, and WebP files are allowed.'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedTypes)) {
        return ['valid' => false, 'error' => 'Invalid file type.'];
    }

    return ['valid' => true];
}

require_once __DIR__ . '/../config/cloudinary_upload.php';

/**
 * Upload image to Cloudinary (replaces local upload)
 */
function uploadImage($file, $directory) {
    $folderMap = [
        PRODUCTS_DIR  => 'jahanzaib_mobile/products',
        GALLERY_DIR   => 'jahanzaib_mobile/gallery',
        SERVICES_DIR  => 'jahanzaib_mobile/services',
    ];
    $folder = $folderMap[$directory] ?? 'jahanzaib_mobile/misc';

    $result = cloudinary_upload($file, $folder);
    if ($result['success']) {
        return ['success' => true, 'filename' => $result['url']];
    }
    return ['success' => false, 'error' => $result['error']];
}

/**
 * Delete image — Cloudinary (by public_id or URL) or legacy local file
 */
function deleteImage($imageValue) {
    if (empty($imageValue)) return false;

    if (is_cloudinary_url($imageValue)) {
        $pid = cloudinary_extract_public_id($imageValue);
        if ($pid) return cloudinary_delete($pid);
        return false;
    }

    if (is_local_filename($imageValue)) {
        foreach ([PRODUCTS_DIR, GALLERY_DIR, SERVICES_DIR] as $dir) {
            $path = $dir . $imageValue;
            if (file_exists($path)) {
                return unlink($path);
            }
        }
    }
    return false;
}

/**
 * Get the display URL for an image value stored in the database
 */
function getImageUrl($imageValue, $type = 'products') {
    if (empty($imageValue)) return '';

    if (is_cloudinary_url($imageValue)) {
        return $imageValue;
    }

    $imagesDir = __DIR__ . '/../assets/images/';
    if (file_exists($imagesDir . $imageValue)) {
        return BASE_URL . '/assets/images/' . htmlspecialchars($imageValue);
    }

    $fallback = [
        'products' => UPLOADS_URL . '/products/',
        'gallery'  => UPLOADS_URL . '/gallery/',
        'services' => UPLOADS_URL . '/services/',
    ];

    $prefix = $fallback[$type] ?? UPLOADS_URL . '/';
    return $prefix . htmlspecialchars($imageValue);
}

/**
 * Check if an image exists (for Cloudinary URLs always returns true if non-empty,
 * for local files checks filesystem)
 */
function imageExists($imageValue, $type = 'products') {
    if (empty($imageValue)) return false;
    if (is_cloudinary_url($imageValue)) return true;
    $imagesDir = __DIR__ . '/../assets/images/';
    return file_exists(PRODUCTS_DIR . $imageValue)
        || file_exists(GALLERY_DIR . $imageValue)
        || file_exists(SERVICES_DIR . $imageValue)
        || file_exists($imagesDir . $imageValue);
}

/**
 * Truncate text with ellipsis
 */
function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Get current page name
 */
function getCurrentPage() {
    $page = basename($_SERVER['PHP_SELF'], '.php');
    return $page;
}
