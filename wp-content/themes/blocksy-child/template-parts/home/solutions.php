<?php
/**
 * Block 6: Giải pháp theo nhu cầu (2 thẻ lớn + 1 cột 2 thẻ ngang).
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = jvs_get_home_settings();
$s = $settings['solutions'];
$items = $s['items'];
?>
<section class="jvs-section" aria-labelledby="jvs-solutions-heading">
	<div class="jvs-container">
		<div class="jvs-section-head">
			<h2 id="jvs-solutions-heading" class="jvs-section-title"><?php echo esc_html($s['heading']); ?></h2>
			<a class="jvs-link-more" href="<?php echo esc_url(home_url('/giai-phap/')); ?>">Xem tất cả giải pháp
				&rarr;</a>
		</div>

		<div class="jvs-solutions__grid">
			<?php foreach ($items as $card) : ?>
				<a class="jvs-solution-card" href="<?php echo esc_url($card['url']); ?>">
					<div class="jvs-solution-card__img">
						<?php if (!empty($card['image'])): ?>
							<img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['title']); ?>" loading="lazy">
						<?php endif; ?>
					</div>
					<div class="jvs-solution-card__body">
						<h3 class="jvs-solution-card__title"><?php echo esc_html($card['title']); ?></h3>
						<p class="jvs-solution-card__desc"><?php echo esc_html($card['desc']); ?></p>
						<span class="jvs-solution-card__link">Xem giải pháp &rarr;</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>