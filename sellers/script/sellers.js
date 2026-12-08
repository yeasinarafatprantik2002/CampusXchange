document.addEventListener("DOMContentLoaded", () => {
	const form = document.getElementById("sellerRegisterForm");
	if (!form) return;

	const nameInput = document.getElementById("regSellerName");
	const emailInput = document.getElementById("regSellerEmail");
	const passwordInput = document.getElementById("regSellerPassword");
	const locationInput = document.getElementById("regDormLocation");
	const categoryInput = document.getElementById("regSellerCategory");
	const validCategories = [
		"Electronics & Laptops",
		"Calculators & Tech",
		"Textbooks & Course Packs",
		"Audio & Gaming",
		"Campus Commuting",
	];

	function validateForm() {
		const name = nameInput.value.trim();
		const email = emailInput.value.trim();
		const domain = email.slice(email.lastIndexOf("@") + 1);
		const password = passwordInput.value;
		const location = locationInput.value.trim();

		nameInput.setCustomValidity(
			name.length < 2 || name.length > 100
				? "Name must be between 2 and 100 characters."
				: "",
		);
		emailInput.setCustomValidity(
			!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ||
				!domain.toLowerCase().endsWith(".edu")
				? "Enter a valid campus email address ending in .edu."
				: "",
		);
		passwordInput.setCustomValidity(
			password.length < 8 ||
				!/[A-Z]/.test(password) ||
				!/[a-z]/.test(password) ||
				!/[0-9]/.test(password)
				? "Use at least 8 characters with an uppercase letter, a lowercase letter, and a number."
				: "",
		);
		locationInput.setCustomValidity(
			location.length < 2 || location.length > 120
				? "Pickup location must be between 2 and 120 characters."
				: "",
		);
		categoryInput.setCustomValidity(
			validCategories.includes(categoryInput.value)
				? ""
				: "Select a valid item category.",
		);
	}

	[nameInput, emailInput, passwordInput, locationInput, categoryInput].forEach(
		(field) => {
			field.addEventListener("input", validateForm);
			field.addEventListener("change", validateForm);
		},
	);

	form.addEventListener("submit", (event) => {
		validateForm();
		if (!form.checkValidity()) {
			event.preventDefault();
			form.reportValidity();
		}
	});

	validateForm();
});
