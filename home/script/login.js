document.addEventListener("DOMContentLoaded", () => {
	const form = document.getElementById("universalLoginForm");
	if (!form) return;

	const emailInput = document.getElementById("loginEmail");
	const passwordInput = document.getElementById("loginPassword");
	const roleInput = document.getElementById("loginRole");
	const allowedRoles = ["buyer", "seller", "moderator", "admin"];

	bindInlineValidation(form, [
		{
			input: emailInput,
			validate: () => {
				const email = emailInput.value.trim();
				const domain = email.slice(email.lastIndexOf("@") + 1);
				return !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ||
					email.length > 255 ||
					!domain.toLowerCase().endsWith(".edu")
					? "Enter a valid campus email address ending in .edu (255 characters max)."
					: "";
			},
		},
		{
			input: passwordInput,
			validate: () =>
				passwordInput.value.length < 8 || passwordInput.value.length > 128
					? "Password must be between 8 and 128 characters."
					: "",
		},
		{
			input: roleInput,
			validate: () =>
				allowedRoles.includes(roleInput.value) ? "" : "Select a valid role.",
		},
	]);
});
