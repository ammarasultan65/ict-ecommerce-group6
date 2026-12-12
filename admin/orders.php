<?php
/**
 * Admin Orders & Bank Receipt Verification (admin/orders.php)
 * Allows admins to update order fulfillment status (updates tracking timeline)
 * and verify/reject bank transfer payment receipts.
 */

require_once __DIR__ . '/auth_check.php';

$steps = get_order_steps();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)($_POST['order_id'] ?? 0);

    // Update order tracking status
    if (isset($_POST['update_status'])) {
        $new_status = $_POST['status'] ?? '';
        if (in_array($new_status, $steps, true)) {
            $upd = $pdo->prepare('UPDATE orders SET status = ? WHERE order_id = ?');
            $upd->execute([$new_status, $order_id]);

            $trk = $pdo->prepare('INSERT INTO order_tracking (order_id, status) VALUES (?, ?)');
            $trk->execute([$order_id, $new_status]);

            set_flash('success', 'Order #' . $order_id . ' updated to "' . $new_status . '".');
        }
    }

    // Verify or reject bank transfer payment receipt
    if (isset($_POST['verify_payment'])) {
        $decision = $_POST['verify_payment'] === 'approve' ? 'Paid' : 'Rejected';
        $p_upd = $pdo->prepare('UPDATE payments SET status = ? WHERE order_id = ?');
        $p_upd->execute([$decision, $order_id]);

        $o_upd = $pdo->prepare('UPDATE orders SET payment_status = ? WHERE order_id = ?');
        $o_upd->execute([$decision, $order_id]);

        set_flash('success', 'Payment for Order #' . $order_id . ' marked as "' . $decision . '".');
    }

    header('Location: ' . BASE_URL . '/admin/orders.php');
    exit;
}

$orders = $pdo->query('
    SELECT o.*, u.name AS customer_name, u.email AS customer_email,
           p.receipt_image, p.reference, p.status AS pay_record_status
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    LEFT JOIN payments p ON o.order_id = p.order_id
    ORDER BY o.order_date DESC, o.order_id DESC
')->fetchAll();

$page_title = 'Admin Orders';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow-label">FULFILLMENT &amp; PAYMENTS</span>
        <h1>Orders &amp; Bank Receipts</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php render_admin_nav('orders'); ?>

        <div class="table-wrap">
            <table class="luxury-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer &amp; Address</th>
                        <th>Total &amp; Method</th>
                        <th>Bank Receipt / Ref</th>
                        <th>Fulfillment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $ord): ?>
                        <tr>
                            <td>
                                <strong>#<?php echo (int)$ord['order_id']; ?></strong><br>
                                <span style="font-size:0.78rem;color:var(--text-muted);"><?php echo date('M j, Y', strtotime($ord['order_date'])); ?></span>
                            </td>
                            <td>
                                <strong><?php echo e($ord['customer_name']); ?></strong> (<?php echo e($ord['customer_email']); ?>)<br>
                                <span style="font-size:0.82rem;color:var(--text-muted);"><?php echo e($ord['address']); ?></span>
                            </td>
                            <td>
                                <strong><?php echo format_price($ord['total_amount']); ?></strong><br>
                                <span><?php echo e($ord['payment_method']); ?></span><br>
                                <span class="status-badge" style="margin-top:4px;"><?php echo e($ord['payment_status']); ?></span>
                            </td>
                            <td>
                                <div style="font-size:0.8rem;margin-bottom:6px;">Ref: <?php echo e($ord['reference'] ?? 'N/A'); ?></div>
                                <?php if (!empty($ord['receipt_image'])): ?>
                                    <a href="<?php echo e(asset_url($ord['receipt_image'])); ?>" target="_blank" style="display:inline-block;margin-bottom:8px;text-decoration:underline;font-size:0.8rem;">
                                        View Receipt Image
                                    </a>
                                    <?php if ($ord['payment_status'] === 'Pending Verification'): ?>
                                        <div style="display:flex;gap:6px;">
                                            <form action="<?php echo BASE_URL; ?>/admin/orders.php" method="POST">
                                                <input type="hidden" name="order_id" value="<?php echo (int)$ord['order_id']; ?>">
                                                <button type="submit" name="verify_payment" value="approve" class="btn btn-burgundy btn-sm">VERIFY</button>
                                            </form>
                                            <form action="<?php echo BASE_URL; ?>/admin/orders.php" method="POST">
                                                <input type="hidden" name="order_id" value="<?php echo (int)$ord['order_id']; ?>">
                                                <button type="submit" name="verify_payment" value="reject" class="btn btn-outline btn-sm">REJECT</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?php echo BASE_URL; ?>/admin/orders.php" method="POST" style="display:flex;flex-direction:column;gap:8px;min-width:170px;">
                                    <input type="hidden" name="order_id" value="<?php echo (int)$ord['order_id']; ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    <select name="status" class="form-select" style="padding:7px 10px;font-size:0.82rem;">
                                        <?php foreach ($steps as $st): ?>
                                            <option value="<?php echo e($st); ?>" <?php echo $ord['status'] === $st ? 'selected' : ''; ?>>
                                                <?php echo e($st); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div style="display:flex;gap:6px;">
                                        <button type="submit" class="btn btn-burgundy btn-sm" style="flex:1;">UPDATE</button>
                                        <a href="<?php echo BASE_URL; ?>/order_tracking.php?order_id=<?php echo (int)$ord['order_id']; ?>" class="btn btn-outline btn-sm">TIMELINE</a>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
