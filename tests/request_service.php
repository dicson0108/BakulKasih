<?php
declare(strict_types=1);

// CLI check uses in-memory SQLite and leaves local MySQL records untouched.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../includes/request_service.php';

$pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE TABLE food_items (item_id INTEGER PRIMARY KEY, item_name TEXT, quantity_available INTEGER)');
$pdo->exec('CREATE TABLE client_requests (client_name TEXT, contact_number TEXT, item_id INTEGER, requested_quantity INTEGER, pickup_date TEXT)');
$pdo->exec("INSERT INTO food_items VALUES (1, 'Rice', 5)");

$input = [
    'client_name' => 'Aina Demo',
    'contact_number' => '0123456789',
    'item_id' => '1',
    'requested_quantity' => '2',
    'pickup_date' => (new DateTimeImmutable('tomorrow', new DateTimeZone('Asia/Kuala_Lumpur')))->format('Y-m-d'),
];
$valid = validate_request($pdo, $input);
assert($valid['errors'] === []);
assert(save_request($pdo, $valid['values']) === true);
assert((int) $pdo->query('SELECT quantity_available FROM food_items')->fetchColumn() === 3);
assert((int) $pdo->query('SELECT COUNT(*) FROM client_requests')->fetchColumn() === 1);

$stale = validate_request($pdo, $input);
assert($stale['errors'] === []);
$pdo->exec('UPDATE food_items SET quantity_available = 1 WHERE item_id = 1');
assert(save_request($pdo, $stale['values']) === false);
assert((int) $pdo->query('SELECT quantity_available FROM food_items')->fetchColumn() === 1);
assert((int) $pdo->query('SELECT COUNT(*) FROM client_requests')->fetchColumn() === 1);

$input['pickup_date'] = '2026-02-30';
assert(isset(validate_request($pdo, $input)['errors']['pickup_date']));

echo "Request service check passed.\n";
