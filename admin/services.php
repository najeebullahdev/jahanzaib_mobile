<?php
/**
 * ADMIN SERVICES - CRUD Management
 * Add, View, Edit, Delete services with optional image upload
 */
$adminPageTitle = 'Services';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Delete
if ($action === 'delete' && $id > 0) {
    $imgStmt = $conn->prepare("SELECT image FROM services WHERE id = ?");
    $imgStmt->bind_param("i", $id);
    $imgStmt->execute();
    $imgResult = $imgStmt->get_result()->fetch_assoc();
    $imgStmt->close();

    if ($imgResult && $imgResult['image']) {
        deleteImage($imgResult['image']);
    }

    $delStmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $delStmt->bind_param("i", $id);
    if ($delStmt->execute()) {
        setFlash('success', 'Service deleted successfully.');
    } else {
        setFlash('error', 'Failed to delete service.');
    }
    $delStmt->close();
    redirect(BASE_URL . '/admin/services.php');
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = !empty($_POST['price']) ? (float)$_POST['price'] : null;
    $icon = sanitize($_POST['icon'] ?? 'bi-tools');
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $editId = (int)($_POST['edit_id'] ?? 0);

    if (empty($name)) {
        setFlash('error', 'Please enter a service name.');
        redirect(BASE_URL . '/admin/services.php?action=' . ($editId > 0 ? "edit&id=$editId" : 'add'));
    }

    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], SERVICES_DIR);
        if ($uploadResult['success']) {
            $imageName = $uploadResult['filename'];
            if ($editId > 0) {
                $oldStmt = $conn->prepare("SELECT image FROM services WHERE id = ?");
                $oldStmt->bind_param("i", $editId);
                $oldStmt->execute();
                $oldImg = $oldStmt->get_result()->fetch_assoc();
                $oldStmt->close();
                if ($oldImg && $oldImg['image']) {
                    deleteImage($oldImg['image']);
                }
            }
        } else {
            setFlash('error', $uploadResult['error']);
            redirect(BASE_URL . '/admin/services.php?action=' . ($editId > 0 ? "edit&id=$editId" : 'add'));
        }
    }

    if ($editId > 0) {
        if ($imageName) {
            $stmt = $conn->prepare("UPDATE services SET name=?, description=?, price=?, icon=?, is_active=?, image=? WHERE id=?");
            $stmt->bind_param("ssdisii", $name, $description, $price, $icon, $isActive, $imageName, $editId);
        } else {
            $stmt = $conn->prepare("UPDATE services SET name=?, description=?, price=?, icon=?, is_active=? WHERE id=?");
            $stmt->bind_param("ssdii", $name, $description, $price, $icon, $isActive, $editId);
        }
        $stmt->execute();
        $stmt->close();
        setFlash('success', 'Service updated successfully.');
    } else {
        $imgVal = $imageName ?? null;
        $stmt = $conn->prepare("INSERT INTO services (name, description, price, icon, is_active, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiss", $name, $description, $price, $icon, $isActive, $imgVal);
        $stmt->execute();
        $stmt->close();
        setFlash('success', 'Service added successfully.');
    }
    redirect(BASE_URL . '/admin/services.php');
}

// Fetch service for editing
$service = null;
if ($action === 'edit' && $id > 0) {
    $editStmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
    $editStmt->bind_param("i", $id);
    $editStmt->execute();
    $service = $editStmt->get_result()->fetch_assoc();
    $editStmt->close();
    if (!$service) redirect(BASE_URL . '/admin/services.php');
}

$services = $conn->query("SELECT * FROM services ORDER BY created_at DESC");
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<!-- Add/Edit Service Form -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0"><?php echo $service ? 'Edit Service' : 'Add New Service'; ?></h5>
        <a href="<?php echo BASE_URL; ?>/admin/services.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="edit_id" value="<?php echo $service ? $service['id'] : 0; ?>">
        
        <div class="row g-3">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="name" class="form-label">Service Name *</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($service['name'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($service['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label">Price (PKR, leave empty for "Contact")</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?php echo $service['price'] ?? ''; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="icon" class="form-label">Bootstrap Icon Class</label>
                        <input type="text" class="form-control" id="icon" name="icon" value="<?php echo htmlspecialchars($service['icon'] ?? 'bi-tools'); ?>" placeholder="bi-tools">
                        <small class="text-muted">e.g. bi-phone, bi-battery-charging</small>
                    </div>
                </div>
                
                <div class="mb-3 mt-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?php echo ($service['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active (visible on website)</label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="image" class="form-label">Service Image (Optional)</label>
                    <input type="file" class="form-control image-upload" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
                    <small class="text-muted">Max 10MB. JPG, PNG, GIF, WebP.</small>
                </div>
                <div class="text-center">
                    <?php if ($service && $service['image'] && imageExists($service['image'], 'services')): ?>
                        <img src="<?php echo getImageUrl($service['image'], 'services'); ?>" class="image-preview img-fluid rounded" alt="Preview" style="max-height: 200px;">
                    <?php else: ?>
                        <img src="" class="image-preview img-fluid rounded" alt="Preview" style="max-height: 200px; display: none;">
                        <div class="image-placeholder text-muted py-5"><i class="bi bi-image fs-1"></i><p class="small mb-0">No image</p></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-check-circle me-2"></i> <?php echo $service ? 'Update Service' : 'Add Service'; ?>
            </button>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Services List -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">All Services (<?php echo $services->num_rows; ?>)</h5>
        <a href="<?php echo BASE_URL; ?>/admin/services.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Add Service
        </a>
    </div>
    
    <?php if ($services->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover admin-table">
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($serv = $services->fetch_assoc()): ?>
                    <tr>
                        <td><i class="bi <?php echo htmlspecialchars($serv['icon']); ?> fs-4 text-primary"></i></td>
                        <td><strong><?php echo htmlspecialchars($serv['name']); ?></strong></td>
                        <td><small><?php echo htmlspecialchars(truncate($serv['description'], 50)); ?></small></td>
                        <td><?php echo $serv['price'] ? formatPrice($serv['price']) : '<em>Contact</em>'; ?></td>
                        <td><?php echo $serv['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'; ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/admin/services.php?action=edit&id=<?php echo $serv['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?php echo BASE_URL; ?>/admin/services.php?action=delete&id=<?php echo $serv['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-tools"></i>
            <h5>No Services Yet</h5>
            <p>Add your first service to get started.</p>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
