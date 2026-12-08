document.addEventListener("DOMContentLoaded", () => {
	const loginForm = document.getElementById("universalLoginForm");
	if (loginForm) {
		const emailInput = document.getElementById("loginEmail");
		const passwordInput = document.getElementById("loginPassword");
		const roleInput = document.getElementById("loginRole");
		const allowedRoles = ["buyer", "seller", "moderator", "admin"];

		function validateEmail() {
			const email = emailInput.value.trim();
			const domain = email.slice(email.lastIndexOf("@") + 1);
			let message = "";

			if (email === "") {
				message = "Campus email is required.";
			} else if (
				!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ||
				!domain.toLowerCase().endsWith(".edu")
			) {
				message = "Enter a valid campus email address ending in .edu.";
			}
			emailInput.setCustomValidity(message);
		}

		function validatePassword() {
			const password = passwordInput.value;
			let message = "";

			if (password === "") {
				message = "Password is required.";
			} else if (password.length < 8 || password.length > 128) {
				message = "Password must be between 8 and 128 characters.";
			}
			passwordInput.setCustomValidity(message);
		}

		function validateRole() {
			roleInput.setCustomValidity(
				allowedRoles.includes(roleInput.value) ? "" : "Select a valid role.",
			);
		}

		emailInput.addEventListener("input", validateEmail);
		passwordInput.addEventListener("input", validatePassword);
		roleInput.addEventListener("change", validateRole);
		loginForm.addEventListener("submit", (event) => {
			validateEmail();
			validatePassword();
			validateRole();

			if (!loginForm.checkValidity()) {
				event.preventDefault();
				loginForm.reportValidity();
			}
		});

		validateEmail();
		validatePassword();
		validateRole();
	}
});
