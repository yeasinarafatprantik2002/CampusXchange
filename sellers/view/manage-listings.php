<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/http.php';
require_once __DIR__ . '/../model/SellerModel.php';

$user = require_role('seller');
try {
    $model = new SellerModel();
    $listings = $model->getListings((int) $user['id']);
    $sales = $model->getSales((int) $user['id']);
} catch (PDOException $exception) {
    error_log('Seller dashboard query failed: ' . $exception->getCode());
    http_response_code(503);
    $listings = array();
    $sales = array();
    $loadError = 'Seller data is temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Manage Listings</title>
  <link rel="stylesheet" href="../style/sellers.css">
  <link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header"><div class="main-nav">
    <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
    <nav class="nav-actions">
      <a href="create-listing.php" class="btn-emerald">Create listing</a>
      <a href="messages.php" class="btn-outline">Messages</a>
      <a href="../../home/controller/logout.php" class="btn-outline">Logout</a>
    </nav>
  </div></header>
  <main class="page-container">
    <section class="form-panel">
      <h1 class="panel-title">Manage your listings</h1>
      <p class="metric-sub">New listings are reviewed by a campus moderator before publication.</p>
    </section>
    <?php if (isset($loadError)): ?><p role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
    <section class="listings-grid">
      <?php if (!$listings): ?><article class="empty-state-card">You have not created any listings.</article><?php endif; ?>
      <?php foreach ($listings as $listing): ?>
        <article class="listing-card">
          <h2><?= escape_html($listing['title']) ?></h2>
          <p><?= escape_html($listing['category']) ?> · <?= escape_html($listing['condition']) ?></p>
          <p>$<?= number_format((float) $listing['price'], 2) ?> · <?= escape_html($listing['pickup_location']) ?></p>
          <p>Status: <strong><?= escape_html(ucfirst($listing['status'])) ?></strong></p>
          <?php if ($listing['photos']): ?><img src="../../<?= escape_html($listing['photos'][0]) ?>" alt="" loading="lazy" style="max-width:100%;height:auto"><?php endif; ?>
          <?php if (in_array($listing['status'], array('pending', 'active'), true)): ?>
            <form method="post" action="../controller/listings.php">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="listing_id" value="<?= (int) $listing['id'] ?>">
              <button type="submit" class="btn-action-suspend">Remove listing</button>
            </form>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </section>
    <section class="panel-section">
      <h2>Sales ledger</h2>
      <?php if (!$sales): ?><p>No completed sales yet.</p><?php else: ?>
        <div class="data-table-wrapper"><table class="data-table">
          <thead><tr><th>Order</th><th>Item</th><th>Buyer</th><th>Price</th><th>Pickup</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($sales as $sale): ?>
            <tr>
              <td><?= escape_html($sale['order_code']) ?></td>
              <td><?= escape_html($sale['title']) ?></td>
              <td><?= escape_html($sale['buyer_name']) ?></td>
              <td>$<?= number_format((float) $sale['unit_price'], 2) ?></td>
              <td><?= escape_html($sale['pickup_location']) ?></td>
              <td><?= escape_html($sale['order_status']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
