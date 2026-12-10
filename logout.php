<?php
declare(strict_types=1);

// POST-only logout avoids ending a session through a link or page prefetch.
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_no_store();
    header('Allow: POST');
    http_response_code(405);
    exit;
}

start_admin_session();
send_no_store();

$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $cookie['path'],
    'domain' => $cookie['domain'],
    'secure' => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'],
]);
session_destroy();

header('Location: ' . APP_BASE . '/admin_login.php', true, 303);
exit;
