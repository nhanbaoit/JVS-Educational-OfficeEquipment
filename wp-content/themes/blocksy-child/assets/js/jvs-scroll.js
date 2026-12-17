(function () {
	'use strict';

	document.documentElement.classList.add('jvs-anim-ready');

	function initScrollReveal() {
		var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		// Auto-tag sections (skip the very first hero section so above-the-fold renders immediately)
		var sectionSelectors = [
			'.jvs-home > section:not(:first-child)',
			'.jvs-about > section:not(:first-child)',
			'.jvs-inner-page .jvs-section',
			'.jvs-inner-page .jvs-cta-band',
			'.jvs-sol-consult-section',
			'.jvs-solutions > section:not(:first-child)',
			'.jvs-projects > section:not(:first-child)',
			'.jvs-news > section:not(:first-child)',
			'.jvs-news-cat-section',
			'.jvs-news-sota-layout',
			'.jvs-news-layout',
			'.jvs-contact > section:not(:first-child)',
			'.jvs-brands'
		];

		sectionSelectors.forEach(function (sel) {
			document.querySelectorAll(sel).forEach(function (el) {
				if (!el.hasAttribute('data-jvs-reveal')) {
					el.setAttribute('data-jvs-reveal', 'up');
				}
			});
		});

		// Auto-tag card groups for staggered reveal
		var cardSelectors = [
			'.jvs-product-card',
			'.jvs-project-card',
			'.jvs-solution-card',
			'.jvs-sol-ed-item',
			'.jvs-process-step',
			'.jvs-inner-page .jvs-grid-3 > .jvs-card',
			'.jvs-news-card',
			'.jvs-news-sota-card',
			'.jvs-news-widget',
			'.jvs-category-card',
			'.jvs-trust-item',
			'.jvs-stat-card',
			'.jvs-footer__col'
		];

		var groups = new Map();
		document.querySelectorAll(cardSelectors.join(',')).forEach(function (card) {
			if (!card.hasAttribute('data-jvs-reveal')) {
				card.setAttribute('data-jvs-reveal', 'up');
			}
			var parent = card.parentElement;
			if (!parent) return;
			if (!groups.has(parent)) {
				groups.set(parent, []);
			}
			groups.get(parent).push(card);
		});

		groups.forEach(function (cards) {
			cards.forEach(function (card, idx) {
				var delay = Math.min(idx % 6, 5) * 70;
				card.style.setProperty('--jvs-delay', delay + 'ms');
			});
		});

		// Custom stagger containers
		document.querySelectorAll('[data-jvs-stagger]').forEach(function (container) {
			var step = parseInt(container.getAttribute('data-jvs-stagger'), 10) || 70;
			Array.prototype.forEach.call(container.children, function (child, idx) {
				if (!child.hasAttribute('data-jvs-reveal')) {
					child.setAttribute('data-jvs-reveal', 'up');
				}
				child.style.setProperty('--jvs-delay', Math.min(idx, 8) * step + 'ms');
			});
		});

		var targets = document.querySelectorAll('[data-jvs-reveal]');
		if (!targets.length) return;

		if (reduceMotion || !('IntersectionObserver' in window)) {
			targets.forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		var observer = new IntersectionObserver(
			function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						obs.unobserve(entry.target);
					}
				});
			},
			{
				threshold: 0.08,
				rootMargin: '0px 0px -40px 0px'
			}
		);

		targets.forEach(function (el) {
			var rect = el.getBoundingClientRect();
			if (rect.top < window.innerHeight * 0.92) {
				el.classList.add('is-visible');
			} else {
				observer.observe(el);
			}
		});
	}

	function initBrandMarquee() {
		var brandSections = document.querySelectorAll('.jvs-brands');
		brandSections.forEach(function (section) {
			var list = section.querySelector('.jvs-brands__list');
			if (!list || list.children.length < 3) return;
			if (section.classList.contains('jvs-brands--marquee')) return;

			var items = Array.prototype.slice.call(list.children);
			items.forEach(function (item) {
				var clone = item.cloneNode(true);
				clone.setAttribute('aria-hidden', 'true');
				list.appendChild(clone);
			});
			section.classList.add('jvs-brands--marquee');
		});
	}

	function initBackToTop() {
		if (document.querySelector('.jvs-back-to-top')) return;

		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'jvs-back-to-top';
		btn.setAttribute('aria-label', 'Lên đầu trang');
		btn.innerHTML =
			'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
			'<polyline points="18 15 12 9 6 15"></polyline>' +
			'</svg>';

		document.body.appendChild(btn);

		var toggle = function () {
			var y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
			btn.classList.toggle('is-visible', y > 360);
		};

		window.addEventListener('scroll', toggle, { passive: true });
		toggle();

		btn.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	function initStickyHeader() {
		var header = document.querySelector('.jvs-header');
		if (!header) return;

		var spacer = document.getElementById('jvs-header-spacer');
		if (!spacer) {
			spacer = document.createElement('div');
			spacer.id = 'jvs-header-spacer';
			spacer.className = 'jvs-header-spacer';
			spacer.setAttribute('aria-hidden', 'true');
			header.parentNode.insertBefore(spacer, header.nextSibling);
		}

		var headerHeight = header.offsetHeight;
		var updateHeaderHeight = function () {
			if (!header.classList.contains('is-scrolled')) {
				headerHeight = header.offsetHeight;
			}
		};

		var onScroll = function () {
			var y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
			if (y > 12) {
				spacer.style.height = headerHeight + 'px';
				spacer.classList.add('is-active');
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
				spacer.classList.remove('is-active');
				spacer.style.height = '0px';
				headerHeight = header.offsetHeight;
			}
		};

		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', updateHeaderHeight, { passive: true });
		onScroll();
	}

	function initStatCounters() {
		var nodes = document.querySelectorAll('.jvs-about__stat-number, [data-jvs-counter]');
		if (!nodes.length) return;

		var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		var formatNumber = function (value, separator) {
			var str = String(value);
			if (!separator) return str;
			return str.replace(/\B(?=(\d{3})+(?!\d))/g, separator);
		};

		var animateNode = function (el) {
			if (el.dataset.jvsCounted) return;
			el.dataset.jvsCounted = '1';

			var raw = (el.textContent || '').trim();
			var match = raw.match(/^([^\d]*)([\d.,]+)(.*)$/);
			if (!match) return;

			var prefix = match[1] || '';
			var numStr = match[2];
			var suffix = match[3] || '';

			var separator = '';
			if (/^\d{1,3}(\.\d{3})+$/.test(numStr)) {
				separator = '.';
			} else if (/^\d{1,3}(,\d{3})+$/.test(numStr)) {
				separator = ',';
			}

			var target = parseInt(numStr.replace(/[.,]/g, ''), 10);
			if (isNaN(target) || target <= 0 || reduceMotion) return;

			el.style.fontVariantNumeric = 'tabular-nums';
			var duration = Math.min(1600, Math.max(850, target * 2));
			var startTime = null;

			var step = function (timestamp) {
				if (!startTime) startTime = timestamp;
				var progress = Math.min((timestamp - startTime) / duration, 1);
				var eased = 1 - Math.pow(1 - progress, 3);
				var current = Math.round(eased * target);
				el.textContent = prefix + formatNumber(current, separator) + suffix;
				if (progress < 1) {
					window.requestAnimationFrame(step);
				} else {
					el.textContent = raw;
				}
			};

			el.textContent = prefix + '0' + suffix;
			window.requestAnimationFrame(step);
		};

		if (!('IntersectionObserver' in window) || reduceMotion) {
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						animateNode(entry.target);
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.25 }
		);

		nodes.forEach(function (node) {
			observer.observe(node);
		});
	}

	function runAll() {
		initStickyHeader();
		initBrandMarquee();
		initScrollReveal();
		initStatCounters();
		initBackToTop();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', runAll);
	} else {
		runAll();
	}
})();
