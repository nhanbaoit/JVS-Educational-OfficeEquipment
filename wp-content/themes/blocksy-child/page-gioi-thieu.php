<?php
/**
 * Template for the About page (/gioi-thieu/ & /gioi-thieu-jvs/).
 *
 * Page body comes directly from Gutenberg blocks (the_content) so JVS staff
 * can edit headings, copy, stats, certificates and CTA in Pages > Giới thiệu.
 * Scoped styles live in assets/css/jvs-about.css (.jvs-about).
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>
<main class="jvs-about" id="jvs-about-page">
	<?php
	while (have_posts()) {
		the_post();
		the_content();
	}
	?>

	<!-- Lightbox phóng to chứng nhận phân phối -->
	<div class="jvs-about__lightbox" id="jvs-cert-lightbox" role="dialog" aria-modal="true" aria-labelledby="jvs-lightbox-caption" hidden>
		<div class="jvs-about__lightbox-backdrop" data-lightbox-close></div>
		<div class="jvs-about__lightbox-dialog">
			<button type="button" class="jvs-about__lightbox-close" data-lightbox-close aria-label="Đóng">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>
			<img id="jvs-lightbox-img" src="" alt="">
			<p id="jvs-lightbox-caption" class="jvs-about__lightbox-caption"></p>
		</div>
	</div>
</main>

<script>
(function () {
	var modal = document.getElementById('jvs-cert-lightbox');
	if (!modal) return;
	var imgEl = document.getElementById('jvs-lightbox-img');
	var captionEl = document.getElementById('jvs-lightbox-caption');
	var lastTrigger = null;

	function openLightbox(src, title, trigger) {
		if (!src) return;
		lastTrigger = trigger || null;
		imgEl.src = src;
		imgEl.alt = title || '';
		captionEl.textContent = title || '';
		modal.hidden = false;
		document.body.style.overflow = 'hidden';
	}

	function closeLightbox() {
		modal.hidden = true;
		imgEl.src = '';
		document.body.style.overflow = '';
		if (lastTrigger && typeof lastTrigger.focus === 'function') {
			lastTrigger.focus();
		}
	}

	document.querySelectorAll('.jvs-about__cert-card').forEach(function (card) {
		card.setAttribute('tabindex', '0');
		card.setAttribute('role', 'button');

		function triggerOpen() {
			var img = card.querySelector('img');
			var titleEl = card.querySelector('.jvs-about__cert-title');
			var src = card.getAttribute('data-cert-src') || (img ? (img.currentSrc || img.src) : '');
			var title = card.getAttribute('data-cert-title') || (titleEl ? titleEl.textContent.trim() : (img ? img.alt : ''));
			openLightbox(src, title, card);
		}

		card.addEventListener('click', function (e) {
			e.preventDefault();
			triggerOpen();
		});

		card.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') {
				e.preventDefault();
				triggerOpen();
			}
		});
	});

	modal.querySelectorAll('[data-lightbox-close]').forEach(function (el) {
		el.addEventListener('click', closeLightbox);
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !modal.hidden) {
			closeLightbox();
		}
	});
})();
</script>
<?php
// Suppress Blocksy Companion's generic "Trending now" carousel on the B2B About page.
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
