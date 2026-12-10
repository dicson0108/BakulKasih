<?php
declare(strict_types=1);

// Server-side validation and atomic stock-decrementing persistence for food requests.
require_once __DIR__ . '/functions.php';

/**
 * Validate raw request form input against stock and Malaysia (Asia/Kuala_Lumpur) pickup dates.
 *
 * @return array{errors: array<string, string>, values: array<string, mixed>, item: ?array<string, mixed>}
 */
function validate_request(PDO $pdo, array $input): array
{
    $errors = [];
    $item = null;
    $name = is_string($input['client_name'] ?? null) ? trim($input['client_name']) : '';
    $contact = $input['contact_number'] ?? '';
    $pickupDate = $input['pickup_date'] ?? '';

    if ($name === '' || !mb_check_encoding($name, 'UTF-8') || mb_strlen($name, 'UTF-8') > 100) {
        $errors['client_name'] = 'Enter a name of up to 100 characters.';
    }

    if (!is_string($contact) || !preg_match('/\A[0-9]{10,11}\z/', $contact)) {
        $errors['contact_number'] = 'Enter a contact number with 10 or 11 digits.';
    }

    // Strip leading zeros before FILTER_VALIDATE_INT so inputs like "05" parse as decimal 5.
    $positiveInteger = static function ($value): ?int {
        if ((!is_int($value) && !is_string($value)) || !preg_match('/\A[0-9]+\z/', (string) $value)) {
            return null;
        }

        $integer = filter_var(ltrim((string) $value, '0'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $integer === false ? null : $integer;
    };

    $itemId = $positiveInteger($input['item_id'] ?? null);
    if ($itemId !== null) {
        $item = find_food_item($pdo, $itemId);
    }
    if ($item === null) {
        $errors['item_id'] = 'Select an existing food item.';
    }

    $quantity = $positiveInteger($input['requested_quantity'] ?? null);
    if ($quantity === null) {
        $errors['requested_quantity'] = 'Enter a positive whole number.';
    } elseif ($item !== null && $quantity > (int) $item['quantity_available']) {
        $errors['requested_quantity'] = 'The requested quantity exceeds the available stock.';
    }

    // Enforce pickup dates strictly after today in Malaysia time, matching the UI guidelines.
    $timezone = new DateTimeZone('Asia/Kuala_Lumpur');
    $today = new DateTimeImmutable('today', $timezone);
    $date = is_string($pickupDate) && preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $pickupDate)
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $pickupDate, $timezone)
        : false;
    if ($date === false || $date->format('Y-m-d') !== $pickupDate || $date <= $today) {
        $errors['pickup_date'] = 'Choose a valid pickup date after today.';
    }

    return [
        'errors' => $errors,
        'values' => [
            'client_name' => $name,
            'contact_number' => is_string($contact) ? $contact : '',
            'item_id' => $itemId,
            'requested_quantity' => $quantity,
            'pickup_date' => is_string($pickupDate) ? $pickupDate : '',
        ],
        'item' => $item,
    ];
}

function save_request(PDO $pdo, array $values): ?bool
{
    try {
        $pdo->beginTransaction();

        // The condition prevents concurrent requests from taking stock below zero.
        $update = $pdo->prepare(
            'UPDATE food_items
             SET quantity_available = quantity_available - :qty
             WHERE item_id = :item AND quantity_available >= :needed'
        );
        $update->execute([
            'qty' => $values['requested_quantity'],
            'item' => $values['item_id'],
            'needed' => $values['requested_quantity'],
        ]);
        if ($update->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }

        $insert = $pdo->prepare(
            'INSERT INTO client_requests (client_name, contact_number, item_id, requested_quantity, pickup_date)
             VALUES (:client_name, :contact_number, :item_id, :requested_quantity, :pickup_date)'
        );
        $insert->execute($values);

        $pdo->commit();
        return true;
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log((string) $exception);
        return null;
    }
}
