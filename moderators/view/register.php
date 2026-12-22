<?php
require_once __DIR__ . '/../../lib/form_validation.php';
$viewTitle = 'Register as Community Moderator';
$formState = consume_form_state('moderator-register');
$formErrors = $formState['errors'];
$formValues = $formState['values'];
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>campusXchange | <?= htmlspecialchars($viewTitle, ENT_QUOTES, 'UTF-8') ?></title>
		<link rel="stylesheet" href="../style/moderators.css" />
		<link rel="stylesheet" href="../../home/style/validation.css" />
		<link rel="stylesheet" href="../../home/style/theme.css" />
	</head>
	<body>
		<!-- System Global Header with Role Navigation -->
		<header class="system-header">
			<div class="role-bar">
				<div class="system-status">
					<span class="status-dot-amber"></span>
					<span>COMMUNITY SAFETY &amp; ANTI-SCAM ONBOARDING</span>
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
						<a href="register.php" class="role-pill active"
							>Moderator</a
						>
						<a
							href="../../admin/view/register.php"
							class="role-pill"
							>Admin</a
						>
					</nav>
				</div>
			</div>

			<div class="main-nav">
				<a href="reported-listings.php" class="brand-wrapper">
					<div class="brand-logo-icon">
						<svg viewBox="0 0 24 24">
							<path
								d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z" />
						</svg>
					</div>
					<div class="brand-text-group">
						<span class="brand-title">campusXchange</span>
						<span class="brand-subtitle"
							>Moderator &amp; Safety Portal</span
						>
					</div>
				</a>

				<div class="nav-actions">
					<a href="../../index.php" class="btn-back-home"
						>← Back to Marketplace Home</a
					>
					<a href="../../home/view/login.php" class="btn-warn"
						>Sign In</a
					>
				</div>
			</div>
		</header>

		<main class="page-container">
			<section class="panel-section">
				<h1 class="panel-title">Enroll Campus Safety Moderator</h1>
				<p class="metric-sub">
					Onboard trusted student leaders and campus staff to verify
					item conditions, detect counterfeit devices, and ensure
					scam-free transactions.
				</p>
				<br />

				<form
					id="moderatorRegisterForm"
					action="../controller/moderators.php"
					method="post"
					novalidate>
					<?php if ($formState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($formState['form_error']) ?></p><?php endif; ?>
					<div class="filter-group">
						<label for="regModName" class="filter-label"
							>Full Name / Moderator Handle</label
						>
						<input
							type="text"
							id="regModName"
							name="full_name"
							class="filter-select"
							value="<?= escape_html($formValues['full_name'] ?? '') ?>"
							placeholder="e.g. Jordan Lee (Student Proctor)" />
						<span id="regModNameError" class="field-error" role="alert"><?= form_error_text($formErrors, 'full_name') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regModEmail" class="filter-label"
							>University Email Address (.edu)</label
						>
						<input
							type="email"
							id="regModEmail"
							name="email"
							class="filter-select"
							value="<?= escape_html($formValues['email'] ?? '') ?>"
							placeholder="e.g. j.lee@campus.edu" />
						<span id="regModEmailError" class="field-error" role="alert"><?= form_error_text($formErrors, 'email') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regModPassword" class="filter-label"
							>Password</label
						>
						<input
							type="password"
							id="regModPassword"
							name="password"
							class="filter-select"
							placeholder="••••••••••••" />
						<span id="regModPasswordError" class="field-error" role="alert"><?= form_error_text($formErrors, 'password') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regModJurisdiction" class="filter-label"
							>Campus Oversight Division</label
						>
						<select
							id="regModJurisdiction"
							name="oversight_division"
							class="filter-select">
							<option value="" <?= empty($formValues['oversight_division']) ? 'selected' : '' ?>>Select division</option>
							<option value="Electronics & Tech Hardware" <?= ($formValues['oversight_division'] ?? '') === 'Electronics & Tech Hardware' ? 'selected' : '' ?>>
								Electronics &amp; Tech Hardware
							</option>
							<option value="Textbooks & Course Materials" <?= ($formValues['oversight_division'] ?? '') === 'Textbooks & Course Materials' ? 'selected' : '' ?>>
								Textbooks &amp; Course Materials
							</option>
							<option value="Dorm Essentials & Commuting" <?= ($formValues['oversight_division'] ?? '') === 'Dorm Essentials & Commuting' ? 'selected' : '' ?>>
								Dorm Essentials &amp; Commuting
							</option>
							<option value="General Campus Marketplace" <?= ($formValues['oversight_division'] ?? '') === 'General Campus Marketplace' ? 'selected' : '' ?>>
								General Campus Marketplace
							</option>
						</select>
						<span id="regModJurisdictionError" class="field-error" role="alert"><?= form_error_text($formErrors, 'oversight_division') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regModSecurityCode" class="filter-label"
							>Moderator Authorization Passcode</label
						>
						<input
							type="password"
							id="regModSecurityCode"
							name="authorization_code"
							class="filter-select"
							placeholder="Enter moderator authorization code" />
						<span id="regModSecurityCodeError" class="field-error" role="alert"><?= form_error_text($formErrors, 'authorization_code') ?></span>
					</div>
					<br />

					<button type="submit" class="btn-warn">
						Complete Registration &amp; Open Safety Portal
					</button>
				</form>
			</section>
		</main>
		<script src="../../home/script/inline-validation.js"></script>
		<script src="../script/moderators.js"></script>
	</body>
</html>
