<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/AdminModel.php';

$user = require_role('admin');
$governanceState = consume_form_state('admin-governance');
$governanceErrors = $governanceState['errors'];
$governanceValues = $governanceState['values'];
$filters = array(
    'query' => isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '',
    'role' => isset($_GET['role']) && is_string($_GET['role']) ? $_GET['role'] : '',
    'status' => isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '',
);
try {
    $model = new AdminModel();
    $metrics = $model->getDashboard();
    $settings = $model->getSettings();
    $users = $model->getUsers($filters);
} catch (PDOException $exception) {
    error_log('Admin dashboard query failed: ' . $exception->getCode());
    http_response_code(503);
    $metrics = array('users' => 0, 'active_users' => 0, 'suspended_users' => 0, 'listings' => 0, 'sales_volume' => 0);
    $settings = array('commission_percent' => '2.5', 'maintenance_mode' => 'false');
    $users = array();
    $loadError = 'Administration data is temporarily unavailable.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Platform Operations &amp; Administration</title>
  <link rel="stylesheet" href="../style/admin.css">
  <link rel="stylesheet" href="../../home/style/validation.css">
  <link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header">
    <div class="role-bar"><div class="system-status"><span class="status-dot-purple"></span><span>ADMINISTRATOR CONSOLE</span></div></div>
    <div class="main-nav">
      <a href="user-management.php" class="brand-wrapper"><span class="brand-title">campusXchange</span><span class="brand-subtitle">Platform Operations</span></a>
      <nav class="nav-actions">
        <a href="register.php" class="btn-action-reinstate">Admin onboarding</a>
        <a href="../../index.php" class="btn-back-home">Marketplace</a>
        <a href="../../home/controller/logout.php" class="btn-outline">Logout</a>
      </nav>
    </div>
  </header>
  <main class="page-container">
    <h1 class="panel-title">Operations and user governance</h1>
    <?php if (isset($loadError)): ?><p role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
    <?php if (isset($_GET['notice'])): ?><p role="status">Changes saved.</p><?php endif; ?>
    <?php if ($governanceState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($governanceState['form_error']) ?></p><?php endif; ?>

    <section class="kpi-grid">
      <article class="kpi-card"><div class="kpi-title">Registered members</div><div class="kpi-value"><?= (int) $metrics['users'] ?></div></article>
      <article class="kpi-card"><div class="kpi-title">Active members</div><div class="kpi-value"><?= (int) $metrics['active_users'] ?></div></article>
      <article class="kpi-card"><div class="kpi-title">Suspended or banned</div><div class="kpi-value"><?= (int) $metrics['suspended_users'] ?></div></article>
      <article class="kpi-card"><div class="kpi-title">Listings</div><div class="kpi-value"><?= (int) $metrics['listings'] ?></div></article>
      <article class="kpi-card"><div class="kpi-title">Order volume</div><div class="kpi-value">$<?= number_format((float) $metrics['sales_volume'], 2) ?></div></article>
    </section>

    <section class="panel-section">
      <h2 class="panel-title">Platform settings</h2>
      <div class="kpi-grid">
        <form id="commissionForm" class="kpi-card" method="post" action="../controller/governance.php" novalidate>
          <input type="hidden" name="action" value="setting">
          <input type="hidden" name="setting_key" value="commission_percent">
          <label for="commissionInput">Marketplace reserve fee (%)</label>
          <input id="commissionInput" name="setting_value" type="number" min="1" max="15" step="0.1" value="<?= escape_html(($governanceValues['setting_key'] ?? '') === 'commission_percent' ? ($governanceValues['setting_value'] ?? '') : ($settings['commission_percent'] ?? '2.5')) ?>" required>
          <span id="commissionInputError" class="field-error" role="alert"><?= ($governanceValues['setting_key'] ?? '') === 'commission_percent' ? form_error_text($governanceErrors, 'setting_value') : '' ?></span>
          <button type="submit" class="btn-action-reinstate">Save fee</button>
        </form>
        <form id="maintenanceForm" class="kpi-card" method="post" action="../controller/governance.php" novalidate>
          <input type="hidden" name="action" value="setting">
          <input type="hidden" name="setting_key" value="maintenance_mode">
          <label for="maintenanceInput">Maintenance mode</label>
          <select id="maintenanceInput" name="setting_value">
            <?php $maintenanceValue = ($governanceValues['setting_key'] ?? '') === 'maintenance_mode' ? ($governanceValues['setting_value'] ?? '') : ($settings['maintenance_mode'] ?? 'false'); ?>
            <option value="false" <?= $maintenanceValue === 'false' ? 'selected' : '' ?>>Disabled</option>
            <option value="true" <?= $maintenanceValue === 'true' ? 'selected' : '' ?>>Enabled</option>
          </select>
          <span id="maintenanceInputError" class="field-error" role="alert"><?= ($governanceValues['setting_key'] ?? '') === 'maintenance_mode' ? form_error_text($governanceErrors, 'setting_value') : '' ?></span>
          <button type="submit" class="btn-action-suspend">Save setting</button>
        </form>
      </div>
    </section>

    <section class="panel-section">
      <h2 class="panel-title">User directory</h2>
      <form method="get" class="nav-actions">
        <label>Search <input name="q" value="<?= escape_html($filters['query']) ?>" maxlength="100"></label>
        <label>Role
          <select name="role">
            <option value="">All roles</option>
            <?php foreach (array('buyer', 'seller', 'moderator', 'admin') as $role): ?>
              <option value="<?= $role ?>" <?= $filters['role'] === $role ? 'selected' : '' ?>><?= ucfirst($role) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Status
          <select name="status">
            <option value="">All statuses</option>
            <?php foreach (array('active', 'suspended', 'banned') as $status): ?>
              <option value="<?= $status ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <button type="submit" class="btn-action-reinstate">Filter</button>
      </form>
      <div class="data-table-wrapper">
        <table class="users-table">
          <thead><tr><th>ID</th><th>Name / Email</th><th>Role</th><th>Violations</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
          <?php if (!$users): ?><tr><td colspan="7">No users match these filters.</td></tr><?php endif; ?>
          <?php foreach ($users as $account): ?>
            <?php $governanceTarget = (int) ($governanceValues['user_id'] ?? 0) === (int) $account['id']; ?>
            <tr>
              <td><?= (int) $account['id'] ?></td>
              <td><?= escape_html($account['name']) ?><br><span><?= escape_html($account['email']) ?></span></td>
              <td><?= escape_html(ucfirst($account['role'])) ?></td>
              <td><?= (int) $account['violations'] ?></td>
              <td><?= escape_html($account['created_at']) ?></td>
              <td><?= escape_html(ucfirst($account['status'])) ?></td>
              <td>
                <?php if ((int) $account['id'] !== (int) $user['id']): ?>
                  <form id="userStatusForm<?= (int) $account['id'] ?>" method="post" action="../controller/governance.php" novalidate>
                    <input type="hidden" name="action" value="user-status">
                    <input type="hidden" name="user_id" value="<?= (int) $account['id'] ?>">
                    <label>Reason <input id="userReason<?= (int) $account['id'] ?>" name="reason" minlength="3" maxlength="500" value="<?= $governanceTarget && ($governanceValues['action'] ?? '') === 'user-status' ? escape_html($governanceValues['reason'] ?? '') : '' ?>" required></label>
                    <span id="userReason<?= (int) $account['id'] ?>Error" class="field-error" role="alert"><?= $governanceTarget && ($governanceValues['action'] ?? '') === 'user-status' ? form_error_text($governanceErrors, 'reason') : '' ?></span>
                    <select id="userStatus<?= (int) $account['id'] ?>" name="status" aria-label="New status">
                      <option value="suspended" <?= $governanceTarget && ($governanceValues['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspend</option>
                      <option value="banned" <?= $governanceTarget && ($governanceValues['status'] ?? '') === 'banned' ? 'selected' : '' ?>>Ban</option>
                      <option value="active" <?= $governanceTarget && ($governanceValues['status'] ?? '') === 'active' ? 'selected' : '' ?>>Reinstate</option>
                    </select>
                    <span id="userStatus<?= (int) $account['id'] ?>Error" class="field-error" role="alert"><?= $governanceTarget && ($governanceValues['action'] ?? '') === 'user-status' ? form_error_text($governanceErrors, 'status') : '' ?></span>
                    <button type="submit" class="btn-action-suspend">Apply</button>
                  </form>
                <?php else: ?>Current admin<?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
  <script src="../../home/script/inline-validation.js"></script>
  <script src="../script/admin-governance.js"></script>
</body>
</html>
