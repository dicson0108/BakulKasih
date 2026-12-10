<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

start_admin_session();
send_no_store();

if (($_SESSION['is_admin'] ?? false) === true) {
    header('Location: ' . APP_BASE . '/admin_dashboard.php', true, 303);
    exit;
}

$loginError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (is_string($password) && password_verify($password, ADMIN_PASSWORD_HASH) && $username === ADMIN_USERNAME) {
        if (@session_regenerate_id(true)) {
            $_SESSION['is_admin'] = true;
            header('Location: ' . APP_BASE . '/admin_dashboard.php', true, 303);
            exit;
        }

        http_response_code(503);
        $loginError = 'Login is temporarily unavailable. Please try again.';
    } else {
        $loginError = 'Check your username and password and try again.';
    }
}

$pageTitle = 'Administrator login';
$pageCss = 'assets/css/admin-login.css';
$activeNav = 'login';
$isAdmin = false;
require __DIR__ . '/includes/header.php';
?>
<section class="login-card" aria-labelledby="login-title">
    <h1 id="login-title">Administrator login</h1>
    <p class="login-card__intro">Sign in to manage pantry requests.</p>

    <?php if ($loginError !== null): ?>
    <div class="feedback feedback--error login-card__feedback" role="alert">
        <span class="feedback__icon login-card__feedback-icon" aria-hidden="true">!</span>
        <div>
            <strong>Could not log in</strong>
            <p><?= e($loginError) ?></p>
        </div>
    </div>
    <?php endif; ?>

    <form method="post" action="<?= e(APP_BASE) ?>/admin_login.php">
        <div class="form-field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="Enter your username" aria-describedby="username-hint" required>
            <p class="form-hint" id="username-hint">Use your administrator username.</p>
        </div>
        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" aria-describedby="password-hint" required>
            <p class="form-hint" id="password-hint">Passwords are case-sensitive.</p>
        </div>
        <button class="button button--primary login-card__submit" type="submit">Log in</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
