<?php
/**
 * Block 11: Dải liên hệ nền đỏ.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = jvs_get_home_settings();
$c        = $settings['cta'];
?>
<section class="jvs-cta-banner" aria-label="Liên hệ tư vấn và báo giá">
	<div class="jvs-container">
		<div class="jvs-cta-banner__inner">
			<div>
				<h2 class="jvs-cta-banner__title"><?php echo esc_html($c['title']); ?></h2>
				<p class="jvs-cta-banner__desc"><?php echo esc_html($c['desc']); ?></p>
			</div>
			<div class="jvs-cta-banner__actions">
				<a class="jvs-btn jvs-btn--white" href="<?php echo esc_url($c['btn_url']); ?>">
					<?php echo esc_html($c['btn_text']); ?>
				</a>
				<?php echo do_shortcode('[jvs_cta_hotline]'); ?>
			</div>
		</div>
	</div>
</section>
