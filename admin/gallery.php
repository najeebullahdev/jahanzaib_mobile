<?php
/**
 * ADMIN GALLERY - CRUD Management
 * Add, View, Edit, Delete gallery items with image upload
 */
$adminPageTitle = 'Gallery';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Delete
if ($action === 'delete' && $id > 0) {
    $imgStmt = $conn->prepare("SELECT image FROM gallery WHERE id = ?");
    $imgStmt->bind_param("i", $id);
    $imgStmt->execute();
    $imgResult = $imgStmt->get_result()->fetch_assoc();
    $imgStmt->close();

    if ($imgResult && $imgResult['image']) {
        deleteImage($imgResult['image']);
    }

    $delStmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $delStmt->bind_param("i", $id);
    if ($delStmt->execute()) {
        setFlash('success', 'Gallery item deleted successfully.');
    } else {
        setFlash('error', 'Failed to delete gallery item.');
    }
    $delStmt->close();
    redirect(BASE_URL . '/admin/gallery.php');
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category = sanitize($_POST['category'] ?? 'general');
    $editId = (int)($_POST['edit_id'] ?? 0);

    if (empty($title)) {
        setFlash('error', 'Please enter a title.');
        redirect(BASE_URL . '/admin/gallery.php?action=' . ($editId > 0 ? "edit&id=$editId" : 'add'));
    }

    // Image is required for new items
    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], GALLERY_DIR);
        if ($uploadResult['success']) {
            $imageName = $uploadResult['filename'];
            if ($editId > 0) {
                $oldStmt = $conn->prepare("SELECT image FROM gallery WHERE id = ?");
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
            redirect(BASE_URL . '/admin/gallery.php?action=' . ($editId > 0 ? "edit&id=$editId" : 'add'));
        }
    } elseif ($editId === 0) {
        setFlash('error', 'Please select an image to upload.');
        redirect(BASE_URL . '/admin/gallery.php?action=add');
    }

    if ($editId > 0) {
        if ($imageName) {
            $stmt = $conn->prepare("UPDATE gallery SET title=?, description=?, category=?, image=? WHERE id=?");
            $stmt->bind_param("ssssi", $title, $description, $category, $imageName, $editId);
        } else {
            $stmt = $conn->prepare("UPDATE gallery SET title=?, description=?, category=? WHERE id=?");
            $stmt->bind_param("sssi", $title, $description, $category, $editId);
        }
        $stmt->execute();
        $stmt->close();
        setFlash('success', 'Gallery item updated successfully.');
    } else {
        $stmt = $conn->prepare("INSERT INTO gallery (title, description, category, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $description, $category, $imageName);
        $stmt->execute();
        $stmt->close();
        setFlash('success', 'Gallery item added successfully.');
    }
    redirect(BASE_URL . '/admin/gallery.php');
}

// Fetch gallery item for editing
$galleryItem = null;
if ($action === 'edit' && $id > 0) {
    $editStmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
    $editStmt->bind_param("i", $id);
    $editStmt->execute();
    $galleryItem = $editStmt->get_result()->fetch_assoc();
    $editStmt->close();
    if (!$galleryItem) redirect(BASE_URL . '/admin/gallery.php');
}

$galleryItems = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<!-- Add/Edit Gallery Form -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0"><?php echo $galleryItem ? 'Edit Gallery Item' : 'Add Gallery Item'; ?></h5>
        <a href="<?php echo BASE_URL; ?>/admin/gallery.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="edit_id" value="<?php echo $galleryItem ? $galleryItem['id'] : 0; ?>">
        
        <div class="row g-3">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="title" class="form-label">Title *</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($galleryItem['title'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($galleryItem['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="store" <?php echo ($galleryItem['category'] ?? '') === 'store' ? 'selected' : ''; ?>>Store</option>
                        <option value="products" <?php echo ($galleryItem['category'] ?? '') === 'products' ? 'selected' : ''; ?>>Products</option>
                        <option value="services" <?php echo ($galleryItem['category'] ?? '') === 'services' ? 'selected' : ''; ?>>Services</option>
                        <option value="team" <?php echo ($galleryItem['category'] ?? '') === 'team' ? 'selected' : ''; ?>>Team</option>
                        <option value="general" <?php echo ($galleryItem['category'] ?? '') === 'general' ? 'selected' : ''; ?>>General</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="image" class="form-label">Image <?php echo $galleryItem ? '' : '*'; ?></label>
                    <input type="file" class="form-control image-upload" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp" <?php echo $galleryItem ? '' : 'required'; ?>>
                    <small class="text-muted">Max 10MB. JPG, PNG, GIF, WebP.</small>
                </div>
                <div class="text-center">
                    <?php if ($galleryItem && $galleryItem['image'] && imageExists($galleryItem['image'], 'gallery')): ?>
                        <img src="<?php echo getImageUrl($galleryItem['image'], 'gallery'); ?>" class="image-preview img-fluid rounded" alt="Preview" style="max-height: 200px;">
                    <?php else: ?>
                        <img src="" class="image-preview img-fluid rounded" alt="Preview" style="max-height: 200px; display: none;">
                        <div class="image-placeholder text-muted py-5"><i class="bi bi-image fs-1"></i><p class="small mb-0">Select an image</p></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-check-circle me-2"></i> <?php echo $galleryItem ? 'Update Item' : 'Add Item'; ?>
            </button>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Gallery List -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Gallery Items (<?php echo $galleryItems->num_rows; ?>)</h5>
        <a href="<?php echo BASE_URL; ?>/admin/gallery.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Add Item
        </a>
    </div>
    
    <?php if ($galleryItems->num_rows > 0): ?>
        <div class="row g-3">
            <?php while ($item = $galleryItems->fetch_assoc()): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="admin-card overflow-hidden">
                    <?php if ($item['image'] && imageExists($item['image'], 'gallery')): ?>
                        <img src="<?php echo getImageUrl($item['image'], 'gallery'); ?>" class="w-100" style="height: 180px; object-fit: cover;" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <div class="w-100 d-flex align-items-center justify-content-center bg-light" style="height: 180px;">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    <?php endif; ?>
                    <div class="p-3">
                        <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($item['title']); ?></h6>
                        <small class="text-muted"><?php echo htmlspecialchars(ucfirst($item['category'])); ?></small>
                        <div class="mt-2">
                            <a href="<?php echo BASE_URL; ?>/admin/gallery.php?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?php echo BASE_URL; ?>/admin/gallery.php?action=delete&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-images"></i>
            <h5>No Gallery Items Yet</h5>
            <p>Add your first gallery item to get started.</p>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
