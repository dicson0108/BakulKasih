<?php
declare(strict_types=1);

// Regenerate the session ID before granting the demo administrator access.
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
<div class="split-page split-page--login">
    <aside class="split-page__aside" aria-label="Pantry administration overview">
        <span class="split-page__eyebrow">Administrator Portal</span>
        <h2>Manage pantry requests &amp; stock</h2>
        <p>Review incoming client food requests, coordinate pickup schedules, and monitor low-stock inventory.</p>
        <ul class="split-page__highlights">
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>Live client request queue</span>
            </li>
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>Low-stock alerts below 5 units</span>
            </li>
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>Protected staff-only session</span>
            </li>
        </ul>
    </aside>

    <section class="split-page__card login-card" aria-labelledby="login-title">
        <h1 id="login-title">Administrator login</h1>
        <p class="split-page__intro">Sign in to manage pantry requests.</p>

        <?php if ($loginError !== null): ?>
        <div class="feedback feedback--error login-card__feedback" role="alert">
            <span class="feedback__icon login-card__feedback-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            </span>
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
                <p class="form-hint" id="username-hint">Demo username: <strong>pantry_admin</strong></p>
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" aria-describedby="password-hint" required>
                <p class="form-hint" id="password-hint">Demo password: <strong>help2026</strong></p>
            </div>
            <button class="button button--primary login-card__submit" type="submit">Log in</button>
        </form>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
