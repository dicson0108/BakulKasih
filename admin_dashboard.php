<?php
declare(strict_types=1);

// Check the admin session before loading private request data.
require_once __DIR__ . '/includes/auth.php';
require_admin();

require_once __DIR__ . '/includes/db.php';

$connection = db();
$requests = $connection->query(
    'SELECT client_requests.client_name, client_requests.contact_number, food_items.item_name,
            client_requests.requested_quantity, client_requests.pickup_date
     FROM client_requests
     JOIN food_items ON food_items.item_id = client_requests.item_id
     ORDER BY client_requests.pickup_date, client_requests.request_id'
)->fetchAll();
$lowStockItems = $connection->query(
    'SELECT item_name, quantity_available FROM food_items
     WHERE quantity_available < 5
     ORDER BY quantity_available, item_name'
)->fetchAll();

$pageTitle = 'Administrator dashboard';
$pageCss = 'assets/css/admin-dashboard.css';
$activeNav = 'dashboard';
$isAdmin = true;
require __DIR__ . '/includes/header.php';
?>
<section class="dashboard" aria-labelledby="dashboard-title">
    <p class="dashboard__eyebrow">Pantry administration</p>
    <div class="dashboard__heading">
        <div>
            <h1 id="dashboard-title">Administrator dashboard</h1>
            <p>Review client requests and check which items are running low.</p>
        </div>
        <form method="post" action="<?= e(APP_BASE) ?>/logout.php">
            <button class="button button--secondary" type="submit">Log out</button>
        </form>
    </div>

    <section class="dashboard__section" aria-labelledby="client-requests-title">
        <h2 id="client-requests-title">Client requests</h2>
        <?php if ($requests === []): ?>
        <p class="dashboard__empty">No requests yet.</p>
        <?php else: ?>
        <div class="table-scroll" tabindex="0" role="region" aria-labelledby="client-requests-title">
            <table class="data-table dashboard__table dashboard__table--requests">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Contact number</th>
                        <th scope="col">Food item</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Pickup date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request): ?>
                    <tr>
                        <th scope="row"><?= e($request['client_name']) ?></th>
                        <td class="number"><?= e($request['contact_number']) ?></td>
                        <td><?= e($request['item_name']) ?></td>
                        <td class="number"><?= (int) $request['requested_quantity'] ?></td>
                        <td><?= e((new DateTimeImmutable($request['pickup_date']))->format('j M Y')) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="table-hint">Swipe table to see more →</p>
        <?php endif; ?>
    </section>

    <section class="dashboard__section" aria-labelledby="low-stock-title">
        <h2 id="low-stock-title">Low-stock items</h2>
        <p class="dashboard__description">Items with fewer than 5 units available.</p>
        <?php if ($lowStockItems === []): ?>
        <p class="dashboard__empty">No low-stock items.</p>
        <?php else: ?>
        <div class="table-scroll" tabindex="0" role="region" aria-labelledby="low-stock-title">
            <table class="data-table dashboard__table dashboard__table--stock">
                <thead>
                    <tr>
                        <th scope="col">Item</th>
                        <th scope="col">Available quantity</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStockItems as $item): ?>
                    <?php $quantity = (int) $item['quantity_available']; ?>
                    <tr>
                        <th scope="row"><?= e($item['item_name']) ?></th>
                        <td class="number"><?= $quantity ?></td>
                        <td><span class="badge <?= $quantity === 0 ? 'badge--out' : 'badge--low' ?>"><?= e(stock_status($quantity)) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="table-hint">Swipe table to see more →</p>
        <?php endif; ?>
    </section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
