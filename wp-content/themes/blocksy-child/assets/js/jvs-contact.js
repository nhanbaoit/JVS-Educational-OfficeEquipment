(function ($) {
	'use strict';

	function registerContactValidation() {
		if (!$.validator || $.validator.methods.jvscontactformat) {
			return;
		}

		$.validator.addMethod('jvscontactformat', function (value, input) {
			const text = value.trim();
			return text === '' || new RegExp(input.dataset.jvsContactPattern).test(text);
		});
	}

	$(document).on('wpformsReady', registerContactValidation);
	$(function () {
		registerContactValidation();

		const panel = document.getElementById('jvs-contact-form');
		const dialog = document.getElementById('jvs-contact-success');
		if (!panel || !dialog || typeof dialog.showModal !== 'function') {
			return;
		}

		// This marker is rendered by WPForms for both AJAX and regular confirmations.
		const observer = new MutationObserver(showConfirmation);
		function showConfirmation() {
			const confirmation = panel.querySelector('.jvs-contact__confirmation');
			if (!confirmation) {
				return;
			}

			observer.disconnect();
			dialog.addEventListener('close', function () {
				confirmation.tabIndex = -1;
				confirmation.focus();
			}, { once: true });
			dialog.showModal();
		}

		observer.observe(panel, { childList: true, subtree: true });
		showConfirmation();
	});
})(jQuery);
