/**
 * Safety slides complex: Carbon may mark fields disabled in the block editor.
 * Re-enable inputs when the editor focuses or expands a row (no tab hiding).
 */
(function () {
	const ROOT = ".deploybuddy-cf-complex-editable";

	function enableGroupFields(group) {
		if (!group) {
			return;
		}
		group.querySelectorAll("input, textarea, select").forEach(function (el) {
			if (el.closest(".cf-complex__tabs")) {
				return;
			}
			el.disabled = false;
			el.readOnly = false;
			el.removeAttribute("disabled");
			el.removeAttribute("readonly");
			el.removeAttribute("aria-disabled");
		});
	}

	function enableAllComplexGroups() {
		document.querySelectorAll(ROOT + " .cf-complex__group").forEach(enableGroupFields);
	}

	document.addEventListener(
		"focusin",
		function (event) {
			const group = event.target.closest(ROOT + " .cf-complex__group");
			if (group) {
				enableGroupFields(group);
			}
		},
		true
	);

	document.addEventListener("click", function (event) {
		if (event.target.closest(ROOT + " .cf-complex__inserter-button")) {
			setTimeout(enableAllComplexGroups, 80);
			setTimeout(enableAllComplexGroups, 300);
			return;
		}

		const head = event.target.closest(
			ROOT + " .cf-complex__group-head, " + ROOT + " .cf-complex__group-title"
		);
		if (head) {
			const group = head.closest(".cf-complex__group");
			setTimeout(function () {
				enableGroupFields(group);
			}, 50);
		}
	});

	function scheduleInitialEnable() {
		setTimeout(enableAllComplexGroups, 400);
		setTimeout(enableAllComplexGroups, 1200);
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", scheduleInitialEnable);
	} else {
		scheduleInitialEnable();
	}
})();
