<?php
/**
 * Admin Products & Categories Management (admin/products.php)
 * Supports adding, editing, and deleting perfumes (with secure image upload),
 * as well as adding and deleting fragrance categories.
 */

require_once __DIR__ . '/auth_check.php';

// Handle Category Add / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_action'])) {
    if ($_POST['category_action'] === 'add') {
        $cat_name = trim($_POST['category_name'] ?? '');
        if ($cat_name !== '') {
            $stmt = $pdo->prepare('INSERT IGNORE INTO categories (name) VALUES (?)');
            $stmt->execute([$cat_name]);
            set_flash('success', 'Category saved.');
        }
    } elseif ($_POST['category_action'] === 'delete') {
        $cat_id = (int)($_POST['category_id'] ?? 0);
        try {
            $del = $pdo->prepare('DELETE FROM categories WHERE category_id = ?');
            $del->execute([$cat_id]);
            set_flash('info', 'Category deleted.');
        } catch (PDOException $e) {
            set_flash('error', 'Cannot delete category while products belong to it.');
        }
    }
    header('Location: ' . BASE_URL . '/admin/products.php');
    exit;
}

// Handle Product Add / Edit / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_action'])) {
    $action = $_POST['product_action'];

    if ($action === 'delete') {
        $pid = (int)($_POST['product_id'] ?? 0);
        try {
            $del = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
            $del->execute([$pid]);
            set_flash('info', 'Product deleted.');
        } catch (PDOException $e) {
            set_flash('error', 'Cannot delete product because it is referenced by existing orders.');
        }
        header('Location: ' . BASE_URL . '/admin/products.php');
        exit;
    }

    if ($action === 'save') {
        $pid            = (int)($_POST['product_id'] ?? 0);
        $name           = trim($_POST['name'] ?? '');
        $brand          = trim($_POST['brand'] ?? '');
        $description    = trim($_POST['description'] ?? '');
        $fragrance_type = trim($_POST['fragrance_type'] ?? '');
        $notes          = trim($_POST['notes'] ?? '');
        $price          = (float)($_POST['price'] ?? 0);
        $stock          = (int)($_POST['stock'] ?? 0);
        $category_id    = (int)($_POST['category_id'] ?? 1);
        $featured       = isset($_POST['featured']) ? 1 : 0;
        $existing_image = trim($_POST['existing_image'] ?? 'assets/images/product-coco-mademoiselle.jpg');

        if ($name === '' || $brand === '' || $price <= 0) {
            set_flash('error', 'Name, brand, and a positive price are required.');
            header('Location: ' . BASE_URL . '/admin/products.php');
            exit;
        }

        $image_path = $existing_image;
        if (!empty($_FILES['image_file']['name'])) {
            $up = validate_uploaded_image($_FILES['image_file'], 'products', 'prod_');
            if (!$up['success']) {
                set_flash('error', $up['error']);
                header('Location: ' . BASE_URL . '/admin/products.php');
                exit;
            }
            $image_path = $up['path'];
        }

        if ($pid > 0) {
            $upd = $pdo->prepare('
                UPDATE products
                SET name = ?, brand = ?, description = ?, fragrance_type = ?, notes = ?,
                    price = ?, stock = ?, image = ?, category_id = ?, featured = ?
                WHERE product_id = ?
            ');
            $upd->execute([$name, $brand, $description, $fragrance_type, $notes, $price, $stock, $image_path, $category_id, $featured, $pid]);
            set_flash('success', 'Product updated successfully.');
        } else {
            $ins = $pdo->prepare('
                INSERT INTO products (name, brand, description, fragrance_type, notes, price, stock, image, category_id, featured)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $ins->execute([$name, $brand, $description, $fragrance_type, $notes, $price, $stock, $image_path, $category_id, $featured]);
            set_flash('success', 'New fragrance added to the collection.');
        }
        header('Location: ' . BASE_URL . '/admin/products.php');
        exit;
    }
}

$edit_product = null;
if (isset($_GET['edit'])) {
    $e_stmt = $pdo->prepare('SELECT * FROM products WHERE product_id = ?');
    $e_stmt->execute([(int)$_GET['edit']]);
    $edit_product = $e_stmt->fetch();
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY category_id ASC')->fetchAll();
$products   = $pdo->query('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id DESC')->fetchAll();

$page_title = 'Admin Products';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow-label">CATALOG MANAGEMENT</span>
        <h1>Products &amp; Categories</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php render_admin_nav('products'); ?>

        <div class="product-detail-grid" style="gap:32px;margin-bottom:48px;">
            <!-- Add / Edit Product Form -->
            <div class="luxury-card">
                <h2 style="font-size:1.6rem;margin-bottom:16px;">
                    <?php echo $edit_product ? 'Edit Fragrance #' . (int)$edit_product['product_id'] : 'Add New Fragrance'; ?>
                </h2>

                <form action="<?php echo BASE_URL; ?>/admin/products.php" method="POST" enctype="multipart/form-data" data-validate="true">
                    <input type="hidden" name="product_action" value="save">
                    <input type="hidden" name="product_id" value="<?php echo (int)($edit_product['product_id'] ?? 0); ?>">
                    <input type="hidden" name="existing_image" value="<?php echo e($edit_product['image'] ?? 'assets/images/product-coco-mademoiselle.jpg'); ?>">

                    <div class="form-group">
                        <label class="form-label">PERFUME NAME *</label>
                        <input type="text" name="name" class="form-input" value="<?php echo e($edit_product['name'] ?? ''); ?>" data-required="true" data-label="Perfume name">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="form-group">
                            <label class="form-label">BRAND / HOUSE *</label>
                            <input type="text" name="brand" class="form-input" value="<?php echo e($edit_product['brand'] ?? ''); ?>" data-required="true" data-label="Brand">
                        </div>
                        <div class="form-group">
                            <label class="form-label">CATEGORY *</label>
                            <select name="category_id" class="form-select">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo (int)$cat['category_id']; ?>" <?php echo ((int)($edit_product['category_id'] ?? 1) === (int)$cat['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo e($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
                        <div class="form-group">
                            <label class="form-label">PRICE (USD) *</label>
                            <input type="number" step="0.01" name="price" class="form-input" value="<?php echo e($edit_product['price'] ?? '150.00'); ?>" data-required="true" data-label="Price">
                        </div>
                        <div class="form-group">
                            <label class="form-label">STOCK *</label>
                            <input type="number" name="stock" class="form-input" value="<?php echo e($edit_product['stock'] ?? '15'); ?>" data-required="true" data-label="Stock">
                        </div>
                        <div class="form-group">
                            <label class="form-label">FAMILY *</label>
                            <input type="text" name="fragrance_type" class="form-input" value="<?php echo e($edit_product['fragrance_type'] ?? 'Floral'); ?>" data-required="true" data-label="Fragrance family">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">OLFACTORY NOTES *</label>
                        <input type="text" name="notes" class="form-input" value="<?php echo e($edit_product['notes'] ?? ''); ?>" placeholder="Top: ... | Heart: ... | Base: ..." data-required="true" data-label="Notes">
                    </div>

                    <div class="form-group">
                        <label class="form-label">DESCRIPTION *</label>
                        <textarea name="description" rows="3" class="form-textarea" data-required="true" data-label="Description"><?php echo e($edit_product['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">BOTTLE IMAGE (JPG/PNG/WEBP, max 5MB)</label>
                        <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" class="form-input">
                    </div>

                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                            <input type="checkbox" name="featured" value="1" <?php echo !empty($edit_product['featured']) ? 'checked' : ''; ?>>
                            <span>Feature in Home Page Best Sellers</span>
                        </label>
                    </div>

                    <div style="display:flex;gap:10px;">
                        <button type="submit" class="btn btn-burgundy"><?php echo $edit_product ? 'UPDATE PRODUCT' : 'ADD PRODUCT'; ?></button>
                        <?php if ($edit_product): ?>
                            <a href="<?php echo BASE_URL; ?>/admin/products.php" class="btn btn-outline">CANCEL</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Categories Manager -->
            <div class="luxury-card" style="height:fit-content;">
                <h2 style="font-size:1.6rem;margin-bottom:16px;">Categories</h2>
                <form action="<?php echo BASE_URL; ?>/admin/products.php" method="POST" style="display:flex;gap:10px;margin-bottom:20px;" data-validate="true">
                    <input type="hidden" name="category_action" value="add">
                    <input type="text" name="category_name" class="form-input" placeholder="New category name" data-required="true" data-label="Category name">
                    <button type="submit" class="btn btn-burgundy btn-sm">ADD</button>
                </form>

                <table class="luxury-table">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?php echo (int)$cat['category_id']; ?></td>
                                <td><?php echo e($cat['name']); ?></td>
                                <td>
                                    <form action="<?php echo BASE_URL; ?>/admin/products.php" method="POST" onsubmit="return confirm('Delete this category?');">
                                        <input type="hidden" name="category_action" value="delete">
                                        <input type="hidden" name="category_id" value="<?php echo (int)$cat['category_id']; ?>">
                                        <button type="submit" class="btn btn-outline btn-sm">DELETE</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Products List Table -->
        <h2 style="font-size:1.7rem;margin-bottom:16px;">All Fragrances (<?php echo count($products); ?>)</h2>
        <div class="table-wrap">
            <table class="luxury-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name &amp; Brand</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td><img src="<?php echo e(asset_url($prod['image'])); ?>" alt="" style="width:48px;height:48px;object-fit:cover;background:var(--beige);"></td>
                            <td>
                                <strong><?php echo e($prod['name']); ?></strong><br>
                                <span style="font-size:0.8rem;color:var(--text-muted);"><?php echo e($prod['brand']); ?></span>
                            </td>
                            <td><?php echo e($prod['category_name']); ?></td>
                            <td><?php echo format_price($prod['price']); ?></td>
                            <td><?php echo (int)$prod['stock']; ?></td>
                            <td><?php echo $prod['featured'] ? 'Yes' : 'No'; ?></td>
                            <td>
                                <div style="display:flex;gap:8px;">
                                    <a href="<?php echo BASE_URL; ?>/admin/products.php?edit=<?php echo (int)$prod['product_id']; ?>" class="btn btn-outline btn-sm">EDIT</a>
                                    <form action="<?php echo BASE_URL; ?>/admin/products.php" method="POST" onsubmit="return confirm('Delete this fragrance?');">
                                        <input type="hidden" name="product_action" value="delete">
                                        <input type="hidden" name="product_id" value="<?php echo (int)$prod['product_id']; ?>">
                                        <button type="submit" class="btn btn-outline btn-sm">DELETE</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
