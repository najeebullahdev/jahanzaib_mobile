<?php
/**
 * ADMIN PRODUCTS - CRUD Management
 * Add, View, Edit, Delete products with image upload
 */
$adminPageTitle = 'Products';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch categories for dropdown
$categoriesList = $conn->query("SELECT * FROM categories ORDER BY name");

if ($action === 'delete' && $id > 0) {
    $imgStmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $imgStmt->bind_param("i", $id);
    $imgStmt->execute();
    $imgResult = $imgStmt->get_result()->fetch_assoc();
    $imgStmt->close();

    if ($imgResult && $imgResult['image']) {
        deleteImage($imgResult['image']);
    }

    $delStmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $delStmt->bind_param("i", $id);
    if ($delStmt->execute()) {
        setFlash('success', 'Product deleted successfully.');
    } else {
        setFlash('error', 'Failed to delete product.');
    }
    $delStmt->close();
    redirect(BASE_URL . '/admin/products.php');
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $stockStatus = sanitize($_POST['stock_status'] ?? 'in_stock');
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $editId = (int)($_POST['edit_id'] ?? 0);

    // Validation
    if (empty($name) || $categoryId <= 0 || $price <= 0) {
        setFlash('error', 'Please fill in all required fields.');
        redirect(BASE_URL . '/admin/products.php?action=' . ($editId > 0 ? "edit&id=$editId" : 'add'));
    }

    $imageName = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], PRODUCTS_DIR);
        if ($uploadResult['success']) {
            $imageName = $uploadResult['filename'];
            if ($editId > 0) {
                $oldStmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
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
            redirect(BASE_URL . '/admin/products.php?action=' . ($editId > 0 ? "edit&id=$editId" : 'add'));
        }
    }

    if ($editId > 0) {
        if ($imageName) {
            $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, price=?, description=?, stock_status=?, is_featured=?, image=? WHERE id=?");
            $stmt->bind_param("sidsssii", $name, $categoryId, $price, $description, $stockStatus, $isFeatured, $imageName, $editId);
        } else {
            $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, price=?, description=?, stock_status=?, is_featured=? WHERE id=?");
            $stmt->bind_param("sidssii", $name, $categoryId, $price, $description, $stockStatus, $isFeatured, $editId);
        }
        $stmt->execute();
        $stmt->close();
        setFlash('success', 'Product updated successfully.');
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, category_id, price, description, stock_status, is_featured, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $imgVal = $imageName;
        $stmt->bind_param("sidssis", $name, $categoryId, $price, $description, $stockStatus, $isFeatured, $imgVal);
        $stmt->execute();
        $stmt->close();
        setFlash('success', 'Product added successfully.');
    }
    redirect(BASE_URL . '/admin/products.php');
}

// Fetch product for editing
$product = null;
if ($action === 'edit' && $id > 0) {
    $editStmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $editStmt->bind_param("i", $id);
    $editStmt->execute();
    $product = $editStmt->get_result()->fetch_assoc();
    $editStmt->close();
    if (!$product) {
        redirect(BASE_URL . '/admin/products.php');
    }
}

// Fetch all products for listing
$products = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<!-- Add/Edit Product Form -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0"><?php echo $product ? 'Edit Product' : 'Add New Product'; ?></h5>
        <a href="<?php echo BASE_URL; ?>/admin/products.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>
    
    <form method="POST" action="" enctype="multipart/form-data" id="productForm">
        <input type="hidden" name="edit_id" value="<?php echo $product ? $product['id'] : 0; ?>">
        
        <div class="row g-3">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name *</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Category *</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php
                            $categoriesList->data_seek(0);
                            while ($cat = $categoriesList->fetch_assoc()):
                            ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($product && $product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label">Price (PKR) *</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?php echo $product['price'] ?? ''; ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="stock_status" class="form-label">Stock Status</label>
                        <select class="form-select" id="stock_status" name="stock_status">
                            <option value="in_stock" <?php echo ($product['stock_status'] ?? '') === 'in_stock' ? 'selected' : ''; ?>>In Stock</option>
                            <option value="out_of_stock" <?php echo ($product['stock_status'] ?? '') === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                            <option value="pre_order" <?php echo ($product['stock_status'] ?? '') === 'pre_order' ? 'selected' : ''; ?>>Pre-Order</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?php echo ($product['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_featured">Featured Product</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="image" class="form-label">Product Image</label>
                    <input type="file" class="form-control image-upload" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
                    <small class="text-muted">Max 10MB. JPG, PNG, GIF, WebP.</small>
                </div>
                
                <div class="text-center">
                    <?php if ($product && $product['image'] && imageExists($product['image'], 'products')): ?>
                        <img src="<?php echo getImageUrl($product['image'], 'products'); ?>" 
                             class="image-preview img-fluid rounded mb-2" 
                             alt="Preview" style="max-height: 200px;">
                    <?php else: ?>
                        <img src="" class="image-preview img-fluid rounded mb-2" alt="Preview" style="max-height: 200px; display: none;">
                        <div class="image-placeholder text-muted py-5">
                            <i class="bi bi-image fs-1"></i>
                            <p class="small mb-0">No image selected</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-check-circle me-2"></i> <?php echo $product ? 'Update Product' : 'Add Product'; ?>
            </button>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Products List -->
<div class="admin-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">All Products (<?php echo $products->num_rows; ?>)</h5>
        <a href="<?php echo BASE_URL; ?>/admin/products.php?action=add" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Add Product
        </a>
    </div>
    
    <?php if ($products->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($prod = $products->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if ($prod['image'] && imageExists($prod['image'], 'products')): ?>
                                <img src="<?php echo getImageUrl($prod['image'], 'products'); ?>" class="img-thumb" alt="">
                            <?php else: ?>
                                <div class="img-thumb d-flex align-items-center justify-content-center bg-light"><i class="bi bi-phone"></i></div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($prod['name']); ?></strong></td>
                        <td><small><?php echo htmlspecialchars($prod['category_name']); ?></small></td>
                        <td><?php echo formatPrice($prod['price']); ?></td>
                        <td><?php echo getStockBadge($prod['stock_status']); ?></td>
                        <td><?php echo $prod['is_featured'] ? '<i class="bi bi-star-fill text-warning"></i>' : '-'; ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/admin/products.php?action=edit&id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?php echo BASE_URL; ?>/admin/products.php?action=delete&id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete" title="Delete">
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
            <i class="bi bi-box-seam"></i>
            <h5>No Products Yet</h5>
            <p>Add your first product to get started.</p>
            <a href="<?php echo BASE_URL; ?>/admin/products.php?action=add" class="btn btn-primary">Add Product</a>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
