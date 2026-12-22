document.addEventListener("DOMContentLoaded", () => {
	const registrationForm = document.getElementById("sellerRegisterForm");
	const validCategories = [
		"Electronics & Laptops",
		"Calculators & Tech",
		"Textbooks & Course Packs",
		"Audio & Gaming",
		"Campus Commuting",
	];

	if (registrationForm) {
		const nameInput = document.getElementById("regSellerName");
		const emailInput = document.getElementById("regSellerEmail");
		const passwordInput = document.getElementById("regSellerPassword");
		const locationInput = document.getElementById("regDormLocation");
		const categoryInput = document.getElementById("regSellerCategory");

		bindInlineValidation(registrationForm, [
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
				input: locationInput,
				validate: () => {
					const location = locationInput.value.trim();
					return location.length < 3 || location.length > 100
						? "Pickup location must be between 3 and 100 characters."
						: "";
				},
			},
			{
				input: categoryInput,
				validate: () =>
					validCategories.includes(categoryInput.value)
						? ""
						: "Select a valid item category.",
			},
		]);
	}

	const listingForm = document.getElementById("createListingForm");
	if (listingForm) {
	const title = document.getElementById("listingTitle");
	const category = document.getElementById("listingCategory");
	const condition = document.getElementById("listingCondition");
	const price = document.getElementById("listingPrice");
	const description = document.getElementById("listingDescription");
	const pickup = document.getElementById("listingPickup");
	const photos = document.getElementById("listingPhotos");
	const validListingCategories = [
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

	bindInlineValidation(listingForm, [
		{
			input: title,
			validate: () => {
				const value = title.value.trim();
				return value.length < 3 || value.length > 120
					? "Title must be between 3 and 120 characters."
					: "";
			},
		},
		{
			input: category,
			validate: () =>
				validListingCategories.includes(category.value)
					? ""
					: "Select a valid product category.",
		},
		{
			input: condition,
			validate: () =>
				validConditions.includes(condition.value)
					? ""
					: "Select a valid product condition.",
		},
		{
			input: price,
			validate: () => {
				const value = Number(price.value);
				return !Number.isFinite(value) || value <= 0 || value > 10000000
					? "Enter a price greater than zero and no more than 10,000,000."
					: "";
			},
		},
		{
			input: description,
			validate: () => {
				const value = description.value.trim();
				return value.length < 10 || value.length > 5000
					? "Description must be between 10 and 5,000 characters."
					: "";
			},
		},
		{
			input: pickup,
			validate: () => {
				const value = pickup.value.trim();
				return value.length < 3 || value.length > 120
					? "Pickup location must be between 3 and 120 characters."
					: "";
			},
		},
		{
			input: photos,
			validate: () => {
				const files = Array.from(photos.files || []);
				if (files.length > 5) return "Upload no more than five photos.";
				if (files.some((file) => file.size > 5 * 1024 * 1024)) {
					return "Each photo must be no larger than 5 MB.";
				}
				if (files.some((file) => !["image/jpeg", "image/png", "image/webp"].includes(file.type))) {
					return "Photos must be JPEG, PNG, or WebP images.";
				}
				return "";
			},
		},
	]);
	}

	const replyForm = document.getElementById("sellerReplyForm");
	if (replyForm) {
		const body = document.getElementById("sellerReplyBody");
		bindInlineValidation(replyForm, [
			{
				input: body,
				validate: () =>
					body.value.trim().length < 1 || body.value.length > 2000
						? "Message must be between 1 and 2,000 characters."
						: "",
			},
		]);
	}
});
