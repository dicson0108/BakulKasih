<?php
declare(strict_types=1);

// Protected pages use require_admin() for both access and no-store headers.
require_once __DIR__ . '/config.php';

function start_admin_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'use_strict_mode' => true,
        'use_only_cookies' => true,
    ]);
}

function send_no_store(): void
{
    header('Cache-Control: no-store');
}

function require_admin(): void
{
    start_admin_session();
    send_no_store();

    if (($_SESSION['is_admin'] ?? false) !== true) {
        header('Location: ' . APP_BASE . '/admin_login.php');
        exit;
    }
}
