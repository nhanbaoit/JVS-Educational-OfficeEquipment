<?php
/**
 * Block 2: Banner Bento (1 lớn + 2 nhỏ).
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = jvs_get_home_settings();
$h        = $settings['hero'];
?>
<section class="jvs-hero" aria-label="Giới thiệu JVS">
	<div class="jvs-container">
		<div class="jvs-hero__bento">
			<div class="jvs-hero__main">
				<div class="jvs-hero__content">
					<h1 class="jvs-hero__title"><?php echo esc_html($h['title']); ?></h1>
					<p class="jvs-hero__desc"><?php echo esc_html($h['desc']); ?></p>
					<a class="jvs-btn jvs-btn--primary" href="<?php echo esc_url($h['btn_url']); ?>">
						<?php echo esc_html($h['btn_text']); ?>
					</a>
				</div>
				<div class="jvs-hero__media">
					<?php if (!empty($h['image'])) : ?>
						<img src="<?php echo esc_url($h['image']); ?>" alt="<?php echo esc_attr($h['title']); ?>">
					<?php endif; ?>
				</div>
			</div>

			<div class="jvs-hero__side">
				<a class="jvs-hero__side-card" href="<?php echo esc_url($h['side1_url']); ?>">
					<div>
						<h2 class="jvs-hero__side-title"><?php echo esc_html($h['side1_title']); ?></h2>
						<span class="jvs-hero__side-link">Xem giải pháp &rarr;</span>
					</div>
					<div class="jvs-hero__side-img">
						<?php if (!empty($h['side1_image'])) : ?>
							<img src="<?php echo esc_url($h['side1_image']); ?>" alt="<?php echo esc_attr($h['side1_title']); ?>">
						<?php endif; ?>
					</div>
				</a>

				<a class="jvs-hero__side-card" href="<?php echo esc_url($h['side2_url']); ?>">
					<div>
						<h2 class="jvs-hero__side-title"><?php echo esc_html($h['side2_title']); ?></h2>
						<span class="jvs-hero__side-link">Xem giải pháp &rarr;</span>
					</div>
					<div class="jvs-hero__side-img">
						<?php if (!empty($h['side2_image'])) : ?>
							<img src="<?php echo esc_url($h['side2_image']); ?>" alt="<?php echo esc_attr($h['side2_title']); ?>">
						<?php endif; ?>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>
