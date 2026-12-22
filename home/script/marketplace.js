function readCampusCart() {
	try {
		const cart = JSON.parse(localStorage.getItem("ag_cart") || "[]");
		return Array.isArray(cart)
			? cart.filter((item) => item && /^[1-9]\d*$/.test(String(item.id)))
			: [];
	} catch (error) {
		console.error("Could not read the cart from browser storage.", error);
		return [];
	}
}

function renderCampusCartCount() {
	const count = readCampusCart().length;
	document.querySelectorAll(".cart-count-badge, #cartCountBadge, .cart-badge").forEach((badge) => {
		badge.textContent = String(count);
	});
}

function addCampusListingToCart(listing) {
	const cart = readCampusCart();
	if (!listing || !listing.id) {
		throw new Error("Listing data is missing.");
	}
	if (!cart.some((item) => String(item.id) === String(listing.id))) {
		cart.push({ ...listing, qty: 1 });
		localStorage.setItem("ag_cart", JSON.stringify(cart));
	}
	renderCampusCartCount();
}

document.addEventListener("DOMContentLoaded", () => {
	renderCampusCartCount();
	const filterForm = document.getElementById("marketFilterForm");
	if (filterForm) {
		const query = document.getElementById("marketSearch");
		const category = document.getElementById("marketCategory");
		const condition = document.getElementById("marketCondition");
		const minimum = document.getElementById("marketMinPrice");
		const maximum = document.getElementById("marketMaxPrice");
		const sort = document.getElementById("marketSort");
		const categories = [
			"Laptops & Computers",
			"Calculators & Math",
			"Tablets & E-Readers",
			"Audio & Accessories",
			"Campus Transit",
			"Engineering & Lab Gear",
		];
		const conditions = [
			"Factory Sealed / Calibrated",
			"Field Tested",
			"Refurbished Core",
			"Surplus Salvage",
		];
		bindInlineValidation(filterForm, [
			{
				input: query,
				validate: () =>
					query.value.length > 120 ? "Search text cannot exceed 120 characters." : "",
			},
			{
				input: category,
				validate: () =>
					category.value === "" || categories.includes(category.value)
						? ""
						: "Select a valid category.",
			},
			{
				input: condition,
				validate: () =>
					condition.value === "" || conditions.includes(condition.value)
						? ""
						: "Select a valid condition.",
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
				input: sort,
				validate: () =>
					["newest", "oldest", "price-low", "price-high"].includes(sort.value)
						? ""
						: "Select a valid sort order.",
			},
		]);
	}

	document.querySelectorAll(".add-to-cart").forEach((button) => {
		button.addEventListener("click", () => {
			try {
				addCampusListingToCart(JSON.parse(button.dataset.listing || ""));
				button.textContent = "Added";
			} catch (error) {
				console.error("Could not add listing to cart.", error);
				window.alert("The item could not be added to your cart. Reload and try again.");
			}
		});
	});
});
