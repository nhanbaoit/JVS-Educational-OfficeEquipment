document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.querySelector('.jvs-mobile-toggle');
	var nav = document.getElementById('jvs-primary-nav');

	if (!toggle || !nav) {
		return;
	}

	toggle.addEventListener('click', function () {
		var isOpen = nav.classList.toggle('is-open');
		toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
	});
});
