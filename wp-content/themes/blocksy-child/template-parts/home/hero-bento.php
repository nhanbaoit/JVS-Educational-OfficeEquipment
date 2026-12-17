<?php
/**
 * Homepage hero slider with editable copy, calls to action and background image per slide.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = jvs_get_home_settings();
$h        = $settings['hero'];
$args     = isset($args) && is_array($args) ? $args : array();

$hero_title    = !empty($args['title']) ? (string) $args['title'] : ($h['title'] ?? '');
$hero_desc     = !empty($args['desc']) ? (string) $args['desc'] : ($h['desc'] ?? '');
$hero_btn_text = !empty($args['btn_text']) ? (string) $args['btn_text'] : ($h['btn_text'] ?? '');
$hero_btn_url  = !empty($args['btn_url']) ? (string) $args['btn_url'] : ($h['btn_url'] ?? '');
$image_url     = !empty($args['image']) ? (string) $args['image'] : ($h['image'] ?? '');

if ($image_url === content_url('/uploads/2026/12/Ricoh-A6510.jpg')) {
	$image_url = content_url('/uploads/2026/12/jvs-du-an-tieu-hoc-hoang-van-thu.jpg');
}

$slides = array(
	array(
		'title'    => $hero_title,
		'desc'     => $hero_desc,
		'btn_text' => $hero_btn_text,
		'btn_url'  => $hero_btn_url,
		'image'    => $image_url,
	),
);

if (!empty($h['slides']) && is_array($h['slides'])) {
	foreach ($h['slides'] as $extra) {
		$ex_title = trim((string) ($extra['title'] ?? ''));
		$ex_image = trim((string) ($extra['image'] ?? ''));
		if ($ex_title === '' && $ex_image === '') {
			continue;
		}
		$slides[] = array(
			'title'    => $ex_title !== '' ? $ex_title : $hero_title,
			'desc'     => trim((string) ($extra['desc'] ?? '')),
			'btn_text' => trim((string) ($extra['btn_text'] ?? '')),
			'btn_url'  => trim((string) ($extra['btn_url'] ?? '')) !== '' ? (string) $extra['btn_url'] : home_url('/san-pham/'),
			'image'    => $ex_image !== '' ? $ex_image : $image_url,
		);
	}
}

$is_slider   = count($slides) > 1;
$slider_id   = 'jvs-hero-slider';
?>
<section class="jvs-hero" aria-label="Giới thiệu JVS">
	<div class="jvs-hero__bento">
		<div class="jvs-hero__main<?php echo $is_slider ? ' jvs-hero__main--slider' : ''; ?>"<?php echo $is_slider ? ' id="' . esc_attr($slider_id) . '" data-jvs-slider' : ''; ?>>
			<div class="jvs-hero__slides">
				<?php foreach ($slides as $idx => $slide) : ?>
					<?php $is_first = ($idx === 0); ?>
					<div class="jvs-hero__slide<?php echo $is_first ? ' is-active' : ''; ?>" aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>">
						<?php if (!empty($slide['image'])) : ?>
							<div class="jvs-hero__bg" aria-hidden="true">
								<img src="<?php echo esc_url($slide['image']); ?>" alt=""<?php echo $is_first ? ' fetchpriority="high"' : ' loading="lazy"'; ?>>
							</div>
						<?php endif; ?>
						<div class="jvs-container jvs-hero__inner">
							<div class="jvs-hero__content">
								<?php if ($is_first) : ?>
									<h1 class="jvs-hero__title"><?php echo esc_html($slide['title']); ?></h1>
								<?php else : ?>
									<h2 class="jvs-hero__title"><?php echo esc_html($slide['title']); ?></h2>
								<?php endif; ?>
								<?php if ($slide['desc'] !== '') : ?>
									<p class="jvs-hero__desc"><?php echo esc_html($slide['desc']); ?></p>
								<?php endif; ?>
								<?php if ($slide['btn_text'] !== '') : ?>
									<a class="jvs-btn jvs-btn--primary" href="<?php echo esc_url($slide['btn_url']); ?>">
										<?php echo esc_html($slide['btn_text']); ?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ($is_slider) : ?>
				<button type="button" class="jvs-hero__arrow jvs-hero__arrow--prev" data-slide-prev aria-label="Slide trước">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
				</button>
				<button type="button" class="jvs-hero__arrow jvs-hero__arrow--next" data-slide-next aria-label="Slide tiếp theo">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
				</button>
				<div class="jvs-hero__dots" role="tablist" aria-label="Chọn slide">
					<?php foreach ($slides as $idx => $slide) : ?>
						<button type="button" class="jvs-hero__dot<?php echo $idx === 0 ? ' is-active' : ''; ?>" data-slide-to="<?php echo (int) $idx; ?>" aria-label="Slide <?php echo (int) ($idx + 1); ?>" aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>"></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php if ($is_slider) : ?>
<script>
(function () {
	var root = document.getElementById(<?php echo wp_json_encode($slider_id); ?>);
	if (!root) return;
	var slides = root.querySelectorAll('.jvs-hero__slide');
	var dots = root.querySelectorAll('.jvs-hero__dot');
	var prevBtn = root.querySelector('[data-slide-prev]');
	var nextBtn = root.querySelector('[data-slide-next]');
	if (slides.length < 2) return;

	var current = 0;
	var timer = null;
	var startX = 0;

	function goTo(index) {
		var next = (index + slides.length) % slides.length;
		if (next === current) return;
		slides[current].classList.remove('is-active');
		slides[current].setAttribute('aria-hidden', 'true');
		if (dots[current]) {
			dots[current].classList.remove('is-active');
			dots[current].setAttribute('aria-selected', 'false');
		}
		current = next;
		slides[current].classList.add('is-active');
		slides[current].setAttribute('aria-hidden', 'false');
		if (dots[current]) {
			dots[current].classList.add('is-active');
			dots[current].setAttribute('aria-selected', 'true');
		}
	}

	function startAuto() {
		stopAuto();
		timer = setInterval(function () { goTo(current + 1); }, 5500);
	}
	function stopAuto() {
		if (timer) { clearInterval(timer); timer = null; }
	}

	if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); startAuto(); });
	if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); startAuto(); });
	dots.forEach(function (dot) {
		dot.addEventListener('click', function () {
			var idx = parseInt(dot.getAttribute('data-slide-to') || '0', 10);
			goTo(idx);
			startAuto();
		});
	});

	root.addEventListener('mouseenter', stopAuto);
	root.addEventListener('mouseleave', startAuto);
	root.addEventListener('touchstart', function (e) { startX = e.changedTouches[0].clientX; }, { passive: true });
	root.addEventListener('touchend', function (e) {
		var diff = e.changedTouches[0].clientX - startX;
		if (Math.abs(diff) > 45) {
			goTo(diff < 0 ? current + 1 : current - 1);
			startAuto();
		}
	}, { passive: true });

	startAuto();
})();
</script>
<?php endif; ?>
