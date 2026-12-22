document.addEventListener("DOMContentLoaded", () => {
	const commissionForm = document.getElementById("commissionForm");
	if (commissionForm) {
		const commission = document.getElementById("commissionInput");
		bindInlineValidation(commissionForm, [
			{
				input: commission,
				validate: () => {
					const value = Number(commission.value);
					return !Number.isFinite(value) || value < 1 || value > 15
						? "Commission must be between 1% and 15%."
						: "";
				},
			},
		]);
	}

	const maintenanceForm = document.getElementById("maintenanceForm");
	if (maintenanceForm) {
		const maintenance = document.getElementById("maintenanceInput");
		bindInlineValidation(maintenanceForm, [
			{
				input: maintenance,
				validate: () =>
					["true", "false"].includes(maintenance.value)
						? ""
						: "Select enabled or disabled.",
			},
		]);
	}

	document.querySelectorAll('form[id^="userStatusForm"]').forEach((form) => {
		const userId = form.id.replace("userStatusForm", "");
		const reason = document.getElementById(`userReason${userId}`);
		const status = document.getElementById(`userStatus${userId}`);
		bindInlineValidation(form, [
			{
				input: reason,
				validate: () =>
					reason.value.trim().length < 3 || reason.value.length > 500
						? "Reason must be between 3 and 500 characters."
						: "",
			},
			{
				input: status,
				validate: () =>
					["active", "suspended", "banned"].includes(status.value)
						? ""
						: "Select a valid account status.",
			},
		]);
	});
});
