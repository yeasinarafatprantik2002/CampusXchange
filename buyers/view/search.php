<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/BuyerModel.php';

$user = require_role('buyer');
$reportState = consume_form_state('listing-report');
$reportErrors = $reportState['errors'];
$reportValues = $reportState['values'];
$reportListingId = (int) ($reportValues['listing_id'] ?? 0);
$filters = array(
    'query' => isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '',
    'category' => isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : '',
    'condition' => isset($_GET['condition']) && is_string($_GET['condition']) ? trim($_GET['condition']) : '',
    'min_price' => isset($_GET['min_price']) && is_string($_GET['min_price']) ? trim($_GET['min_price']) : '',
    'max_price' => isset($_GET['max_price']) && is_string($_GET['max_price']) ? trim($_GET['max_price']) : '',
    'sort' => isset($_GET['sort']) && is_string($_GET['sort']) ? trim($_GET['sort']) : 'newest',
);
$searchErrors = array();
$queryFilters = $filters;
$errors = array();
if (strlen($filters['query']) > 120) {
    $searchErrors['query'] = 'Search text cannot exceed 120 characters.';
    $queryFilters['query'] = '';
}
$validCategories = array('Laptops & Computers', 'Calculators & Math', 'Tablets & E-Readers', 'Audio & Accessories', 'Campus Transit', 'Engineering & Lab Gear');
if ($filters['category'] !== '' && !in_array($filters['category'], $validCategories, true)) {
    $searchErrors['category'] = 'Select a valid category.';
    $queryFilters['category'] = '';
}
$validConditions = array('Factory Sealed / Calibrated', 'Field Tested', 'Refurbished Core', 'Surplus Salvage');
if ($filters['condition'] !== '' && !in_array($filters['condition'], $validConditions, true)) {
    $searchErrors['condition'] = 'Select a valid condition.';
    $queryFilters['condition'] = '';
}
if (!in_array($filters['sort'], array('newest', 'oldest', 'price-low', 'price-high'), true)) {
    $searchErrors['sort'] = 'Select a valid sort order.';
    $queryFilters['sort'] = 'newest';
}
foreach (array('min_price', 'max_price') as $priceFilter) {
    if ($filters[$priceFilter] !== '' && (!is_numeric($filters[$priceFilter]) || (float) $filters[$priceFilter] < 0)) {
        $searchErrors[$priceFilter] = 'Enter a non-negative price.';
        $queryFilters[$priceFilter] = '';
    }
}
if ($filters['min_price'] !== '' && $filters['max_price'] !== '' && (float) $filters['min_price'] > (float) $filters['max_price']) {
    $searchErrors['min_price'] = 'Minimum price cannot exceed maximum price.';
    $queryFilters['min_price'] = '';
}

try {
    $listings = (new BuyerModel())->listActiveListings($queryFilters);
} catch (PDOException $exception) {
    error_log('Marketplace listing query failed: ' . $exception->getCode());
    http_response_code(503);
    $listings = array();
    $errors[] = 'Marketplace listings are temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Browse Listings</title>
  <link rel="stylesheet" href="../style/buyers.css">
  <link rel="stylesheet" href="../../home/style/validation.css">
  <link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header">
    <div class="main-nav">
      <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
      <nav class="nav-actions">
        <span><?= escape_html($user['name']) ?> · Buyer</span>
        <a href="profile.php" class="btn-outline">Profile</a>
        <a href="purchases.php" class="btn-primary">My Purchases</a>
        <a href="messages.php" class="btn-outline">Messages</a>
        <a href="../../home/view/cart.php" class="btn-outline">Cart</a>
        <a href="../../home/controller/logout.php" class="btn-outline">Logout</a>
      </nav>
    </div>
  </header>

  <main class="page-container">
    <section class="hero-banner">
      <span class="hero-tag">Verified Student Exchange</span>
      <h1 class="hero-title">Browse Campus Listings</h1>
      <p class="hero-desc">Find verified items listed by campus sellers.</p>
    </section>

    <?php if ($errors): ?><p class="form-error" role="alert"><?= escape_html($errors[0]) ?></p><?php endif; ?>
    <?php if ($reportState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($reportState['form_error']) ?></p><?php endif; ?>

    <form id="buyerSearchForm" method="get" class="search-filter-panel" novalidate>
      <div class="filter-group">
        <label>Search <input id="searchQuery" name="q" value="<?= escape_html($filters['query']) ?>" maxlength="120"></label>
        <span id="searchQueryError" class="field-error" role="alert"><?= form_error_text($searchErrors, 'query') ?></span>
      </div>
      <div class="filter-group">
        <label>Category
          <select id="searchCategory" name="category">
            <option value="">All categories</option>
            <?php foreach (array('Laptops & Computers', 'Calculators & Math', 'Tablets & E-Readers', 'Audio & Accessories', 'Campus Transit', 'Engineering & Lab Gear') as $category): ?>
              <option value="<?= escape_html($category) ?>" <?= $filters['category'] === $category ? 'selected' : '' ?>><?= escape_html($category) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <span id="searchCategoryError" class="field-error" role="alert"><?= form_error_text($searchErrors, 'category') ?></span>
      </div>
      <div class="filter-group">
        <label>Condition
          <select id="searchCondition" name="condition">
            <option value="">Any condition</option>
            <?php foreach (array('Factory Sealed / Calibrated', 'Field Tested', 'Refurbished Core', 'Surplus Salvage') as $condition): ?>
              <option value="<?= escape_html($condition) ?>" <?= $filters['condition'] === $condition ? 'selected' : '' ?>><?= escape_html($condition) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <span id="searchConditionError" class="field-error" role="alert"><?= form_error_text($searchErrors, 'condition') ?></span>
      </div>
      <div class="filter-group">
        <label>Min price <input id="searchMinPrice" type="number" min="0" step="0.01" name="min_price" value="<?= escape_html($filters['min_price']) ?>"></label>
        <span id="searchMinPriceError" class="field-error" role="alert"><?= form_error_text($searchErrors, 'min_price') ?></span>
      </div>
      <div class="filter-group">
        <label>Max price <input id="searchMaxPrice" type="number" min="0" step="0.01" name="max_price" value="<?= escape_html($filters['max_price']) ?>"></label>
        <span id="searchMaxPriceError" class="field-error" role="alert"><?= form_error_text($searchErrors, 'max_price') ?></span>
      </div>
      <div class="filter-group">
        <label>Sort
          <select id="searchSort" name="sort">
            <?php foreach (array('newest' => 'Newest', 'oldest' => 'Oldest', 'price-low' => 'Price: low to high', 'price-high' => 'Price: high to low') as $sort => $label): ?>
              <option value="<?= escape_html($sort) ?>" <?= $filters['sort'] === $sort ? 'selected' : '' ?>><?= escape_html($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <span id="searchSortError" class="field-error" role="alert"><?= form_error_text($searchErrors, 'sort') ?></span>
      </div>
      <div class="filter-actions">
        <button type="submit" class="btn-primary">Search</button>
        <a href="search.php" class="btn-outline">Reset</a>
      </div>
    </form>

    <p><?= count($listings) ?> active listing(s)</p>
    <section class="listings-grid">
      <?php if (!$listings): ?>
        <article class="empty-state-card">No listings match your search. Check back after sellers publish items.</article>
      <?php endif; ?>
      <?php foreach ($listings as $listing): ?>
        <?php $productJson = json_encode($listing, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>
        <article class="listing-card">
          <a href="../../home/view/product-details.php?id=<?= (int) $listing['id'] ?>" class="listing-title">
            <h2><?= escape_html($listing['title']) ?></h2>
          </a>
          <p><?= escape_html($listing['category']) ?> · <?= escape_html($listing['condition']) ?></p>
          <p><?= escape_html($listing['description']) ?></p>
          <p>Seller: <?= escape_html($listing['seller_name']) ?></p>
          <p>Pickup: <?= escape_html($listing['location']) ?></p>
          <strong>$<?= number_format((float) $listing['price'], 2) ?></strong>
          <?php if ($listing['photos']): ?>
            <img src="../../<?= escape_html($listing['photos'][0]) ?>" alt="" loading="lazy" style="max-width:100%;height:auto">
          <?php endif; ?>
          <div class="card-actions-row">
            <button type="button" class="btn-primary add-to-cart" data-listing="<?= escape_html($productJson) ?>">Add to cart</button>
            <a href="messages.php?listing=<?= (int) $listing['id'] ?>" class="btn-outline">Message seller</a>
          </div>
          <details>
            <summary>Report listing</summary>
            <?php $isReportTarget = (int) $listing['id'] === $reportListingId; ?>
            <form id="reportForm<?= (int) $listing['id'] ?>" method="post" action="../controller/report.php" novalidate>
              <input type="hidden" name="listing_id" value="<?= (int) $listing['id'] ?>">
              <label>Reason
                <select id="reportReason<?= (int) $listing['id'] ?>" name="reason" required>
                  <option value="">Select a reason</option>
                  <?php foreach (array('Suspected counterfeit', 'Misleading description', 'Prohibited item', 'Other safety concern') as $reason): ?>
                    <option value="<?= escape_html($reason) ?>" <?= $isReportTarget && ($reportValues['reason'] ?? '') === $reason ? 'selected' : '' ?>><?= escape_html($reason) ?></option>
                  <?php endforeach; ?>
                </select>
              </label>
              <span id="reportReason<?= (int) $listing['id'] ?>Error" class="field-error" role="alert"><?= $isReportTarget ? form_error_text($reportErrors, 'reason') : '' ?></span>
              <label>Details <textarea id="reportDetails<?= (int) $listing['id'] ?>" name="details" maxlength="1000"><?= $isReportTarget ? escape_html($reportValues['details'] ?? '') : '' ?></textarea></label>
              <span id="reportDetails<?= (int) $listing['id'] ?>Error" class="field-error" role="alert"><?= $isReportTarget ? form_error_text($reportErrors, 'details') : '' ?></span>
              <button type="submit" class="btn-report">Send report</button>
            </form>
          </details>
        </article>
      <?php endforeach; ?>
    </section>
  </main>
  <script src="../../home/script/inline-validation.js"></script>
  <script src="../script/buyers.js"></script>
  <script src="../../home/script/marketplace.js"></script>
</body>
</html>
