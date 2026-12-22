<?php
require_once __DIR__ . '/../../lib/form_validation.php';
$viewTitle = 'Universal Login';
$formState = consume_form_state('login');
$formErrors = $formState['errors'];
$formValues = $formState['values'];
$registrationSuccess = isset($_GET['registered']) && $_GET['registered'] === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | <?= htmlspecialchars($viewTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="../style/portal.css">
  <link rel="stylesheet" href="../style/validation.css">
  <link rel="stylesheet" href="../style/theme.css">
</head>
<body>
  <header class="system-header">
    <div class="main-nav">
      <a href="../../index.php" class="brand-wrapper">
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
        <a href="../../index.php" class="btn-outline">← Back to Marketplace</a>
      </div>
    </div>
  </header>

  <main class="page-container">
    <section class="panel-section" style="max-width: 520px; margin: 60px auto;">
      <span class="hero-tag">Universal Account Access</span>
      <h1 class="panel-title" style="margin-top: 12px;">Login to CampusXchange</h1>
      <p class="kpi-subtext">Use one account to access a buyer, seller, moderator, or admin portal.</p>
      <?php if ($registrationSuccess): ?><p class="success-message" role="status">Your account is ready. Sign in with your new credentials.</p><?php endif; ?>
      <br>

      <form id="universalLoginForm" action="../controller/login.php" method="post" novalidate>
        <?php if ($formState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($formState['form_error']) ?></p><?php endif; ?>
        <div class="filter-group">
          <label for="loginEmail" class="filter-label">Campus Email</label>
          <input
            type="email"
            id="loginEmail"
            name="email"
            class="input-control"
            value="<?= escape_html($formValues['email'] ?? '') ?>"
            placeholder="e.g. emma.watson@campus.edu">
          <span id="loginEmailError" class="field-error" role="alert"><?= form_error_text($formErrors, 'email') ?></span>
        </div>
        <br>

        <div class="filter-group">
          <label for="loginPassword" class="filter-label">Password</label>
          <input
            type="password"
            id="loginPassword"
            name="password"
            class="input-control"
            placeholder="Enter your password">
          <span id="loginPasswordError" class="field-error" role="alert"><?= form_error_text($formErrors, 'password') ?></span>
        </div>
        <br>

        <div class="filter-group">
          <label for="loginRole" class="filter-label">Login As</label>
          <select
            id="loginRole"
            name="role"
            class="select-control">
            <option value="" disabled <?= empty($formValues['role']) ? 'selected' : '' ?>>Select your category</option>
            <option value="buyer" <?= ($formValues['role'] ?? '') === 'buyer' ? 'selected' : '' ?>>Buyer</option>
            <option value="seller" <?= ($formValues['role'] ?? '') === 'seller' ? 'selected' : '' ?>>Seller</option>
            <option value="moderator" <?= ($formValues['role'] ?? '') === 'moderator' ? 'selected' : '' ?>>Moderator</option>
            <option value="admin" <?= ($formValues['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrator</option>
          </select>
          <span id="loginRoleError" class="field-error" role="alert"><?= form_error_text($formErrors, 'role') ?></span>
        </div>
        <br>

        <button type="submit" class="btn-cyan" style="width: 100%;">
          Login to Role Portal
        </button>
      </form>
      <br>
      <a href="register.php" class="btn-outline">Create a New Account</a>
    </section>
  </main>

  <script src="../script/inline-validation.js"></script>
  <script src="../script/login.js"></script>
</body>
</html>
