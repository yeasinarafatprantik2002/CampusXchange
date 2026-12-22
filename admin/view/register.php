<?php
require_once __DIR__ . '/../../lib/form_validation.php';
$viewTitle = 'Register as Campus Administrator';
$formState = consume_form_state('admin-register');
$formErrors = $formState['errors'];
$formValues = $formState['values'];
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="../style/admin.css" />
		<link rel="stylesheet" href="../../home/style/validation.css" />
		<link rel="stylesheet" href="../../home/style/theme.css" />
		<title>campusXchange | <?= htmlspecialchars($viewTitle, ENT_QUOTES, 'UTF-8') ?></title>
	</head>
	<body>
		<!-- System Global Header with Role Navigation -->
		<header class="system-header">
			<div class="role-bar">
				<div class="system-status">
					<span class="status-dot-purple"></span>
					<span>CAMPUS ADMINISTRATOR ONBOARDING</span>
				</div>
				<div class="role-switcher">
					<span class="role-label">Register Other Portals:</span>
					<nav class="role-nav-links">
						<a
							href="../../buyers/view/register.php"
							class="role-pill"
							>Buyer</a
						>
						<a
							href="../../sellers/view/register.php"
							class="role-pill"
							>Seller</a
						>
						<a
							href="../../moderators/view/register.php"
							class="role-pill"
							>Moderator</a
						>
						<a href="register.php" class="role-pill active"
							>Admin</a
						>
					</nav>
				</div>
			</div>

			<div class="main-nav">
				<a href="user-management.php" class="brand-wrapper">
					<div class="brand-logo-icon">
						<svg viewBox="0 0 24 24">
							<path
								d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
						</svg>
					</div>
					<div class="brand-text-group">
						<span class="brand-title">campusXchange</span>
						<span class="brand-subtitle"
							>Platform Operations &amp; Administration</span
						>
					</div>
				</a>

				<div class="nav-actions">
					<a href="../../index.php" class="btn-back-home"
						>← Back to Marketplace Home</a
					>
					<a
						href="../../home/view/login.php"
						class="btn-action-suspend"
						>Sign In</a
					>
				</div>
			</div>
		</header>

		<main class="page-container">
			<section class="panel-section">
				<h1 class="panel-title">Onboard Campus Administrator</h1>
				<p class="kpi-subtext">
					Administrative registration to manage campus user directory,
					adjust platform reserve fee, and maintain system stability.
				</p>
				<br />

				<form
					id="adminRegisterForm"
					action="../controller/admin.php"
					method="post"
					novalidate>
					<?php if ($formState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($formState['form_error']) ?></p><?php endif; ?>
					<div class="filter-group">
						<label for="regAdminName" class="kpi-title"
							>Administrator Name &amp; Title</label
						>
						<input
							type="text"
							id="regAdminName"
							name="full_name"
							class="search-input"
							value="<?= escape_html($formValues['full_name'] ?? '') ?>"
							placeholder="e.g. Sarah Jenkins (Campus Operations Director)" />
						<span id="regAdminNameError" class="field-error" role="alert"><?= form_error_text($formErrors, 'full_name') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regAdminEmail" class="kpi-title"
							>Institutional Admin Email (.edu)</label
						>
						<input
							type="email"
							id="regAdminEmail"
							name="email"
							class="search-input"
							value="<?= escape_html($formValues['email'] ?? '') ?>"
							placeholder="e.g. admin.jenkins@campus.edu" />
						<span id="regAdminEmailError" class="field-error" role="alert"><?= form_error_text($formErrors, 'email') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regAdminPassword" class="kpi-title"
							>Password</label
						>
						<input
							type="password"
							id="regAdminPassword"
							name="password"
							class="search-input"
							placeholder="••••••••••••" />
						<span id="regAdminPasswordError" class="field-error" role="alert"><?= form_error_text($formErrors, 'password') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regAdminPasskey" class="kpi-title"
							>Administrative Security Key</label
						>
						<input
							type="password"
							id="regAdminPasskey"
							name="registration_key"
							class="search-input"
							placeholder="Enter administrator registration key" />
						<span id="regAdminPasskeyError" class="field-error" role="alert"><?= form_error_text($formErrors, 'registration_key') ?></span>
					</div>
					<br />

					<button type="submit" class="btn-action-suspend">
						Complete Registration &amp; Open Admin Portal
					</button>
				</form>
			</section>
		</main>
		<script src="../../home/script/inline-validation.js"></script>
		<script src="../script/admin.js"></script>
	</body>
</html>
