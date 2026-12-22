function getStoredCart() {
	try {
		const cart = JSON.parse(localStorage.getItem("ag_cart") || "[]");
		return Array.isArray(cart)
			? cart.filter((item) => item && /^[1-9]\d*$/.test(String(item.id)))
			: [];
	} catch (error) {
		console.error("Could not read the cart.", error);
		return [];
	}
}

function updateCartBadge() {
	const count = getStoredCart().length;
	document.querySelectorAll(".cart-count-badge, #cartCountBadge, .cart-badge").forEach((badge) => {
		badge.textContent = String(count);
	});
}

function addListingToCart(listing) {
	const cart = getStoredCart();
	if (!cart.some((item) => String(item.id) === String(listing.id))) {
		cart.push({
			id: listing.id,
			title: listing.title,
			price: Number(listing.price),
			category: listing.category,
			condition: listing.condition,
			photo: listing.photos[0] || "",
			sellerName: listing.seller_name,
			location: listing.location,
			qty: 1,
		});
		localStorage.setItem("ag_cart", JSON.stringify(cart));
	}
	updateCartBadge();
}

function initProductDetails() {
	const listing = window.CAMPUS_LISTING;
	const notFoundSection = document.getElementById("productNotFound");
	const detailSection = document.getElementById("productDetailContent");
	if (!listing) {
		if (detailSection) detailSection.classList.add("hidden");
		if (notFoundSection) notFoundSection.classList.remove("hidden");
		return;
	}
	if (notFoundSection) notFoundSection.classList.add("hidden");
	if (detailSection) detailSection.classList.remove("hidden");

	document.title = `campusXchange | ${listing.title}`;
	document.getElementById("crumbItemTitle").textContent = listing.title;
	document.getElementById("detailTitle").textContent = listing.title;
	document.getElementById("detailPrice").textContent = `$${Number(listing.price).toLocaleString()}`;
	document.getElementById("detailDesc").textContent = listing.description;
	document.getElementById("detailCategory").textContent = listing.category;
	document.getElementById("detailCondition").textContent = listing.condition;
	document.getElementById("detailSellerName").textContent = listing.seller_name;
	document.getElementById("detailPickupLocation").textContent = listing.location;
	document.getElementById("specItemId").textContent = String(listing.id);
	document.getElementById("specCategory").textContent = listing.category;
	document.getElementById("specCondition").textContent = listing.condition;
	document.getElementById("specLocation").textContent = listing.location;
	document.getElementById("specStatus").textContent = "Available for Purchase";

	const photos = Array.isArray(listing.photos) ? listing.photos : [];
	const mainPhoto = document.getElementById("detailMainPhotoIcon");
	const thumbs = document.getElementById("detailThumbnails");
	const photoBadge = document.getElementById("detailPhotoBadge");
	mainPhoto.textContent = "";
	thumbs.textContent = "";

	function showPhoto(path, index) {
		mainPhoto.textContent = "";
		if (path) {
			const image = document.createElement("img");
			image.src = `../../${path}`;
			image.alt = `${listing.title}, photo ${index + 1}`;
			image.className = "detail-photo";
			mainPhoto.appendChild(image);
		} else {
			mainPhoto.textContent = "📦";
		}
		photoBadge.textContent = `Photo ${index + 1} of ${Math.max(photos.length, 1)}`;
		thumbs.querySelectorAll(".thumb-btn").forEach((button) => button.classList.remove("active"));
		const active = thumbs.querySelector(`[data-index="${index}"]`);
		if (active) active.classList.add("active");
	}

	if (photos.length) {
		photos.forEach((path, index) => {
			const button = document.createElement("button");
			button.type = "button";
			button.className = "thumb-btn";
			button.dataset.index = String(index);
			button.textContent = `Photo ${index + 1}`;
			button.addEventListener("click", () => showPhoto(path, index));
			thumbs.appendChild(button);
		});
		showPhoto(photos[0], 0);
	} else {
		showPhoto("", 0);
	}

	document.getElementById("detailAddToCartBtn").addEventListener("click", () => {
		addListingToCart(listing);
	});
	document.getElementById("detailBuyNowBtn").addEventListener("click", () => {
		addListingToCart(listing);
		window.location.href = "cart.php";
	});
	document.getElementById("detailMessageBtn").href =
		`../../buyers/view/messages.php?listing=${encodeURIComponent(listing.id)}`;
}

document.addEventListener("DOMContentLoaded", () => {
	updateCartBadge();
	initProductDetails();
});
