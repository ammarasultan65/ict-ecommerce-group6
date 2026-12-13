<?php
/**
 * Full Shopping Bag Page (cart.php)
 * Complements the slide-out cart drawer with a full-page bag table,
 * quantity updates, item removal, and checkout link.
 */

$page_title = 'Shopping Bag';
$active_nav = 'shop';
require_once __DIR__ . '/includes/header.php';

// Handle server-side quantity update or removal from full cart form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['cart_action'] ?? '';
    $key    = $_POST['item_key'] ?? '';

    if ($action === 'update' && isset($_SESSION['cart'][$key])) {
        $qty = (int)($_POST['quantity'] ?? 1);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
            set_flash('info', 'Item removed from your shopping bag.');
        } else {
            $_SESSION['cart'][$key]['quantity'] = $qty;
            set_flash('success', 'Shopping bag updated.');
        }
    } elseif ($action === 'remove' && isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
        set_flash('info', 'Item removed from your shopping bag.');
    }

    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

$cart_items = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += (float)$item['price'] * (int)$item['quantity'];
}
$shipping = ($subtotal > 0 && $subtotal < 50) ? 10.00 : 0.00;
$grand_total = $subtotal + $shipping;
?>

<section class="page-banner">
    <img src="<?php echo BASE_URL; ?>/assets/images/hero-1.jpg" alt="" class="page-banner-bg" aria-hidden="true">
    <div class="container">
        <span class="eyebrow-label">YOUR SELECTION</span>
        <h1>Shopping Bag</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php if (empty($cart_items)): ?>
            <div class="luxury-card" style="text-align:center;padding:56px 24px;">
                <h2 style="font-size:1.8rem;margin-bottom:10px;">Your bag is currently empty</h2>
                <p style="color:var(--text-muted);margin-bottom:24px;">Explore our curated collection of luxury fragrances.</p>
                <a href="<?php echo BASE_URL; ?>/shop.php" class="btn btn-burgundy">EXPLORE COLLECTION &rarr;</a>
            </div>
        <?php else: ?>
            <div class="table-wrap" style="margin-bottom:32px;">
                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>Fragrance</th>
                            <th>Size</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $key => $item): ?>
                            <?php $line_total = (float)$item['price'] * (int)$item['quantity']; ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:14px;">
                                        <img src="<?php echo e($item['image_url']); ?>" alt="<?php echo e($item['name']); ?>" style="width:62px;height:62px;object-fit:cover;background:var(--beige);">
                                        <div>
                                            <a href="<?php echo BASE_URL; ?>/product.php?id=<?php echo (int)$item['product_id']; ?>" style="font-family:var(--font-serif);font-size:1.15rem;">
                                                <?php echo e($item['name']); ?>
                                            </a>
                                            <div style="font-size:0.78rem;color:var(--text-muted);"><?php echo e($item['brand']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo e($item['size']); ?></td>
                                <td><?php echo format_price($item['price']); ?></td>
                                <td>
                                    <form action="<?php echo BASE_URL; ?>/cart.php" method="POST" style="display:flex;gap:8px;align-items:center;">
                                        <input type="hidden" name="cart_action" value="update">
                                        <input type="hidden" name="item_key" value="<?php echo e($key); ?>">
                                        <input type="number" name="quantity" value="<?php echo (int)$item['quantity']; ?>" min="1" max="50" class="form-input" style="width:70px;padding:7px;">
                                        <button type="submit" class="btn btn-outline btn-sm">UPDATE</button>
                                    </form>
                                </td>
                                <td><strong><?php echo format_price($line_total); ?></strong></td>
                                <td>
                                    <form action="<?php echo BASE_URL; ?>/cart.php" method="POST">
                                        <input type="hidden" name="cart_action" value="remove">
                                        <input type="hidden" name="item_key" value="<?php echo e($key); ?>">
                                        <button type="submit" class="btn btn-outline btn-sm">REMOVE</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="luxury-card" style="max-width:440px;margin-left:auto;">
                <h3 style="font-size:1.5rem;margin-bottom:16px;">Order Summary</h3>
                <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                    <span>Subtotal</span>
                    <span><?php echo format_price($subtotal); ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:14px;color:var(--text-muted);">
                    <span>Shipping <?php echo $subtotal >= 50 ? '(Complimentary over $50)' : ''; ?></span>
                    <span><?php echo $shipping == 0 ? 'FREE' : format_price($shipping); ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-top:14px;border-top:1px solid var(--border-light);font-size:1.15rem;margin-bottom:20px;">
                    <strong>Total</strong>
                    <strong><?php echo format_price($grand_total); ?></strong>
                </div>
                <a href="<?php echo BASE_URL; ?>/checkout.php" class="btn btn-burgundy btn-block">PROCEED TO CHECKOUT &rarr;</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
