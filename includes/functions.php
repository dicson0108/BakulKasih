<?php
declare(strict_types=1);

// Escape database and form text before placing it in HTML.
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function stock_status(int $quantity): string
{
    if ($quantity === 0) {
        return 'Out of Stock';
    }

    return $quantity < 5 ? 'Low stock' : 'Available';
}

function find_food_item(PDO $connection, int $id): ?array
{
    $statement = $connection->prepare(
        'SELECT item_id, item_name, quantity_available FROM food_items WHERE item_id = :item_id'
    );
    $statement->execute(['item_id' => $id]);
    $item = $statement->fetch();

    return $item === false ? null : $item;
}
