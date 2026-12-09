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
    <link rel="stylesheet" href="<?= e(APP_BASE) ?>/assets/css/main.css">
    <?php if ($pageCss !== null): ?>
    <link rel="stylesheet" href="<?= e(APP_BASE . '/' . ltrim($pageCss, '/')) ?>">
    <?php endif; ?>
    <script src="<?= e(APP_BASE) ?>/assets/js/site.js" defer></script>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header">
    <div class="site-header__inner container">
        <a class="brand" href="<?= e(APP_BASE) ?>/index.php" aria-label="Bakul Kasih — Food Items">
            <span class="brand__mark"><img src="<?= e(APP_BASE) ?>/assets/logo.png" width="64" height="64" alt="" fetchpriority="high"></span>
            <span class="brand__wordmark" translate="no"><strong>Bakul Kasih</strong><span>Community Food Pantry</span></span>
        </a>
        <nav class="site-nav" aria-label="Main navigation">
            <div class="site-nav__primary">
                <a href="<?= e(APP_BASE) ?>/index.php"<?= $activeNav === 'food' ? ' aria-current="page"' : '' ?>>Food Items</a>
                <a href="<?= e(APP_BASE) ?>/request.php"<?= $activeNav === 'request' ? ' aria-current="page"' : '' ?>>Request Food</a>
                <a href="<?= e(APP_BASE . '/' . $adminPath) ?>"<?= $activeNav === $adminNav ? ' aria-current="page"' : '' ?>><?= e($adminLabel) ?></a>
            </div>
            <div class="site-nav__utility">
                <button type="button" data-placeholder-action>About</button>
                <button type="button" data-placeholder-action>Contact</button>
                <button type="button" data-placeholder-action>EN/BM</button>
            </div>
        </nav>
    </div>
</header>
<main id="main-content" class="site-main container">
