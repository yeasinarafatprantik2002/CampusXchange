document.addEventListener("DOMContentLoaded", () => {
	const form = document.getElementById("moderatorRegisterForm");
	if (!form) return;

	const nameInput = document.getElementById("regModName");
	const emailInput = document.getElementById("regModEmail");
	const passwordInput = document.getElementById("regModPassword");
	const divisionInput = document.getElementById("regModJurisdiction");
	const codeInput = document.getElementById("regModSecurityCode");
	const validDivisions = [
		"Electronics & Tech Hardware",
		"Textbooks & Course Materials",
		"Dorm Essentials & Commuting",
		"General Campus Marketplace",
	];

	function validateForm() {
		const name = nameInput.value.trim();
		const email = emailInput.value.trim();
		const domain = email.slice(email.lastIndexOf("@") + 1);
		const password = passwordInput.value;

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
		divisionInput.setCustomValidity(
			validDivisions.includes(divisionInput.value)
				? ""
				: "Select a valid campus oversight division.",
		);
		codeInput.setCustomValidity(
			codeInput.value.trim() === ""
				? "Moderator authorization passcode is required."
				: "",
		);
	}

	[nameInput, emailInput, passwordInput, divisionInput, codeInput].forEach(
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
