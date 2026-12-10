<?php
declare(strict_types=1);

// API_REQUEST makes shared database errors return JSON instead of HTML.
define('API_REQUEST', true);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/includes/db.php';

$items = db()->query(
    'SELECT item_id, item_name, quantity_available FROM food_items ORDER BY item_id'
)->fetchAll();

echo json_encode(array_map(static fn (array $item): array => [
    'item_id' => (int) $item['item_id'],
    'item_name' => $item['item_name'],
    'quantity_available' => (int) $item['quantity_available'],
], $items), JSON_UNESCAPED_UNICODE);
