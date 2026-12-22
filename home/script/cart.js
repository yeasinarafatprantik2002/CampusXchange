function getCart() {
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

function saveCart(cart) {
	localStorage.setItem("ag_cart", JSON.stringify(cart));
	renderCart();
}

function renderCart() {
	const cart = getCart();
	const emptySection = document.getElementById("cartEmptySection");
	const contentSection = document.getElementById("cartContentSection");
	const tbody = document.getElementById("cartTableBody");
	if (!emptySection || !contentSection || !tbody) return;

	document.querySelectorAll(".cart-count-badge, #cartCountBadge, .cart-badge").forEach((badge) => {
		badge.textContent = String(cart.length);
	});

	const empty = cart.length === 0;
	emptySection.classList.toggle("hidden", !empty);
	contentSection.classList.toggle("hidden", empty);
	tbody.replaceChildren();

	let subtotal = 0;
	cart.forEach((item) => {
		const price = Number(item.price);
		const safePrice = Number.isFinite(price) && price >= 0 ? price : 0;
		subtotal += safePrice;

		const row = document.createElement("tr");
		const titleCell = document.createElement("td");
		titleCell.textContent = String(item.title || "Marketplace listing");
		const priceCell = document.createElement("td");
		priceCell.textContent = `$${safePrice.toFixed(2)}`;
		const quantityCell = document.createElement("td");
		quantityCell.textContent = "1";
		const actionCell = document.createElement("td");
		const removeButton = document.createElement("button");
		removeButton.type = "button";
		removeButton.className = "btn-remove-item";
		removeButton.textContent = "Remove";
		removeButton.addEventListener("click", () => {
			saveCart(getCart().filter((candidate) => String(candidate.id) !== String(item.id)));
		});
		actionCell.appendChild(removeButton);
		row.append(titleCell, priceCell, quantityCell, actionCell);
		tbody.appendChild(row);
	});

	document.getElementById("cartSubtotalVal").textContent = `$${subtotal.toFixed(2)}`;
}

document.addEventListener("DOMContentLoaded", () => {
	renderCart();

	const clearButton = document.getElementById("clearCartBtn");
	if (clearButton) {
		clearButton.addEventListener("click", () => {
			localStorage.removeItem("ag_cart");
			renderCart();
		});
	}

	const checkoutForm = document.getElementById("checkoutForm");
	if (checkoutForm) {
		const studentId = document.getElementById("checkoutStudentId");
		const pickupLocation = document.getElementById("checkoutLocation");
		const paymentMethod = document.getElementById("checkoutPaymentMethod");
		const notes = document.getElementById("checkoutNotes");
		const allowedLocations = [
			"Student Union Lobby",
			"Main University Library",
			"Engineering & Technology Hall",
			"North Quad Residential Center",
			"Campus Dining Hub",
		];
		const allowedPaymentMethods = [
			"Cash on In-Person Handover",
			"Campus Escrow Protection",
			"Student Account / Campus Pay",
		];

		bindInlineValidation(checkoutForm, [
			{
				input: studentId,
				validate: () =>
					!/^STU-\d{4}-\d{3}$/.test(studentId.value.trim())
						? "Save a valid student ID in your buyer profile."
						: "",
			},
			{
				input: pickupLocation,
				validate: () =>
					allowedLocations.includes(pickupLocation.value)
						? ""
						: "Select a valid campus pickup location.",
			},
			{
				input: paymentMethod,
				validate: () =>
					allowedPaymentMethods.includes(paymentMethod.value)
						? ""
						: "Select a valid payment method.",
			},
			{
				input: notes,
				validate: () =>
					notes.value.length > 500
						? "Order notes cannot exceed 500 characters."
						: "",
			},
		]);

		checkoutForm.addEventListener("submit", (event) => {
			const cart = getCart();
			const itemsError = document.getElementById("checkoutItemsError");
			const errorMessage =
				cart.length === 0 || cart.length > 20
					? "Your cart must contain between 1 and 20 listings."
					: "";
			setInlineErrorMessage(itemsError, errorMessage);
			if (errorMessage) {
				event.preventDefault();
				const removeButton = document.querySelector(".btn-remove-item");
				if (removeButton) removeButton.focus();
				return;
			}
			document.getElementById("checkoutItems").value = JSON.stringify(
				cart.map((item) => ({ id: item.id, qty: 1 })),
			);
		});
	}
});
