<?php
require_once __DIR__ . '/lib/form_validation.php';
require_once __DIR__ . '/buyers/model/BuyerModel.php';

session_start();

$currentUser = $_SESSION['campusxchange_user'] ?? null;
$filters = array(
    'query' => isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '',
    'category' => isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : '',
    'condition' => isset($_GET['condition']) && is_string($_GET['condition']) ? trim($_GET['condition']) : '',
    'min_price' => isset($_GET['min_price']) && is_string($_GET['min_price']) ? trim($_GET['min_price']) : '',
    'max_price' => isset($_GET['max_price']) && is_string($_GET['max_price']) ? trim($_GET['max_price']) : '',
    'sort' => isset($_GET['sort']) && is_string($_GET['sort']) ? trim($_GET['sort']) : 'newest',
);
$filterErrors = array();
$queryFilters = $filters;
$validCategories = array('Laptops & Computers', 'Calculators & Math', 'Tablets & E-Readers', 'Audio & Accessories', 'Campus Transit', 'Engineering & Lab Gear');
$validConditions = array('Factory Sealed / Calibrated', 'Field Tested', 'Refurbished Core', 'Surplus Salvage');
if (strlen($filters['query']) > 120) {
    $filterErrors['query'] = 'Search text cannot exceed 120 characters.';
    $queryFilters['query'] = '';
}
if ($filters['category'] !== '' && !in_array($filters['category'], $validCategories, true)) {
    $filterErrors['category'] = 'Select a valid category.';
    $queryFilters['category'] = '';
}
if ($filters['condition'] !== '' && !in_array($filters['condition'], $validConditions, true)) {
    $filterErrors['condition'] = 'Select a valid condition.';
    $queryFilters['condition'] = '';
}
foreach (array('min_price', 'max_price') as $priceFilter) {
    if ($filters[$priceFilter] !== '' && (!is_numeric($filters[$priceFilter]) || (float) $filters[$priceFilter] < 0)) {
        $filterErrors[$priceFilter] = 'Enter a non-negative price.';
        $queryFilters[$priceFilter] = '';
    }
}
if ($filters['min_price'] !== '' && $filters['max_price'] !== '' && is_numeric($filters['min_price']) && is_numeric($filters['max_price']) && (float) $filters['min_price'] > (float) $filters['max_price']) {
    $filterErrors['min_price'] = 'Minimum price cannot exceed maximum price.';
    $queryFilters['min_price'] = '';
}
if (!in_array($filters['sort'], array('newest', 'oldest', 'price-low', 'price-high'), true)) {
    $filterErrors['sort'] = 'Select a valid sort order.';
    $queryFilters['sort'] = 'newest';
}
$listings = array();
$marketplaceError = '';
try {
    $listings = (new BuyerModel())->listActiveListings($queryFilters);
} catch (PDOException $exception) {
    error_log('Homepage listing query failed: ' . $exception->getCode());
    http_response_code(503);
    $marketplaceError = 'Marketplace listings are temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="home/style/portal.css">
    <link rel="stylesheet" href="home/style/validation.css">
    <link rel="stylesheet" href="home/style/theme.css">
    <title>campusXchange | Student Tech &amp; Campus Marketplace</title>
</head>
<body>
    <header class="system-header">
        <div class="auth-top-bar">
            <div class="auth-user-status">
                <span class="status-dot"></span>
                <?php if ($currentUser): ?>
                    <span>Signed in as: <strong><?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                    <span class="role-badge role-<?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars(strtoupper($currentUser['role']), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php else: ?>
                    <span>Guest marketplace visitor</span>
                    <span class="role-badge role-buyer">GUEST</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="main-nav">
            <a href="index.php" class="brand-wrapper">
                <div class="brand-logo-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                    </svg>
                </div>
                <div>
                    <span class="brand-title">campusXchange</span>
                    <div class="brand-subtitle">Student Marketplace &amp; Campus Exchange</div>
                </div>
            </a>

            <div class="nav-right-actions">
                <a href="home/view/cart.php" class="nav-cart-btn">
                Cart (<span id="cartCountBadge" class="cart-badge">0</span>)
                </a>
                <?php if ($currentUser): ?>
                    <?php
                    $portalLinks = array(
                        'buyer' => 'buyers/view/search.php',
                        'seller' => 'sellers/view/manage-listings.php',
                        'moderator' => 'moderators/view/reported-listings.php',
                        'admin' => 'admin/view/dashboard.php',
                    );
                    ?>
                    <?php if (isset($portalLinks[$currentUser['role']])): ?>
                        <a href="<?= htmlspecialchars($portalLinks[$currentUser['role']], ENT_QUOTES, 'UTF-8') ?>" class="btn-portal-jump">Open Role Portal</a>
                    <?php endif; ?>
                    <a href="home/controller/logout.php" class="btn-outline">Logout</a>
                <?php else: ?>
                    <a href="home/view/login.php" class="btn-outline">Universal Login</a>
                    <a href="home/view/register.php" class="btn-cyan">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="page-container">
        <section class="hero-showcase">
            <span class="hero-tag">Verified Student Exchange</span>
            <h1 class="hero-title">BUY &amp; SELL CAMPUS TECH, TEXTBOOKS &amp; GEAR</h1>
            <p class="hero-desc">
                Browse peer-to-peer student listings for laptops, calculators,
                tablets, lab equipment, and campus transport.
            </p>
        </section>

        <section aria-label="Marketplace listings">
            <form id="marketFilterForm" method="get" class="search-filter-panel" novalidate>
                <div class="filter-group">
                    <label class="filter-label" for="marketSearch">Search listings</label>
                    <input class="input-control" id="marketSearch" name="q" value="<?= escape_html($filters['query']) ?>" maxlength="120">
                    <span id="marketSearchError" class="field-error" role="alert"><?= form_error_text($filterErrors, 'query') ?></span>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="marketCategory">Category</label>
                    <select class="select-control" id="marketCategory" name="category">
                        <option value="">All categories</option>
                        <?php foreach (array('Laptops & Computers', 'Calculators & Math', 'Tablets & E-Readers', 'Audio & Accessories', 'Campus Transit', 'Engineering & Lab Gear') as $category): ?>
                            <option value="<?= escape_html($category) ?>" <?= $filters['category'] === $category ? 'selected' : '' ?>><?= escape_html($category) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span id="marketCategoryError" class="field-error" role="alert"><?= form_error_text($filterErrors, 'category') ?></span>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="marketCondition">Condition</label>
                    <select class="select-control" id="marketCondition" name="condition">
                        <option value="">Any condition</option>
                        <?php foreach (array('Factory Sealed / Calibrated', 'Field Tested', 'Refurbished Core', 'Surplus Salvage') as $condition): ?>
                            <option value="<?= escape_html($condition) ?>" <?= $filters['condition'] === $condition ? 'selected' : '' ?>><?= escape_html($condition) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span id="marketConditionError" class="field-error" role="alert"><?= form_error_text($filterErrors, 'condition') ?></span>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="marketMinPrice">Min price</label>
                    <input class="input-control" id="marketMinPrice" type="number" min="0" step="0.01" name="min_price" value="<?= escape_html($filters['min_price']) ?>">
                    <span id="marketMinPriceError" class="field-error" role="alert"><?= form_error_text($filterErrors, 'min_price') ?></span>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="marketMaxPrice">Max price</label>
                    <input class="input-control" id="marketMaxPrice" type="number" min="0" step="0.01" name="max_price" value="<?= escape_html($filters['max_price']) ?>">
                    <span id="marketMaxPriceError" class="field-error" role="alert"><?= form_error_text($filterErrors, 'max_price') ?></span>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="marketSort">Sort</label>
                    <select class="select-control" id="marketSort" name="sort">
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
                        <option value="oldest" <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                        <option value="price-low" <?= $filters['sort'] === 'price-low' ? 'selected' : '' ?>>Price: low to high</option>
                        <option value="price-high" <?= $filters['sort'] === 'price-high' ? 'selected' : '' ?>>Price: high to low</option>
                    </select>
                    <span id="marketSortError" class="field-error" role="alert"><?= form_error_text($filterErrors, 'sort') ?></span>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-cyan">Search</button>
                    <a href="index.php" class="btn-outline">Reset</a>
                </div>
            </form>
            <?php if ($marketplaceError !== ''): ?>
                <p role="alert"><?= escape_html($marketplaceError) ?></p>
            <?php else: ?>
                <p><?= count($listings) ?> active listing(s)</p>
            <?php endif; ?>
            <div class="listings-grid">
                <?php foreach ($listings as $listing): ?>
                    <?php $productJson = json_encode($listing, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>
                    <article class="listing-card">
                        <a href="home/view/product-details.php?id=<?= (int) $listing['id'] ?>" class="listing-title">
                            <h2><?= escape_html($listing['title']) ?></h2>
                        </a>
                        <p><?= escape_html($listing['category']) ?> · <?= escape_html($listing['condition']) ?></p>
                        <p><?= escape_html($listing['description']) ?></p>
                        <p>Seller: <?= escape_html($listing['seller_name']) ?></p>
                        <strong>$<?= number_format((float) $listing['price'], 2) ?></strong>
                        <?php if ($listing['photos']): ?>
                            <img src="<?= escape_html($listing['photos'][0]) ?>" alt="" loading="lazy" style="max-width:100%;height:auto">
                        <?php endif; ?>
                        <button type="button" class="btn-cyan add-to-cart" data-listing="<?= escape_html($productJson) ?>">Add to cart</button>
                    </article>
                <?php endforeach; ?>
                <?php if (!$listings && $marketplaceError === ''): ?>
                    <p class="empty-state-card">No active listings yet. Check back when sellers publish items.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="roles-overview-panel">
            <h2 class="section-title">Campus Role Portals</h2>
            <div class="roles-grid">
                <article class="role-portal-card">
                    <div class="role-icon">🛒</div>
                    <h3 class="role-card-title">Buyer Portal</h3>
                    <p class="role-card-desc">Search listings and track your purchases.</p>
                    <a href="buyers/view/search.php" class="btn-outline">Browse Listings</a>
                </article>

                <article class="role-portal-card">
                    <div class="role-icon">📦</div>
                    <h3 class="role-card-title">Seller Portal</h3>
                    <p class="role-card-desc">Create listings and manage your inventory.</p>
                    <a href="sellers/view/manage-listings.php" class="btn-cyan">Manage Listings</a>
                </article>

                <article class="role-portal-card">
                    <div class="role-icon">🛡️</div>
                    <h3 class="role-card-title">Moderator Portal</h3>
                    <p class="role-card-desc">Review reports and prevent marketplace scams.</p>
                    <a href="moderators/view/reported-listings.php" class="btn-cyan">Review Listings</a>
                </article>

                <article class="role-portal-card">
                    <div class="role-icon">⚡</div>
                    <h3 class="role-card-title">Admin Portal</h3>
                    <p class="role-card-desc">Manage users and platform operations.</p>
                    <a href="admin/view/dashboard.php" class="btn-cyan">Open Dashboard</a>
                </article>
            </div>
        </section>
    </main>

    <script src="home/script/inline-validation.js"></script>
    <script src="home/script/marketplace.js"></script>
</body>
</html>
