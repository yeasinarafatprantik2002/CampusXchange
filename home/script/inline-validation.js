function setInlineErrorMessage(errorElement, message) {
	const safeMessage = String(message).replace(/[&<>"']/g, (character) => {
		return {
			"&": "&amp;",
			"<": "&lt;",
			">": "&gt;",
			'"': "&quot;",
			"'": "&#39;",
		}[character];
	});
	errorElement.innerHTML = safeMessage ? `<span>${safeMessage}</span>` : "";
}

function setInlineFieldError(input, message) {
	const errorElement = document.getElementById(`${input.id}Error`);
	if (!errorElement) return message === "";
	setInlineErrorMessage(errorElement, message);
	input.classList.toggle("input-invalid", Boolean(message));
	input.setAttribute("aria-invalid", message ? "true" : "false");
	return message === "";
}

function bindInlineValidation(form, rules) {
	function validateInput(input, validate) {
		setInlineFieldError(input, validate());
	}

	function validateAll() {
		let firstInvalid = null;
		rules.forEach(({ input, validate }) => {
			if (!setInlineFieldError(input, validate()) && !firstInvalid) {
				firstInvalid = input;
			}
		});
		return firstInvalid;
	}

	rules.forEach(({ input, validate }) => {
		input.addEventListener("input", () => validateInput(input, validate));
		input.addEventListener("change", () => validateInput(input, validate));
	});

	form.addEventListener("submit", (event) => {
		const firstInvalid = validateAll();
		if (firstInvalid) {
			event.preventDefault();
			firstInvalid.focus();
		}
	});
}
