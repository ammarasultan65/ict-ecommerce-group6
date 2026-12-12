<?php
/**
 * Customer & Admin Login Page (login.php)
 * Authenticates users with password_verify() and supports redirect back to checkout.
 */

$page_title = 'Sign In';
$active_nav = '';
require_once __DIR__ . '/includes/header.php';

$redirect = trim($_GET['redirect'] ?? '');

if (is_logged_in()) {
    $dest = $redirect !== '' ? BASE_URL . '/' . ltrim($redirect, '/') : (is_admin() ? BASE_URL . '/admin/dashboard.php' : BASE_URL . '/account.php');
    header('Location: ' . $dest);
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = trim($_POST['redirect'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Please enter a valid email address and password.';
    } else {
        $stmt = $pdo->prepare('SELECT user_id, name, email, password, role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID on login for security
            session_regenerate_id(true);
            $_SESSION['user_id']    = (int)$user['user_id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role']  = $user['role'];

            set_flash('success', 'Welcome back, ' . $user['name'] . '.');

            if ($redirect !== '' && strpos($redirect, 'http') !== 0) {
                header('Location: ' . BASE_URL . '/' . ltrim($redirect, '/'));
            } elseif ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . '/admin/dashboard.php');
            } else {
                header('Location: ' . BASE_URL . '/account.php');
            }
            exit;
        } else {
            $error = 'Incorrect email or password. Please try again.';
        }
    }
}
?>

<section class="page-banner">
    <img src="<?php echo BASE_URL; ?>/assets/images/hero-2.jpg" alt="" class="page-banner-bg" aria-hidden="true">
    <div class="container">
        <span class="eyebrow-label">MEMBER ACCESS</span>
        <h1>Sign In</h1>
        <p>Access your saved fragrances, order tracking, and effortless checkout.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container" style="max-width:480px;">
        <div class="luxury-card" data-reveal>
            <h2 style="font-size:1.85rem;margin-bottom:6px;">Welcome Back</h2>
            <p style="color:var(--text-muted);font-size:0.88rem;margin-bottom:22px;">Enter your credentials below.</p>

            <?php if ($error !== ''): ?>
                <div class="flash-banner flash-error" style="padding:12px 14px;margin-bottom:18px;">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo BASE_URL; ?>/login.php" method="POST" data-validate="true">
                <input type="hidden" name="redirect" value="<?php echo e($redirect); ?>">

                <div class="form-group">
                    <label for="loginEmail" class="form-label">EMAIL ADDRESS</label>
                    <input type="email" id="loginEmail" name="email" class="form-input" value="<?php echo e($email); ?>" data-required="true" data-label="Email address">
                </div>

                <div class="form-group">
                    <label for="loginPassword" class="form-label">PASSWORD</label>
                    <input type="password" id="loginPassword" name="password" class="form-input" data-required="true" data-label="Password">
                </div>

                <button type="submit" class="btn btn-burgundy btn-block">SIGN IN &rarr;</button>
            </form>

            <p style="margin-top:20px;text-align:center;font-size:0.86rem;color:var(--text-muted);">
                New to Parfumanto?
                <a href="<?php echo BASE_URL; ?>/register.php<?php echo $redirect !== '' ? '?redirect=' . urlencode($redirect) : ''; ?>" style="text-decoration:underline;color:var(--burgundy);">
                    Create an account
                </a>
            </p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
