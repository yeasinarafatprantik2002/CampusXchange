<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/ModeratorModel.php';

$user = require_role('moderator');
$reviewState = consume_form_state('moderator-review');
$reviewErrors = $reviewState['errors'];
$reviewValues = $reviewState['values'];
try {
    $model = new ModeratorModel();
    $pendingListings = $model->getPendingListings();
    $reports = $model->getPendingReports();
} catch (PDOException $exception) {
    error_log('Moderator queue query failed: ' . $exception->getCode());
    http_response_code(503);
    $pendingListings = array();
    $reports = array();
    $loadError = 'Moderation queues are temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Safety Review</title><link rel="stylesheet" href="../style/moderators.css"><link rel="stylesheet" href="../../home/style/validation.css"><link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header"><div class="main-nav">
    <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
    <nav class="nav-actions"><span><?= escape_html($user['name']) ?> · Moderator</span><a href="../../home/controller/logout.php" class="btn-outline">Logout</a></nav>
  </div></header>
  <main class="page-container">
    <section class="panel-section"><h1 class="panel-title">Marketplace Safety Review</h1></section>
    <?php if (isset($loadError)): ?><p role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
    <?php if ($reviewState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($reviewState['form_error']) ?></p><?php endif; ?>

    <section class="panel-section">
      <h2>Listings waiting for verification</h2>
      <?php if (!$pendingListings): ?><p>No listings are waiting for review.</p><?php endif; ?>
      <div class="listings-grid">
        <?php foreach ($pendingListings as $listing): ?>
          <article class="role-portal-card">
            <h3><?= escape_html($listing['title']) ?></h3>
            <p><?= escape_html($listing['category']) ?> · <?= escape_html($listing['condition_label']) ?></p>
            <p>Seller: <?= escape_html($listing['seller_name']) ?></p>
            <p>$<?= number_format((float) $listing['price'], 2) ?> · <?= escape_html($listing['pickup_location']) ?></p>
            <p><?= escape_html($listing['description']) ?></p>
            <?php foreach ($listing['photos'] as $photo): ?>
              <img src="../../<?= escape_html($photo) ?>" alt="<?= escape_html($listing['title']) ?>" loading="lazy" style="max-width:180px;height:auto">
            <?php endforeach; ?>
            <form method="post" action="../controller/review.php" class="card-actions-row">
              <input type="hidden" name="action" value="listing">
              <input type="hidden" name="listing_id" value="<?= (int) $listing['id'] ?>">
              <button type="submit" name="decision" value="approve" class="btn-cyan">Approve listing</button>
              <button type="submit" name="decision" value="remove" class="btn-warn">Remove listing</button>
              <span id="listingDecision<?= (int) $listing['id'] ?>Error" class="field-error" role="alert"><?= ($reviewValues['action'] ?? '') === 'listing' && (int) ($reviewValues['listing_id'] ?? 0) === (int) $listing['id'] ? form_error_text($reviewErrors, 'decision') : '' ?></span>
            </form>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="panel-section">
      <h2>Reported listings</h2>
      <?php if (!$reports): ?><p>No reports are awaiting review.</p><?php endif; ?>
      <div class="listings-grid">
        <?php foreach ($reports as $report): ?>
          <article class="role-portal-card">
            <h3><?= escape_html($report['title']) ?></h3>
            <p>Report #<?= (int) $report['id'] ?> · <?= escape_html($report['reason']) ?></p>
            <p>Reported by <?= escape_html($report['reporter_name']) ?> · Seller <?= escape_html($report['seller_name']) ?></p>
            <p><?= escape_html($report['details']) ?></p>
            <?php foreach ($report['photos'] as $photo): ?>
              <img src="../../<?= escape_html($photo) ?>" alt="<?= escape_html($report['title']) ?>" loading="lazy" style="max-width:180px;height:auto">
            <?php endforeach; ?>
            <form method="post" action="../controller/review.php" novalidate>
              <input type="hidden" name="action" value="report">
              <input type="hidden" name="report_id" value="<?= (int) $report['id'] ?>">
              <label>Resolution note <textarea id="resolutionNote<?= (int) $report['id'] ?>" name="resolution_note" maxlength="1000"><?= ($reviewValues['action'] ?? '') === 'report' && (int) ($reviewValues['report_id'] ?? 0) === (int) $report['id'] ? escape_html($reviewValues['resolution_note'] ?? '') : '' ?></textarea></label>
              <span id="resolutionNote<?= (int) $report['id'] ?>Error" class="field-error" role="alert"><?= ($reviewValues['action'] ?? '') === 'report' && (int) ($reviewValues['report_id'] ?? 0) === (int) $report['id'] ? form_error_text($reviewErrors, 'resolution_note') : '' ?></span>
              <button type="submit" name="decision" value="resolve" class="btn-warn">Remove listing and resolve</button>
              <button type="submit" name="decision" value="dismiss" class="btn-outline">Dismiss report</button>
              <span id="reportDecision<?= (int) $report['id'] ?>Error" class="field-error" role="alert"><?= ($reviewValues['action'] ?? '') === 'report' && (int) ($reviewValues['report_id'] ?? 0) === (int) $report['id'] ? form_error_text($reviewErrors, 'decision') : '' ?></span>
            </form>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>
  <script src="../../home/script/inline-validation.js"></script>
  <script src="../script/moderators.js"></script>
</body>
</html>
