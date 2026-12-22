<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_role('seller');
$formState = consume_form_state('listing-create');
$formErrors = $formState['errors'];
$formValues = $formState['values'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Create Listing</title>
  <link rel="stylesheet" href="../style/sellers.css">
  <link rel="stylesheet" href="../../home/style/validation.css">
  <link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header"><div class="main-nav">
    <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
    <nav class="nav-actions"><a href="manage-listings.php" class="btn-outline">My listings</a></nav>
  </div></header>
  <main class="page-container">
    <section class="form-panel">
      <h1 class="panel-title">Create a campus listing</h1>
      <p class="metric-sub">Listings become searchable after moderator approval. Upload up to five JPEG, PNG, or WebP photos (5 MB each).</p>
      <form id="createListingForm" method="post" action="../controller/listings.php" enctype="multipart/form-data" novalidate>
        <?php if ($formState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($formState['form_error']) ?></p><?php endif; ?>
        <input type="hidden" name="action" value="create">
        <div class="form-group">
          <label for="listingTitle">Title</label>
          <input id="listingTitle" name="title" type="text" minlength="3" maxlength="120" value="<?= escape_html($formValues['title'] ?? '') ?>" required>
          <span id="listingTitleError" class="field-error" role="alert"><?= form_error_text($formErrors, 'title') ?></span>
        </div>
        <div class="form-group">
          <label for="listingCategory">Category</label>
          <select id="listingCategory" name="category" required>
            <option value="">Select category</option>
            <option value="Laptops & Computers" <?= ($formValues['category'] ?? '') === 'Laptops & Computers' ? 'selected' : '' ?>>Laptops &amp; Computers</option>
            <option value="Calculators & Math" <?= ($formValues['category'] ?? '') === 'Calculators & Math' ? 'selected' : '' ?>>Calculators &amp; Math</option>
            <option value="Tablets & E-Readers" <?= ($formValues['category'] ?? '') === 'Tablets & E-Readers' ? 'selected' : '' ?>>Tablets &amp; E-Readers</option>
            <option value="Audio & Accessories" <?= ($formValues['category'] ?? '') === 'Audio & Accessories' ? 'selected' : '' ?>>Audio &amp; Accessories</option>
            <option value="Campus Transit" <?= ($formValues['category'] ?? '') === 'Campus Transit' ? 'selected' : '' ?>>Campus Transit</option>
            <option value="Engineering & Lab Gear" <?= ($formValues['category'] ?? '') === 'Engineering & Lab Gear' ? 'selected' : '' ?>>Engineering &amp; Lab Gear</option>
          </select>
          <span id="listingCategoryError" class="field-error" role="alert"><?= form_error_text($formErrors, 'category') ?></span>
        </div>
        <div class="form-group">
          <label for="listingCondition">Condition</label>
          <select id="listingCondition" name="condition" required>
            <option value="">Select condition</option>
            <option value="Factory Sealed / Calibrated" <?= ($formValues['condition'] ?? '') === 'Factory Sealed / Calibrated' ? 'selected' : '' ?>>Factory Sealed / Calibrated</option>
            <option value="Field Tested" <?= ($formValues['condition'] ?? '') === 'Field Tested' ? 'selected' : '' ?>>Field Tested</option>
            <option value="Refurbished Core" <?= ($formValues['condition'] ?? '') === 'Refurbished Core' ? 'selected' : '' ?>>Refurbished Core</option>
            <option value="Surplus Salvage" <?= ($formValues['condition'] ?? '') === 'Surplus Salvage' ? 'selected' : '' ?>>Surplus Salvage</option>
          </select>
          <span id="listingConditionError" class="field-error" role="alert"><?= form_error_text($formErrors, 'condition') ?></span>
        </div>
        <div class="form-group">
          <label for="listingPrice">Price</label>
          <input id="listingPrice" name="price" type="number" min="0.01" max="10000000" step="0.01" value="<?= escape_html($formValues['price'] ?? '') ?>" required>
          <span id="listingPriceError" class="field-error" role="alert"><?= form_error_text($formErrors, 'price') ?></span>
        </div>
        <div class="form-group">
          <label for="listingDescription">Description</label>
          <textarea id="listingDescription" name="description" minlength="10" maxlength="5000" required><?= escape_html($formValues['description'] ?? '') ?></textarea>
          <span id="listingDescriptionError" class="field-error" role="alert"><?= form_error_text($formErrors, 'description') ?></span>
        </div>
        <div class="form-group">
          <label for="listingPickup">Pickup location</label>
          <input id="listingPickup" name="pickup_location" type="text" minlength="3" maxlength="120" value="<?= escape_html($formValues['pickup_location'] ?? '') ?>" required>
          <span id="listingPickupError" class="field-error" role="alert"><?= form_error_text($formErrors, 'pickup_location') ?></span>
        </div>
        <div class="form-group">
          <label for="listingPhotos">Photos</label>
          <input id="listingPhotos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
          <span id="listingPhotosError" class="field-error" role="alert"><?= form_error_text($formErrors, 'photos') ?></span>
        </div>
        <button type="submit" class="btn-emerald">Submit for review</button>
      </form>
    </section>
  </main>
  <script src="../../home/script/inline-validation.js"></script>
  <script src="../script/sellers.js"></script>
</body>
</html>
