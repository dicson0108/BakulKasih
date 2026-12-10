<?php
declare(strict_types=1);

// Keep connection failures generic for users and log details on the server.
// Shared PDO connection and global exception handler (returns JSON when API_REQUEST is defined).
require_once __DIR__ . '/config.php';

set_exception_handler(static function (Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);

    if (defined('API_REQUEST')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'An unexpected error occurred.']);
        return;
    }

    header('Content-Type: text/plain; charset=utf-8');
    echo 'An unexpected error occurred.';
});

// Reuse a single PDO connection per PHP request.
function db(): PDO
{
    static $connection = null;

    if ($connection === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $connection = new PDO($dsn, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    return $connection;
}
