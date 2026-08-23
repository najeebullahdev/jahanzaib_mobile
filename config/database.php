<?php
/**
 * Database Configuration & Connection
 * Uses MySQLi with prepared statements for security
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jahanzaib_mobile');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    // In production, log error instead of displaying
    die("Database connection failed. Please check your configuration.");
}

// Set charset to utf8mb4 for proper Unicode support
$conn->set_charset("utf8mb4");

// Auto-detect base URL so it works from any device on the network
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
// If we are inside a subfolder that matches the project name, use it; otherwise use root
$basePath = $scriptDir;
define('BASE_URL', $protocol . '://' . $host . $basePath);
define('UPLOADS_URL', BASE_URL . '/assets/uploads');

// Upload directories
define('PRODUCTS_DIR', __DIR__ . '/../assets/uploads/products/');
define('GALLERY_DIR', __DIR__ . '/../assets/uploads/gallery/');
define('SERVICES_DIR', __DIR__ . '/../assets/uploads/services/');
