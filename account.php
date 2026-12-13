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
    if ($phone !== '' && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        $errors[] = 'Phone number must contain only numbers (7–15 digits) and an optional leading + sign.';
    }

    if (empty($errors)) {
        if ($new_pass !== '') {
            if (!valid_new_password($new_pass)) {
                $errors[] = 'New password must be between 6 and 72 bytes.';
            } else {
                $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $upd = $pdo->prepare('UPDATE users SET name = ?, phone = ?, address = ?, password = ? WHERE user_id = ?');
                $upd->execute([$name, $phone, $address, $hash, $user_id]);
                $_SESSION['password_version'] = hash('sha256', $hash);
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
                        <a href="<?php echo BASE_URL; ?>/recovery-code.php">Password recovery code</a>
                        <?php if (is_admin()): ?>
                            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" style="color:var(--burgundy);"><strong>Admin Dashboard</strong></a>
                        <?php endif; ?>
                        <a href="<?php echo BASE_URL; ?>/logout.php" style="color:#8f1d2c;">Sign Out</a>
                    </div>
                </div>
            </aside>

            <!-- Edit Profile Form -->
            <div class="luxury-card">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
                    <h2 style="font-size:1.8rem;margin:0;">Edit Profile</h2>
                    <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-outline btn-sm" style="border-color:#8f1d2c;color:#8f1d2c;">SIGN OUT</a>
                </div>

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
                        <label for="accPhone" class="form-label">PHONE / WHATSAPP NUMBER (numbers &amp; + only)</label>
                        <input type="tel" id="accPhone" name="phone" class="form-input" value="<?php echo e($user['phone']); ?>" inputmode="tel" pattern="^\+?[0-9]{7,15}$" data-phone="true" data-label="Phone number" placeholder="+923001234567" maxlength="16">
                    </div>

                    <div class="form-group">
                        <label for="accAddress" class="form-label">DEFAULT SHIPPING ADDRESS</label>
                        <textarea id="accAddress" name="address" rows="3" class="form-textarea"><?php echo e($user['address']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="accPass" class="form-label">NEW PASSWORD (leave blank to keep current)</label>
                        <div class="password-field-wrap">
                            <input type="password" id="accPass" name="new_password" class="form-input" placeholder="Minimum 6 characters">
                            <button type="button" class="password-toggle-btn" aria-label="Show password" aria-pressed="false">
                                <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" style="display:none;">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.8 21.8 0 0 1 5.06-5.94"></path>
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 7 11 7a21.8 21.8 0 0 1-2.16 3.19"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-burgundy">SAVE CHANGES</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
