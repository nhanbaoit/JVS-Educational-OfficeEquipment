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
	<div class="jvs-hero__bento">
		<div class="jvs-hero__main">
			<?php if (!empty($h['image'])) : ?>
				<div class="jvs-hero__bg" aria-hidden="true">
					<img src="<?php echo esc_url($h['image']); ?>" alt="">
				</div>
			<?php endif; ?>
			<div class="jvs-container jvs-hero__inner">
				<div class="jvs-hero__content">
					<h1 class="jvs-hero__title"><?php echo esc_html($h['title']); ?></h1>
					<p class="jvs-hero__desc"><?php echo esc_html($h['desc']); ?></p>
					<a class="jvs-btn jvs-btn--primary" href="<?php echo esc_url($h['btn_url']); ?>">
						<?php echo esc_html($h['btn_text']); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
