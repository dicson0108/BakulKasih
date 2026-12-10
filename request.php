<?php
declare(strict_types=1);

// Redirect successful POSTs so refreshing the result cannot submit twice.
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/request_service.php';

start_admin_session();
$isAdmin = ($_SESSION['is_admin'] ?? false) === true;
$pdo = db();
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$cookieName = 'bakul_kasih_item';
$selectedItemId = null;
$preferredItemId = null;
$errors = [];
$values = [];
$saveError = null;
$saved = false;
$success = null;

if ($isPost) {
    $result = validate_request($pdo, $_POST);
    $errors = $result['errors'];
    $selectedItemId = $result['item'] === null ? null : $result['values']['item_id'];
    $preferredItemId = $selectedItemId;
    $values = $_POST;

    if ($errors === []) {
        $saved = save_request($pdo, $result['values']);
        if ($saved === false) {
            $errors['requested_quantity'] = 'Stock changed. Enter a lower quantity or choose another item.';
        } elseif ($saved === null) {
            $saveError = 'Try submitting your request again in a moment.';
        } else {
            $_SESSION['request_success'] = [
                'item' => $result['item']['item_name'],
                'quantity' => $result['values']['requested_quantity'],
            ];
        }
    }
} else {
    $linkedItem = filter_input(INPUT_GET, 'item_id', FILTER_VALIDATE_INT);
    $cookieItem = filter_input(INPUT_COOKIE, $cookieName, FILTER_VALIDATE_INT);
    // Only persist the cookie when the user explicitly selects an item via POST or ?item_id=.
    if ($linkedItem && find_food_item($pdo, $linkedItem) !== null) {
        $selectedItemId = $preferredItemId = $linkedItem;
    } elseif ($cookieItem && find_food_item($pdo, $cookieItem) !== null) {
        $selectedItemId = $cookieItem;
    }

    // Consume the one-time flash message set before the 303 redirect.
    if (($_GET['success'] ?? null) === '1') {
        $success = $_SESSION['request_success'] ?? null;
        unset($_SESSION['request_success']);
    }
}

if ($preferredItemId !== null) {
    setcookie($cookieName, (string) $preferredItemId, [
        'expires' => time() + 30 * 86400,
        'path' => APP_BASE,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

if ($saved === true) {
    header('Location: ' . APP_BASE . '/request.php?success=1', true, 303);
    exit;
}

$items = $pdo->query(
    'SELECT item_id, item_name, quantity_available FROM food_items ORDER BY item_id'
)->fetchAll(PDO::FETCH_UNIQUE);

$fields = [
    'client_name' => ['Client name', 'Use the name you’ll give at pickup.', 'type="text" autocomplete="name" placeholder="Enter your full name"'],
    'contact_number' => ['Contact number', 'Enter 10–11 digits.', 'type="text" inputmode="numeric" autocomplete="tel" placeholder="Enter your phone number"'],
    'item_id' => ['Food item', 'Choose one item from the list.', ''],
    'requested_quantity' => ['Requested quantity', 'Enter a whole number within the available stock.', 'type="number" min="1" step="1" placeholder="1"'],
    'pickup_date' => ['Pickup date', 'Choose a date after today.', 'type="date"'],
];
$firstInvalid = array_key_first(array_intersect_key($fields, $errors));
$pageTitle = 'Request Food';
$pageCss = 'assets/css/request.css';
$activeNav = 'request';
require __DIR__ . '/includes/header.php';
?>
<div class="split-page">
    <aside class="split-page__aside" aria-label="Pickup guidelines">
        <span class="split-page__eyebrow">Client Pickup Request</span>
        <h2>Request essential food items</h2>
        <p>Select an available pantry item and choose a pickup date. Our team prepares each basket ahead of your visit.</p>
        <ul class="split-page__highlights">
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>One food item per request</span>
            </li>
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>Pickups scheduled from tomorrow onward</span>
            </li>
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>Live pantry stock updated on submit</span>
            </li>
        </ul>
    </aside>

    <section class="split-page__card request-card" aria-labelledby="request-title">
        <h1 id="request-title">Request food</h1>
        <p class="split-page__intro">Fill in your details to request a pantry item.</p>

        <?php if ($errors !== [] || $saveError !== null): ?>
        <div class="feedback feedback--error request-card__feedback" role="alert">
            <span class="feedback__icon request-card__feedback-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
            </span>
            <div>
                <strong><?= $saveError === null ? 'Check your request' : 'We couldn’t save your request' ?></strong>
                <?php if ($saveError !== null): ?>
                <p><?= e($saveError) ?></p>
                <?php elseif (count($errors) === 1): ?>
                <p><a href="#<?= e($firstInvalid) ?>"><?= e($errors[$firstInvalid]) ?></a></p>
                <?php else: ?>
                <ul>
                    <?php foreach ($errors as $field => $error): ?>
                    <li><a href="#<?= e($field) ?>"><?= e($error) ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
        <?php elseif ($success !== null): ?>
        <div class="feedback feedback--success request-card__feedback" role="status">
            <span class="feedback__icon request-card__feedback-icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            <div>
                <strong>Request submitted</strong>
                <p>Your request for <?= e($success['item']) ?> (quantity <?= e($success['quantity']) ?>) was saved.</p>
                <p><a href="<?= e(APP_BASE) ?>/index.php">View updated food items</a></p>
            </div>
        </div>
        <?php endif; ?>

        <form action="<?= e(APP_BASE) ?>/request.php" method="post" novalidate>
            <?php foreach ($fields as $field => [$label, $hint, $attributes]): ?>
            <?php if ($field === 'requested_quantity'): ?>
            <div class="form-row--two">
            <?php endif; ?>
            <?php
            $error = $errors[$field] ?? null;
            $description = $field . ($error === null ? '-hint' : '-error');
            $value = is_string($values[$field] ?? null) ? $values[$field] : '';
            ?>
            <div class="form-field">
                <label for="<?= e($field) ?>"><?= e($label) ?></label>
                <?php if ($field === 'item_id'): ?>
                <select id="<?= e($field) ?>" name="<?= e($field) ?>" required aria-describedby="<?= e($description) ?>"<?= $error !== null ? ' aria-invalid="true"' : '' ?><?= $field === $firstInvalid ? ' autofocus' : '' ?>>
                    <option value="">Choose a food item</option>
                    <?php foreach ($items as $itemId => $item): ?>
                    <?php $quantity = (int) $item['quantity_available']; ?>
                    <option value="<?= (int) $itemId ?>"<?= $selectedItemId === (int) $itemId ? ' selected' : '' ?>>
                        <?= e($item['item_name']) ?> (<?= $quantity ?> available<?= $quantity === 0 ? ' · Out of stock' : '' ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php else: ?>
                <input id="<?= e($field) ?>" name="<?= e($field) ?>" <?= $attributes ?> value="<?= e($value) ?>" required aria-describedby="<?= e($description) ?>"<?= $error !== null ? ' aria-invalid="true"' : '' ?><?= $field === $firstInvalid ? ' autofocus' : '' ?>>
                <?php endif; ?>
                <small id="<?= e($description) ?>" class="<?= $error === null ? 'form-hint' : 'field-error' ?>"><?= e($error ?? $hint) ?></small>
            </div>
            <?php if ($field === 'pickup_date'): ?>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>

            <div class="request-card__actions">
                <button class="button button--primary" type="submit">Submit request</button>
                <a class="button request-card__back" href="<?= e(APP_BASE) ?>/index.php">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    <span>Back to food items</span>
                </a>
            </div>
        </form>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
