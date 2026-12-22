<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../../buyers/model/BuyerModel.php';

$user = require_role('buyer');
$model = new BuyerModel();
$profile = array();
$receipt = null;
$loadError = '';
$checkoutState = consume_form_state('checkout');
$checkoutErrors = $checkoutState['errors'];
$checkoutValues = $checkoutState['values'];
$orderCode = isset($_GET['order']) && is_string($_GET['order']) ? trim($_GET['order']) : '';

try {
    $profile = $model->getProfile((int) $user['id']);
    if ($orderCode !== '') {
        $receipt = $model->getOrderReceipt((int) $user['id'], $orderCode);
        if (!$receipt) {
            http_response_code(404);
        }
    }
} catch (PDOException $exception) {
    error_log('Cart page query failed: ' . $exception->getCode());
    http_response_code(503);
    $loadError = 'Checkout information is temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Cart and Checkout</title>
  <link rel="stylesheet" href="../style/portal.css">
  <link rel="stylesheet" href="../style/validation.css">
  <link rel="stylesheet" href="../style/theme.css">
</head>
<body>
  <header class="system-header">
    <div class="main-nav">
      <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
      <nav class="nav-right-actions">
        <a href="../../buyers/view/search.php" class="btn-back-home">Browse listings</a>
        <a href="../../buyers/view/profile.php" class="btn-outline">Profile</a>
        <a href="../../buyers/view/purchases.php" class="btn-outline">Purchases</a>
        <a href="../../home/controller/logout.php" class="btn-outline">Logout</a>
      </nav>
    </div>
  </header>
  <main class="page-container">
    <section class="hero-showcase">
      <span class="hero-tag">Buyer checkout</span>
      <h1 class="hero-title"><?= $receipt ? 'ORDER RECEIPT' : 'YOUR CART' ?></h1>
      <p class="hero-desc">Listing prices and availability are confirmed by the server when your order is placed.</p>
    </section>
    <?php if ($loadError !== ''): ?><p role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
    <?php if ($orderCode !== '' && !$receipt && $loadError === ''): ?>
      <section class="empty-state-card"><h2>Order not found</h2><p>This order does not belong to your account or no longer exists.</p><a href="../../buyers/view/purchases.php" class="btn-cyan">View purchases</a></section>
    <?php elseif ($receipt): ?>
      <section class="order-receipt-card">
        <h2>Order <?= escape_html($receipt['order_code']) ?></h2>
        <p>Status: <?= escape_html(ucfirst($receipt['status'])) ?></p>
        <p>Pickup: <?= escape_html($receipt['pickup_location']) ?></p>
        <p>Payment method: <?= escape_html($receipt['payment_method']) ?></p>
        <ul>
          <?php foreach ($receipt['items'] as $item): ?>
            <li><?= escape_html($item['title']) ?> — <?= escape_html($item['seller_name']) ?>, $<?= number_format((float) $item['unit_price'], 2) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Subtotal: $<?= number_format((float) $receipt['subtotal'], 2) ?></p>
        <p>Marketplace fee: $<?= number_format((float) $receipt['reserve_fee'], 2) ?></p>
        <p><strong>Total: $<?= number_format((float) $receipt['total'], 2) ?></strong></p>
        <a href="../../buyers/view/purchases.php" class="btn-cyan">View purchases</a>
        <a href="../../index.php" class="btn-outline">Continue shopping</a>
      </section>
    <?php else: ?>
      <section id="cartEmptySection" class="empty-state-card hidden">
        <h2>Your cart is empty</h2>
        <p>Add listings from the marketplace to start an order.</p>
        <a href="../../index.php" class="btn-cyan">Browse listings</a>
      </section>
      <div id="cartContentSection" class="cart-checkout-layout">
        <section class="cart-items-panel">
          <div class="panel-header"><h2 class="section-title">Items in your cart</h2><button id="clearCartBtn" type="button" class="btn-outline">Clear cart</button></div>
          <table class="cart-table">
            <thead><tr><th>Listing</th><th>Price</th><th>Quantity</th><th>Action</th></tr></thead>
            <tbody id="cartTableBody"></tbody>
          </table>
        </section>
        <section class="order-summary-panel">
          <h2 class="section-title">Order summary</h2>
          <p>Subtotal <strong id="cartSubtotalVal">$0.00</strong></p>
          <p>Marketplace fee <strong id="cartReserveFeeVal">Calculated at checkout</strong></p>
          <p>Total is confirmed after the server checks listing availability.</p>
          <form id="checkoutForm" method="post" action="../controller/checkout.php" class="checkout-box" novalidate>
            <h3 class="role-card-title">Campus handover details</h3>
            <?php if ($checkoutState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($checkoutState['form_error']) ?></p><?php endif; ?>
            <p>Buyer: <?= escape_html($user['name']) ?> (<?= escape_html($user['email']) ?>)</p>
            <p>Student ID: <?= escape_html($profile['student_id'] ?? 'Not set') ?> · <a href="../../buyers/view/profile.php">Manage profile</a></p>
            <input id="checkoutStudentId" name="student_id" type="hidden" value="<?= escape_html($checkoutValues['student_id'] ?? ($profile['student_id'] ?? '')) ?>">
            <span id="checkoutStudentIdError" class="field-error" role="alert"><?= form_error_text($checkoutErrors, 'student_id') ?></span>
            <label for="checkoutLocation">Pickup location</label>
            <select id="checkoutLocation" name="pickup_location" required>
              <option value="Student Union Lobby" <?= ($checkoutValues['pickup_location'] ?? '') === 'Student Union Lobby' ? 'selected' : '' ?>>Student Union Lobby</option>
              <option value="Main University Library" <?= ($checkoutValues['pickup_location'] ?? '') === 'Main University Library' ? 'selected' : '' ?>>Main University Library</option>
              <option value="Engineering & Technology Hall" <?= ($checkoutValues['pickup_location'] ?? '') === 'Engineering & Technology Hall' ? 'selected' : '' ?>>Engineering &amp; Technology Hall</option>
              <option value="North Quad Residential Center" <?= ($checkoutValues['pickup_location'] ?? '') === 'North Quad Residential Center' ? 'selected' : '' ?>>North Quad Residential Center</option>
              <option value="Campus Dining Hub" <?= ($checkoutValues['pickup_location'] ?? '') === 'Campus Dining Hub' ? 'selected' : '' ?>>Campus Dining Hub</option>
            </select>
            <span id="checkoutLocationError" class="field-error" role="alert"><?= form_error_text($checkoutErrors, 'pickup_location') ?></span>
            <label for="checkoutPaymentMethod">Payment method</label>
            <select id="checkoutPaymentMethod" name="payment_method" required>
              <option value="Cash on In-Person Handover" <?= ($checkoutValues['payment_method'] ?? '') === 'Cash on In-Person Handover' ? 'selected' : '' ?>>Cash on In-Person Handover</option>
              <option value="Campus Escrow Protection" <?= ($checkoutValues['payment_method'] ?? '') === 'Campus Escrow Protection' ? 'selected' : '' ?>>Campus Escrow Protection</option>
              <option value="Student Account / Campus Pay" <?= ($checkoutValues['payment_method'] ?? '') === 'Student Account / Campus Pay' ? 'selected' : '' ?>>Student Account / Campus Pay</option>
            </select>
            <span id="checkoutPaymentMethodError" class="field-error" role="alert"><?= form_error_text($checkoutErrors, 'payment_method') ?></span>
            <label for="checkoutNotes">Order notes (optional)</label>
            <textarea id="checkoutNotes" name="notes" maxlength="500"><?= escape_html($checkoutValues['notes'] ?? '') ?></textarea>
            <span id="checkoutNotesError" class="field-error" role="alert"><?= form_error_text($checkoutErrors, 'notes') ?></span>
            <input type="hidden" name="items" id="checkoutItems" value="">
            <span id="checkoutItemsError" class="field-error" role="alert"><?= form_error_text($checkoutErrors, 'items') ?></span>
            <button type="submit" class="btn-confirm-checkout" <?= empty($profile['student_id']) ? 'disabled' : '' ?>>Place order</button>
            <?php if (empty($profile['student_id'])): ?><p role="alert">Save your student ID in your buyer profile before checkout.</p><?php endif; ?>
          </form>
        </section>
      </div>
    <?php endif; ?>
  </main>
  <?php if ($receipt): ?>
    <script>
      try {
        localStorage.removeItem("ag_cart");
      } catch (error) {
        console.error("Could not clear the completed cart from browser storage.", error);
      }
    </script>
  <?php elseif ($orderCode === ''): ?>
    <script src="../script/inline-validation.js"></script>
    <script src="../script/cart.js"></script>
  <?php endif; ?>
</body>
</html>
