document.addEventListener("DOMContentLoaded", () => {
	const form = document.getElementById("adminRegisterForm");
	if (!form) return;

	const nameInput = document.getElementById("regAdminName");
	const emailInput = document.getElementById("regAdminEmail");
	const passwordInput = document.getElementById("regAdminPassword");
	const passkeyInput = document.getElementById("regAdminPasskey");

	bindInlineValidation(form, [
		{
			input: nameInput,
			validate: () => {
				const name = nameInput.value.trim();
				return name.length < 2 || name.length > 100
					? "Name must be between 2 and 100 characters."
					: "";
			},
		},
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
			validate: () => {
				const password = passwordInput.value;
				return password.length < 8 ||
					password.length > 128 ||
					!/[A-Z]/.test(password) ||
					!/[a-z]/.test(password) ||
					!/[0-9]/.test(password)
					? "Use 8-128 characters with an uppercase letter, a lowercase letter, and a number."
					: "";
			},
		},
		{
			input: passkeyInput,
			validate: () =>
				passkeyInput.value.trim() === ""
					? "Administrative security key is required."
					: "",
		},
	]);
});
