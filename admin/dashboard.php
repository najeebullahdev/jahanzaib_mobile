<?php
/**
 * ADMIN DASHBOARD
 * Shows overview statistics and recent activity
 */
$adminPageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

// Fetch statistics
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$totalServices = $conn->query("SELECT COUNT(*) as total FROM services")->fetch_assoc()['total'];
$totalGallery = $conn->query("SELECT COUNT(*) as total FROM gallery")->fetch_assoc()['total'];
$totalMessages = $conn->query("SELECT COUNT(*) as total FROM contact_messages")->fetch_assoc()['total'];
$unreadMessages = $conn->query("SELECT COUNT(*) as total FROM contact_messages WHERE is_read = 0")->fetch_assoc()['total'];

// Recent messages
$recentMessages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");

// Recent products
$recentProducts = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 5");
?>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-box">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label mb-0">Total Products</p>
                    <h3 class="stat-value mb-0"><?php echo $totalProducts; ?></h3>
                </div>
                <div class="stat-icon" style="background: #e3f2fd; color: #1a73e8;">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-box">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label mb-0">Total Services</p>
                    <h3 class="stat-value mb-0"><?php echo $totalServices; ?></h3>
                </div>
                <div class="stat-icon" style="background: #e8f5e9; color: #2e7d32;">
                    <i class="bi bi-tools"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-box">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label mb-0">Gallery Items</p>
                    <h3 class="stat-value mb-0"><?php echo $totalGallery; ?></h3>
                </div>
                <div class="stat-icon" style="background: #fff3e0; color: #e65100;">
                    <i class="bi bi-images"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-box">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label mb-0">Messages</p>
                    <h3 class="stat-value mb-0"><?php echo $totalMessages; ?></h3>
                    <?php if ($unreadMessages > 0): ?>
                        <small class="text-danger"><?php echo $unreadMessages; ?> unread</small>
                    <?php endif; ?>
                </div>
                <div class="stat-icon" style="background: #fce4ec; color: #c62828;">
                    <i class="bi bi-envelope"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Messages -->
    <div class="col-lg-6">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recent Messages</h5>
                <a href="<?php echo BASE_URL; ?>/admin/messages.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <?php if ($recentMessages->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($msg = $recentMessages->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars(truncate($msg['subject'], 30)); ?></td>
                                <td><small><?php echo date('M d', strtotime($msg['created_at'])); ?></small></td>
                                <td>
                                    <?php if ($msg['is_read']): ?>
                                        <span class="badge bg-success">Read</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">New</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-envelope fs-3 d-block mb-2"></i>
                    <p>No messages yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="col-lg-6">
        <div class="admin-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recent Products</h5>
                <a href="<?php echo BASE_URL; ?>/admin/products.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <?php if ($recentProducts->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($prod = $recentProducts->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prod['name']); ?></td>
                                <td><small><?php echo htmlspecialchars($prod['category_name']); ?></small></td>
                                <td><?php echo formatPrice($prod['price']); ?></td>
                                <td><?php echo getStockBadge($prod['stock_status']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-box-seam fs-3 d-block mb-2"></i>
                    <p>No products yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="admin-card p-4">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo BASE_URL; ?>/admin/products.php?action=add" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i> Add Product
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/services.php?action=add" class="btn btn-success">
                    <i class="bi bi-plus-circle me-2"></i> Add Service
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/gallery.php?action=add" class="btn btn-warning">
                    <i class="bi bi-plus-circle me-2"></i> Add Gallery Item
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/messages.php" class="btn btn-info">
                    <i class="bi bi-envelope me-2"></i> View Messages
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
