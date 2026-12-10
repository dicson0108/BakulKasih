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
<section class="split-card login-card" aria-labelledby="login-title">
    <aside class="split-card__aside" aria-label="Pantry administration overview">
        <div>
            <span class="split-card__eyebrow">Administrator Portal</span>
            <h2>Manage pantry requests &amp; stock</h2>
            <p>Review incoming client food requests, coordinate pickup schedules, and monitor low-stock inventory.</p>
        </div>
        <ul class="split-card__highlights">
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Live client request queue</span>
            </li>
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Low-stock alerts below 5 units</span>
            </li>
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Protected staff-only session</span>
            </li>
        </ul>
    </aside>

    <div class="split-card__panel">
        <h1 id="login-title">Administrator login</h1>
        <p class="split-card__intro">Sign in to manage pantry requests.</p>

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
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
