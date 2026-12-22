<?php
require_once __DIR__ . '/../../lib/form_validation.php';
$viewTitle = 'Register as Student Seller';
$formState = consume_form_state('seller-register');
$formErrors = $formState['errors'];
$formValues = $formState['values'];
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>campusXchange | <?= htmlspecialchars($viewTitle, ENT_QUOTES, 'UTF-8') ?></title>
		<link rel="stylesheet" href="../style/sellers.css" />
		<link rel="stylesheet" href="../../home/style/validation.css" />
		<link rel="stylesheet" href="../../home/style/theme.css" />
	</head>
	<body>
		<!-- System Global Header with Role Navigation -->
		<header class="system-header">
			<div class="role-bar">
				<div class="system-status">
					<span class="status-dot-emerald"></span>
					<span>STUDENT SELLER ONBOARDING</span>
				</div>
				<div class="role-switcher">
					<span class="role-label">Register Other Portals:</span>
					<nav class="role-nav-links">
						<a
							href="../../buyers/view/register.php"
							class="role-pill"
							>Buyer</a
						>
						<a href="register.php" class="role-pill active"
							>Seller</a
						>
						<a
							href="../../moderators/view/register.php"
							class="role-pill"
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
				<a href="manage-listings.php" class="brand-wrapper">
					<div class="brand-logo-icon">
						<svg viewBox="0 0 24 24">
							<path
								d="M20 7h-4V4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v3H4c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm-10-3h4v3h-4V4zm10 16H4V9h16v11z" />
						</svg>
					</div>
					<div class="brand-text-group">
						<span class="brand-title">campusXchange</span>
						<span class="brand-subtitle"
							>Seller Onboarding Portal</span
						>
					</div>
				</a>

				<div class="nav-actions">
					<a href="../../index.php" class="btn-back-home"
						>← Back to Marketplace Home</a
					>
					<a href="../../home/view/login.php" class="btn-emerald"
						>Sign In</a
					>
				</div>
			</div>
		</header>

		<main class="page-container">
			<section class="form-panel">
				<h1 class="panel-title">Register as a Student Seller</h1>
				<p class="metric-sub">
					Start listing textbooks, devices, dorm tech, and equipment
					to fellow university students across campus.
				</p>
				<br />

				<form
					id="sellerRegisterForm"
					action="../controller/seller.php"
					method="post"
					novalidate>
					<?php if ($formState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($formState['form_error']) ?></p><?php endif; ?>
					<div class="form-group">
						<label for="regSellerName" class="form-label"
							>Full Name / Store Name</label
						>
						<input
							type="text"
							id="regSellerName"
							name="full_name"
							class="form-input"
							value="<?= escape_html($formValues['full_name'] ?? '') ?>"
							placeholder="e.g. Alex Morgan / CS Textbook Depot" />
						<span id="regSellerNameError" class="field-error" role="alert"><?= form_error_text($formErrors, 'full_name') ?></span>
					</div>

					<div class="form-group">
						<label for="regSellerEmail" class="form-label"
							>Campus Email Address (.edu)</label
						>
						<input
							type="email"
							id="regSellerEmail"
							name="email"
							class="form-input"
							value="<?= escape_html($formValues['email'] ?? '') ?>"
							placeholder="e.g. alex.morgan@campus.edu" />
						<span id="regSellerEmailError" class="field-error" role="alert"><?= form_error_text($formErrors, 'email') ?></span>
					</div>

					<div class="form-group">
						<label for="regSellerPassword" class="form-label"
							>Password</label
						>
						<input
							type="password"
							id="regSellerPassword"
							name="password"
							class="form-input"
							placeholder="••••••••••••" />
						<span id="regSellerPasswordError" class="field-error" role="alert"><?= form_error_text($formErrors, 'password') ?></span>
					</div>

					<div class="form-group-row">
						<div class="form-group">
							<label for="regDormLocation" class="form-label"
								>Primary Campus Pickup Location</label
							>
							<input
								type="text"
								id="regDormLocation"
								name="pickup_location"
								class="form-input"
								value="<?= escape_html($formValues['pickup_location'] ?? '') ?>"
								placeholder="e.g. North Quad Hall / Student Union" />
							<span id="regDormLocationError" class="field-error" role="alert"><?= form_error_text($formErrors, 'pickup_location') ?></span>
						</div>

						<div class="form-group">
							<label for="regSellerCategory" class="form-label"
								>Primary Item Category</label
							>
							<select
								id="regSellerCategory"
								name="item_category"
								class="form-select">
								<option value="" <?= empty($formValues['item_category']) ? 'selected' : '' ?>>Select category</option>
								<option value="Electronics & Laptops" <?= ($formValues['item_category'] ?? '') === 'Electronics & Laptops' ? 'selected' : '' ?>>
									Electronics &amp; Laptops
								</option>
								<option value="Calculators & Tech" <?= ($formValues['item_category'] ?? '') === 'Calculators & Tech' ? 'selected' : '' ?>>
									Calculators &amp; Tech
								</option>
								<option value="Textbooks & Course Packs" <?= ($formValues['item_category'] ?? '') === 'Textbooks & Course Packs' ? 'selected' : '' ?>>
									Textbooks &amp; Course Packs
								</option>
								<option value="Audio & Gaming" <?= ($formValues['item_category'] ?? '') === 'Audio & Gaming' ? 'selected' : '' ?>>
									Audio &amp; Gaming
								</option>
								<option value="Campus Commuting" <?= ($formValues['item_category'] ?? '') === 'Campus Commuting' ? 'selected' : '' ?>>
									Campus Commuting
								</option>
							</select>
							<span id="regSellerCategoryError" class="field-error" role="alert"><?= form_error_text($formErrors, 'item_category') ?></span>
						</div>
					</div>

					<button type="submit" class="btn-emerald">
						Complete Registration &amp; Open Seller Portal
					</button>
				</form>
			</section>
		</main>

		<script src="../../home/script/inline-validation.js"></script>
		<script src="../script/sellers.js"></script>
	</body>
</html>
