<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/http.php';
require_once __DIR__ . '/../model/BuyerModel.php';

$user = require_role('buyer');
try {
    $purchases = (new BuyerModel())->getPurchases((int) $user['id']);
} catch (PDOException $exception) {
    error_log('Buyer purchases query failed: ' . $exception->getCode());
    http_response_code(503);
    $purchases = array();
    $loadError = 'Purchase history is temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | My Purchases</title>
  <link rel="stylesheet" href="../style/buyers.css">
  <link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header"><div class="main-nav">
    <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
    <nav class="nav-actions">
      <a href="search.php" class="btn-outline">Browse listings</a>
      <a href="profile.php" class="btn-outline">Profile</a>
      <a href="messages.php" class="btn-outline">Messages</a>
      <a href="../../home/controller/logout.php" class="btn-outline">Logout</a>
    </nav>
  </div></header>
  <main class="page-container">
    <section class="hero-banner"><span class="hero-tag">Buyer account</span><h1 class="hero-title">My Purchases</h1></section>
    <?php if (isset($loadError)): ?><p role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
    <section class="listings-grid">
      <?php if (!$purchases): ?><article class="empty-state-card">No purchases yet. <a href="search.php">Browse listings</a>.</article><?php endif; ?>
      <?php foreach ($purchases as $purchase): ?>
        <article class="listing-card">
          <h2><?= escape_html($purchase['title']) ?></h2>
          <p>Order <?= escape_html($purchase['id']) ?> · <?= escape_html($purchase['date']) ?></p>
          <p>Seller: <?= escape_html($purchase['seller_name']) ?></p>
          <p>Pickup: <?= escape_html($purchase['pickup_location']) ?></p>
          <p>Payment: <?= escape_html($purchase['payment_method']) ?></p>
          <p>Status: <?= escape_html($purchase['order_status']) ?></p>
          <strong>$<?= number_format((float) $purchase['price'], 2) ?></strong>
        </article>
      <?php endforeach; ?>
    </section>
  </main>
</body>
</html>
