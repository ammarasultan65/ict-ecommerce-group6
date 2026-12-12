<?php
/**
 * Customer Order History Page (orders.php)
 * Lists all orders placed by the logged-in user with links to tracking.
 */

require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

require_login('orders.php');

$stmt = $pdo->prepare('
    SELECT * FROM orders
    WHERE user_id = ?
    ORDER BY order_date DESC, order_id DESC
');
$stmt->execute([(int)$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$page_title = 'My Orders';
$active_nav = '';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <img src="<?php echo BASE_URL; ?>/assets/images/hero-1.jpg" alt="" class="page-banner-bg" aria-hidden="true">
    <div class="container">
        <span class="eyebrow-label">CLIENT ARCHIVE</span>
        <h1>Order History</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php if (empty($orders)): ?>
            <div class="luxury-card" style="text-align:center;padding:52px 24px;">
                <h2 style="font-size:1.7rem;margin-bottom:10px;">No Orders Yet</h2>
                <p style="color:var(--text-muted);margin-bottom:22px;">Once you place an order, you can follow its progress here.</p>
                <a href="<?php echo BASE_URL; ?>/shop.php" class="btn btn-burgundy">EXPLORE COLLECTION</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                            <th>Fulfillment Status</th>
                            <th>Total</th>
                            <th>Track</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$ord['order_id']; ?></strong></td>
                                <td><?php echo date('M j, Y', strtotime($ord['order_date'])); ?></td>
                                <td><?php echo e($ord['payment_method']); ?></td>
                                <td><span class="status-badge"><?php echo e($ord['payment_status']); ?></span></td>
                                <td><span class="status-badge"><?php echo e($ord['status']); ?></span></td>
                                <td><strong><?php echo format_price($ord['total_amount']); ?></strong></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/order_tracking.php?order_id=<?php echo (int)$ord['order_id']; ?>" class="btn btn-outline btn-sm">
                                        TRACK &rarr;
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
