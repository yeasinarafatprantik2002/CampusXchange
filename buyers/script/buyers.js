document.addEventListener("DOMContentLoaded", () => {
	const form = document.getElementById("buyerRegisterForm");
	const allowedLocations = [
		"Main Campus Center",
		"North Residence Hall",
		"Science & Engineering Library",
		"Off-Campus Student Housing",
	];

	if (form) {
		const nameInput = document.getElementById("regBuyerName");
		const emailInput = document.getElementById("regBuyerEmail");
		const passwordInput = document.getElementById("regBuyerPassword");
		const studentIdInput = document.getElementById("regBuyerCampusId");
		const pickupInput = document.getElementById("regBuyerQuadrant");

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
			input: studentIdInput,
			validate: () =>
				!/^STU-\d{4}-\d{3}$/.test(studentIdInput.value.trim())
					? "Student ID must use the format STU-2026-441."
					: "",
		},
		{
			input: pickupInput,
			validate: () =>
				allowedLocations.includes(pickupInput.value)
					? ""
					: "Select a valid campus pickup location.",
		},
		]);
	}

	const profileForm = document.getElementById("buyerProfileForm");
	if (profileForm) {
		const studentIdInput = document.getElementById("studentId");
		bindInlineValidation(profileForm, [
			{
				input: studentIdInput,
				validate: () =>
					!/^STU-\d{4}-\d{3}$/.test(studentIdInput.value.trim())
						? "Student ID must use the format STU-2026-441."
						: "",
			},
		]);
	}

	const searchForm = document.getElementById("buyerSearchForm");
	if (searchForm) {
		const query = document.getElementById("searchQuery");
		const minimum = document.getElementById("searchMinPrice");
		const maximum = document.getElementById("searchMaxPrice");
		const category = document.getElementById("searchCategory");
		const condition = document.getElementById("searchCondition");
		const sort = document.getElementById("searchSort");
		const validCategories = [
			"Laptops & Computers",
			"Calculators & Math",
			"Tablets & E-Readers",
			"Audio & Accessories",
			"Campus Transit",
			"Engineering & Lab Gear",
		];
		const validConditions = [
			"Factory Sealed / Calibrated",
			"Field Tested",
			"Refurbished Core",
			"Surplus Salvage",
		];
		bindInlineValidation(searchForm, [
			{
				input: query,
				validate: () =>
					query.value.length > 120 ? "Search text cannot exceed 120 characters." : "",
			},
			{
				input: minimum,
				validate: () => {
					if (minimum.value === "") return "";
					if (!Number.isFinite(Number(minimum.value)) || Number(minimum.value) < 0) {
						return "Enter a non-negative price.";
					}
					if (maximum.value !== "" && Number(minimum.value) > Number(maximum.value)) {
						return "Minimum price cannot exceed maximum price.";
					}
					return "";
				},
			},
			{
				input: maximum,
				validate: () =>
					maximum.value !== "" &&
					(!Number.isFinite(Number(maximum.value)) || Number(maximum.value) < 0)
						? "Enter a non-negative price."
						: "",
			},
			{
				input: category,
				validate: () =>
					category.value === "" || validCategories.includes(category.value)
						? ""
						: "Select a valid category.",
			},
			{
				input: condition,
				validate: () =>
					condition.value === "" || validConditions.includes(condition.value)
						? ""
						: "Select a valid condition.",
			},
			{
				input: sort,
				validate: () =>
					["newest", "oldest", "price-low", "price-high"].includes(sort.value)
						? ""
						: "Select a valid sort order.",
			},
		]);
	}

	document.querySelectorAll('form[id^="reportForm"]').forEach((reportForm) => {
		const reason = reportForm.querySelector('select[name="reason"]');
		const details = reportForm.querySelector('textarea[name="details"]');
		bindInlineValidation(reportForm, [
			{
				input: reason,
				validate: () =>
					reason.value === "" ? "Select a reason for reporting this listing." : "",
			},
			{
				input: details,
				validate: () =>
					details.value.length > 1000
						? "Report details cannot exceed 1,000 characters."
						: "",
			},
		]);
	});

	[
		["buyerStartMessageForm", "buyerStartMessageBody"],
		["buyerReplyForm", "buyerReplyBody"],
	].forEach(([formId, inputId]) => {
		const messageForm = document.getElementById(formId);
		if (!messageForm) return;
		const body = document.getElementById(inputId);
		bindInlineValidation(messageForm, [
			{
				input: body,
				validate: () =>
					body.value.trim().length < 1 || body.value.length > 2000
						? "Message must be between 1 and 2,000 characters."
						: "",
			},
		]);
	});
});
