<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/BuyerModel.php';

$user = require_role('buyer');
$formState = consume_form_state('buyer-profile');
$formErrors = $formState['errors'];
$formValues = $formState['values'];
$studentId = is_string($formValues['student_id'] ?? null) ? $formValues['student_id'] : '';
try {
    $profile = (new BuyerModel())->getProfile((int) $user['id']);
    if ($studentId === '') {
        $studentId = is_string($profile['student_id'] ?? null) ? $profile['student_id'] : '';
    }
} catch (PDOException $exception) {
    error_log('Buyer profile query failed: ' . $exception->getCode());
    http_response_code(503);
    $loadError = 'Your profile is temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Buyer Profile</title>
  <link rel="stylesheet" href="../style/buyers.css">
  <link rel="stylesheet" href="../../home/style/validation.css">
  <link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header"><div class="main-nav">
    <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
    <nav class="nav-actions">
      <a href="search.php" class="btn-outline">Browse listings</a>
      <a href="purchases.php" class="btn-outline">Purchases</a>
      <a href="../../home/controller/logout.php" class="btn-outline">Logout</a>
    </nav>
  </div></header>
  <main class="page-container">
    <section class="panel-section">
      <h1 class="panel-title">Buyer profile</h1>
      <p>Keep your student ID current to place marketplace orders.</p>
      <?php if (isset($loadError)): ?><p class="form-error" role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
      <?php if ($formState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($formState['form_error']) ?></p><?php endif; ?>
      <?php if (isset($_GET['notice'])): ?><p role="status">Profile updated.</p><?php endif; ?>
      <form id="buyerProfileForm" method="post" action="../controller/profile.php" novalidate>
        <label for="studentId">Student ID (format: STU-2026-441)</label>
        <input id="studentId" name="student_id" type="text" value="<?= escape_html($studentId) ?>" pattern="STU-[0-9]{4}-[0-9]{3}" maxlength="12" required>
        <span id="studentIdError" class="field-error" role="alert"><?= form_error_text($formErrors, 'student_id') ?></span>
        <button type="submit" class="btn-primary">Save student ID</button>
      </form>
    </section>
  </main>
  <script src="../../home/script/inline-validation.js"></script>
  <script src="../script/buyers.js"></script>
</body>
</html>
