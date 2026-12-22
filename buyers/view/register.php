<?php
require_once __DIR__ . '/../../lib/form_validation.php';
$viewTitle = 'Register as Student Buyer';
$formState = consume_form_state('buyer-register');
$formErrors = $formState['errors'];
$formValues = $formState['values'];
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>campusXchange | <?= htmlspecialchars($viewTitle, ENT_QUOTES, 'UTF-8') ?></title>
		<link rel="stylesheet" href="../style/buyers.css" />
		<link rel="stylesheet" href="../../home/style/validation.css" />
		<link rel="stylesheet" href="../../home/style/theme.css" />
	</head>
	<body>
		<!-- System Global Header with Role Navigation -->
		<header class="system-header">
			<div class="role-bar">
				<div class="system-status">
					<span class="status-dot"></span>
					<span>STUDENT BUYER ONBOARDING</span>
				</div>
				<div class="role-switcher">
					<span class="role-label">Register Other Roles:</span>
					<nav class="role-nav-links">
						<a href="register.php" class="role-pill active"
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
						<a
							href="../../admin/view/register.php"
							class="role-pill"
							>Admin</a
						>
					</nav>
				</div>
			</div>

			<div class="main-nav">
				<a href="search.php" class="brand-wrapper">
					<div class="brand-logo-icon">
						<svg viewBox="0 0 24 24">
							<path
								d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" />
						</svg>
					</div>
					<div>
						<span class="brand-title">campusXchange</span>
						<div class="brand-subtitle">
							Student Marketplace &amp; Campus Exchange
						</div>
					</div>
				</a>

				<div class="nav-actions">
					<a href="../../index.php" class="btn-back-home"
						>← Back to Marketplace Home</a
					>
					<a href="../../home/view/login.php" class="btn-primary">Sign In</a>
				</div>
			</div>
		</header>

		<main class="page-container">
			<div class="hero-banner">
				<span class="hero-tag">Student Buyer Enrollment</span>
				<h1 class="hero-title">CREATE YOUR BUYER ACCOUNT</h1>
				<p class="hero-desc">
					Browse affordable student technology, message campus sellers
					directly, and track all your purchases in one unified
					portal.
				</p>
			</div>

			<!-- Registration Card -->
			<div class="panel-section">
				<h2 class="panel-title">Buyer Account Registration</h2>
				<p class="kpi-subtext">
					Fill in your student details to register your buyer account.
				</p>
				<br />

				<form id="buyerRegisterForm" action="../controller/buyers.php" method="post" novalidate>
					<?php if ($formState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($formState['form_error']) ?></p><?php endif; ?>
					<div class="filter-group">
						<label for="regBuyerName" class="filter-label"
							>Full Name</label
						>
						<input
							type="text"
							id="regBuyerName"
							name="full_name"
							class="input-control"
							value="<?= escape_html($formValues['full_name'] ?? '') ?>"
							placeholder="e.g. Emma Watson" />
						<span id="regBuyerNameError" class="field-error" role="alert"><?= form_error_text($formErrors, 'full_name') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regBuyerEmail" class="filter-label"
							>Campus Email Address</label
						>
						<input
							type="email"
							id="regBuyerEmail"
							name="email"
							class="input-control"
							value="<?= escape_html($formValues['email'] ?? '') ?>"
							placeholder="e.g. emma.watson@campus.edu" />
						<span id="regBuyerEmailError" class="field-error" role="alert"><?= form_error_text($formErrors, 'email') ?></span>
					</div>
					<br />

					<div class="filter-group">
						<label for="regBuyerPassword" class="filter-label"
							>Account Password</label
						>
						<input
							type="password"
							id="regBuyerPassword"
							name="password"
							class="input-control"
							placeholder="••••••••••••" />
						<span id="regBuyerPasswordError" class="field-error" role="alert"><?= form_error_text($formErrors, 'password') ?></span>
					</div>
					<br />

					<div class="card-actions-row">
						<div class="filter-group">
							<label for="regBuyerCampusId" class="filter-label"
								>Student ID Number</label
							>
							<input
								type="text"
								id="regBuyerCampusId"
								name="student_id"
								class="input-control"
								value="<?= escape_html($formValues['student_id'] ?? '') ?>"
								placeholder="e.g. STU-2026-441" />
							<span id="regBuyerCampusIdError" class="field-error" role="alert"><?= form_error_text($formErrors, 'student_id') ?></span>
						</div>

						<div class="filter-group">
							<label for="regBuyerQuadrant" class="filter-label"
								>Campus Dorm / Pickup Location</label
							>
							<select
								id="regBuyerQuadrant"
								name="pickup_location"
								class="select-control">
								<option value="" <?= empty($formValues['pickup_location']) ? 'selected' : '' ?>>Select pickup location</option>
								<option value="Main Campus Center" <?= ($formValues['pickup_location'] ?? '') === 'Main Campus Center' ? 'selected' : '' ?>>
									Main Campus Center
								</option>
								<option value="North Residence Hall" <?= ($formValues['pickup_location'] ?? '') === 'North Residence Hall' ? 'selected' : '' ?>>
									North Residence Hall
								</option>
								<option value="Science & Engineering Library" <?= ($formValues['pickup_location'] ?? '') === 'Science & Engineering Library' ? 'selected' : '' ?>>
									Science &amp; Engineering Library
								</option>
								<option value="Off-Campus Student Housing" <?= ($formValues['pickup_location'] ?? '') === 'Off-Campus Student Housing' ? 'selected' : '' ?>>
									Off-Campus Student Housing
								</option>
							</select>
							<span id="regBuyerQuadrantError" class="field-error" role="alert"><?= form_error_text($formErrors, 'pickup_location') ?></span>
						</div>
					</div>
					<br />

					<button type="submit" class="btn-primary">
						Complete Registration &amp; Enter Buyer Portal
					</button>
				</form>
			</div>
		</main>

		<script src="../../home/script/inline-validation.js"></script>
		<script src="../script/buyers.js"></script>
	</body>
</html>
