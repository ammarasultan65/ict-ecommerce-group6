<?php
/**
 * Customer Registration Page (register.php)
 * Creates a new customer account using password_hash() and prepared statements.
 */

$page_title = 'Create Account';
$active_nav = '';
require_once __DIR__ . '/includes/header.php';

$redirect = trim($_GET['redirect'] ?? '');

if (is_logged_in()) {
    header('Location: ' . BASE_URL . '/account.php');
    exit;
}

$errors  = [];
$name    = '';
$email   = '';
$phone   = '';
$address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $redirect = trim($_POST['redirect'] ?? '');

    if ($name === '') {
        $errors[] = 'Full name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        // Check if email already exists
        $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, "customer")');
            $ins->execute([$name, $email, $hashed, $phone, $address]);

            $new_id = (int)$pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user_id']    = $new_id;
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role']  = 'customer';

            set_flash('success', 'Your Parfumanto account has been created. Welcome!');
            if ($redirect !== '' && strpos($redirect, 'http') !== 0) {
                header('Location: ' . BASE_URL . '/' . ltrim($redirect, '/'));
            } else {
                header('Location: ' . BASE_URL . '/account.php');
            }
            exit;
        }
    }
}
?>

<section class="page-banner">
    <img src="<?php echo BASE_URL; ?>/assets/images/hero-1.jpg" alt="" class="page-banner-bg" aria-hidden="true">
    <div class="container">
        <span class="eyebrow-label">JOIN PARFUMS PRIV&Eacute;</span>
        <h1>Create Account</h1>
        <p>Receive private invitations, track orders, and curate your fragrance wishlist.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container" style="max-width:540px;">
        <div class="luxury-card" data-reveal>
            <h2 style="font-size:1.85rem;margin-bottom:6px;">Personal Details</h2>
            <p style="color:var(--text-muted);font-size:0.88rem;margin-bottom:22px;">Complete the form below to register.</p>

            <?php if (!empty($errors)): ?>
                <div class="flash-banner flash-error" style="padding:12px 14px;margin-bottom:18px;">
                    <?php foreach ($errors as $err): ?>
                        <div><?php echo e($err); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo BASE_URL; ?>/register.php" method="POST" data-validate="true">
                <input type="hidden" name="redirect" value="<?php echo e($redirect); ?>">

                <div class="form-group">
                    <label for="regName" class="form-label">FULL NAME *</label>
                    <input type="text" id="regName" name="name" class="form-input" value="<?php echo e($name); ?>" data-required="true" data-label="Full name">
                </div>

                <div class="form-group">
                    <label for="regEmail" class="form-label">EMAIL ADDRESS *</label>
                    <input type="email" id="regEmail" name="email" class="form-input" value="<?php echo e($email); ?>" data-required="true" data-label="Email address">
                </div>

                <div class="form-group">
                    <label for="regPhone" class="form-label">PHONE NUMBER</label>
                    <input type="text" id="regPhone" name="phone" class="form-input" value="<?php echo e($phone); ?>" placeholder="+1 (212) 555-0148">
                </div>

                <div class="form-group">
                    <label for="regAddress" class="form-label">SHIPPING ADDRESS</label>
                    <textarea id="regAddress" name="address" rows="2" class="form-textarea"><?php echo e($address); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="regPassword" class="form-label">PASSWORD * (min. 6 characters)</label>
                    <input type="password" id="regPassword" name="password" class="form-input" data-required="true" data-minlength="6" data-label="Password">
                </div>

                <div class="form-group">
                    <label for="regConfirm" class="form-label">CONFIRM PASSWORD *</label>
                    <input type="password" id="regConfirm" name="confirm_password" class="form-input" data-required="true" data-label="Confirm password">
                </div>

                <button type="submit" class="btn btn-burgundy btn-block">CREATE ACCOUNT &rarr;</button>
            </form>

            <p style="margin-top:20px;text-align:center;font-size:0.86rem;color:var(--text-muted);">
                Already a member?
                <a href="<?php echo BASE_URL; ?>/login.php" style="text-decoration:underline;color:var(--burgundy);">Sign in here</a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
