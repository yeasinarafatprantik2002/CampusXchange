document.addEventListener("DOMContentLoaded", () => {
	const form = document.getElementById("moderatorRegisterForm");
	if (form) {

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
			input: divisionInput,
			validate: () =>
				validDivisions.includes(divisionInput.value)
					? ""
					: "Select a valid campus oversight division.",
		},
		{
			input: codeInput,
			validate: () =>
				codeInput.value.trim() === ""
					? "Moderator authorization passcode is required."
					: "",
		},
	]);
	}

	document.querySelectorAll('textarea[id^="resolutionNote"]').forEach((note) => {
		bindInlineValidation(note.form, [
			{
				input: note,
				validate: () =>
					note.value.length > 1000
						? "Resolution note cannot exceed 1,000 characters."
						: "",
			},
		]);
	});
});
