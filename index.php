<?php
declare(strict_types=1);

// Read stock on every page request so accepted requests appear immediately.
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

start_admin_session();

$items = db()->query(
    'SELECT item_id, item_name, quantity_available FROM food_items ORDER BY item_id'
)->fetchAll();

$pageTitle = 'Food Items';
$pageCss = 'assets/css/food-items.css';
$activeNav = 'food';
$isAdmin = ($_SESSION['is_admin'] ?? false) === true;
require __DIR__ . '/includes/header.php';
?>
<section class="inventory-page" aria-labelledby="inventory-title">
    <p class="inventory-page__eyebrow">Pantry inventory</p>
    <h1 id="inventory-title">Food items</h1>
    <p class="inventory-page__intro">Browse what’s in stock and request the items you need for pickup.</p>

    <?php if ($items === []): ?>
    <p class="inventory-page__empty">No food items are available right now.</p>
    <?php else: ?>
    <div class="table-scroll" tabindex="0" role="region" aria-label="Food items table">
        <table class="data-table inventory-table">
            <thead>
                <tr>
                    <th scope="col">Item</th>
                    <th scope="col">Available quantity</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <?php
                $quantity = (int) $item['quantity_available'];
                $status = stock_status($quantity);
                $badgeClass = $quantity === 0 ? 'badge--out' : ($quantity < 5 ? 'badge--low' : 'badge--available');
                ?>
                <tr>
                    <th scope="row"><?= e($item['item_name']) ?></th>
                    <td class="number"><?= $quantity ?></td>
                    <td><span class="badge <?= $badgeClass ?>"><?= e($status) ?></span></td>
                    <td class="inventory-table__action">
                        <?php if ($quantity > 0): ?>
                        <a class="button button--primary" href="<?= e(APP_BASE) ?>/request.php?item_id=<?= (int) $item['item_id'] ?>" aria-label="Request <?= e($item['item_name']) ?>">Request</a>
                        <?php else: ?>
                        <button class="button" type="button" disabled aria-label="Request <?= e($item['item_name']) ?>, out of stock">Request</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="table-hint">Swipe table to see more →</p>
    <p class="inventory-page__note">Available quantities may change as requests are received.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
