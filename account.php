<?php
/**
 * My Account Page (account.php)
 * Protected: allows logged-in users to edit their profile details
 * and access Orders, Wishlist, or Sign Out.
 */

require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

require_login('account.php');

$user_id = (int)$_SESSION['user_id'];
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $new_pass = $_POST['new_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Name cannot be empty.';
    }

    if (empty($errors)) {
        if ($new_pass !== '') {
            if (strlen($new_pass) < 6) {
                $errors[] = 'New password must be at least 6 characters.';
            } else {
                $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $upd = $pdo->prepare('UPDATE users SET name = ?, phone = ?, address = ?, password = ? WHERE user_id = ?');
                $upd->execute([$name, $phone, $address, $hash, $user_id]);
            }
        } else {
            $upd = $pdo->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE user_id = ?');
            $upd->execute([$name, $phone, $address, $user_id]);
        }

        if (empty($errors)) {
            $_SESSION['user_name'] = $name;
            set_flash('success', 'Your profile details have been updated.');
            header('Location: ' . BASE_URL . '/account.php');
            exit;
        }
    }
}

$stmt = $pdo->prepare('SELECT user_id, name, email, phone, address, role, created_at FROM users WHERE user_id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$page_title = 'My Account';
$active_nav = '';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <img src="<?php echo BASE_URL; ?>/assets/images/hero-1.jpg" alt="" class="page-banner-bg" aria-hidden="true">
    <div class="container">
        <span class="eyebrow-label">PRIVATE CLIENTELE</span>
        <h1>Welcome, <?php echo e($user['name']); ?></h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="shop-layout">
            <!-- Account Navigation Sidebar -->
            <aside class="shop-sidebar">
                <div class="filter-group">
                    <h4>MY PARFUMANTO</h4>
                    <div class="filter-list">
                        <a href="<?php echo BASE_URL; ?>/account.php"><strong>Profile Details</strong></a>
                        <a href="<?php echo BASE_URL; ?>/orders.php">Order History &amp; Tracking</a>
                        <a href="<?php echo BASE_URL; ?>/wishlist.php">Saved Wishlist</a>
                        <?php if (is_admin()): ?>
                            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" style="color:var(--burgundy);"><strong>Admin Dashboard</strong></a>
                        <?php endif; ?>
                        <a href="<?php echo BASE_URL; ?>/logout.php" style="color:#8f1d2c;">Sign Out</a>
                    </div>
                </div>
            </aside>

            <!-- Edit Profile Form -->
            <div class="luxury-card">
                <h2 style="font-size:1.8rem;margin-bottom:18px;">Edit Profile</h2>

                <?php if (!empty($errors)): ?>
                    <div class="flash-banner flash-error" style="padding:12px 14px;margin-bottom:18px;">
                        <?php foreach ($errors as $err): ?>
                            <div><?php echo e($err); ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form action="<?php echo BASE_URL; ?>/account.php" method="POST" data-validate="true">
                    <div class="form-group">
                        <label for="accName" class="form-label">FULL NAME *</label>
                        <input type="text" id="accName" name="name" class="form-input" value="<?php echo e($user['name']); ?>" data-required="true" data-label="Full name">
                    </div>

                    <div class="form-group">
                        <label class="form-label">EMAIL ADDRESS</label>
                        <input type="email" class="form-input" value="<?php echo e($user['email']); ?>" disabled style="opacity:0.7;">
                    </div>

                    <div class="form-group">
                        <label for="accPhone" class="form-label">PHONE NUMBER</label>
                        <input type="text" id="accPhone" name="phone" class="form-input" value="<?php echo e($user['phone']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="accAddress" class="form-label">DEFAULT SHIPPING ADDRESS</label>
                        <textarea id="accAddress" name="address" rows="3" class="form-textarea"><?php echo e($user['address']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="accPass" class="form-label">NEW PASSWORD (leave blank to keep current)</label>
                        <input type="password" id="accPass" name="new_password" class="form-input" placeholder="Minimum 6 characters">
                    </div>

                    <button type="submit" class="btn btn-burgundy">SAVE CHANGES</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
