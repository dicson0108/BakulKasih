<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Bakul Kasih';
$pageCss = $pageCss ?? null;
$activeNav = $activeNav ?? '';
$isAdmin = $isAdmin ?? false;
$adminLabel = $isAdmin ? 'Admin Dashboard' : 'Admin Login';
$adminPath = $isAdmin ? 'admin_dashboard.php' : 'admin_login.php';
$adminNav = $isAdmin ? 'dashboard' : 'login';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFFFFF">
    <title><?= e($pageTitle) ?> · Bakul Kasih</title>
    <link rel="icon" type="image/png" href="<?= e(APP_BASE) ?>/assets/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php
    $styleVersion = @filemtime(__DIR__ . '/../assets/css/style.css') ?: 1;
    $scriptVersion = @filemtime(__DIR__ . '/../assets/js/site.js') ?: 1;
    ?>
    <link rel="stylesheet" href="<?= e(APP_BASE) ?>/assets/css/style.css?v=<?= $styleVersion ?>">
    <?php if ($pageCss !== null): ?>
    <?php $pageCssRel = ltrim($pageCss, '/'); $pageCssVersion = @filemtime(__DIR__ . '/../' . $pageCssRel) ?: 1; ?>
    <link rel="stylesheet" href="<?= e(APP_BASE . '/' . $pageCssRel) ?>?v=<?= $pageCssVersion ?>">
    <?php endif; ?>
    <script src="<?= e(APP_BASE) ?>/assets/js/site.js?v=<?= $scriptVersion ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header">
    <div class="site-header__inner container">
        <a class="brand" href="<?= e(APP_BASE) ?>/index.php" aria-label="Bakul Kasih — Food Items">
            <span class="brand__mark"><img src="<?= e(APP_BASE) ?>/assets/logo.png" width="48" height="48" alt="" fetchpriority="high"></span>
            <span class="brand__wordmark" translate="no"><strong>Bakul Kasih</strong><span>Community Food Pantry</span></span>
        </a>

        <nav id="site-nav" class="site-nav" aria-label="Main navigation">
            <button class="nav-close" type="button" aria-label="Close navigation menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
            <div class="site-nav__links">
                <a href="<?= e(APP_BASE) ?>/index.php"<?= $activeNav === 'food' ? ' aria-current="page"' : '' ?>>Food Items</a>
                <a href="<?= e(APP_BASE) ?>/request.php"<?= $activeNav === 'request' ? ' aria-current="page"' : '' ?>>Request Food</a>
                <button type="button" data-placeholder-action>About</button>
                <button type="button" data-placeholder-action>Contact</button>
            </div>
        </nav>

        <div class="site-header__actions">
            <button class="lang-pill" type="button" data-placeholder-action aria-label="Switch language">EN / BM</button>
            <a class="profile-link" href="<?= e(APP_BASE . '/' . $adminPath) ?>" aria-label="<?= e($adminLabel) ?>"<?= $activeNav === $adminNav ? ' aria-current="page"' : '' ?>>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Toggle navigation menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="12" y2="12"/>
                    <line x1="4" x2="20" y1="6" y2="6"/>
                    <line x1="4" x2="20" y1="18" y2="18"/>
                </svg>
            </button>
        </div>
    </div>
</header>
<main id="main-content" class="site-main container">
