<?php
/**
 * Block 11: Dải liên hệ nền đỏ.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings     = jvs_get_home_settings();
$c            = $settings['cta'];
$args         = isset($args) && is_array($args) ? $args : array();
$cta_title    = !empty($args['title']) ? (string) $args['title'] : ($c['title'] ?? '');
$cta_desc     = !empty($args['desc']) ? (string) $args['desc'] : ($c['desc'] ?? '');
$cta_btn_text = !empty($args['btn_text']) ? (string) $args['btn_text'] : ($c['btn_text'] ?? '');
$cta_btn_url  = !empty($args['btn_url']) ? (string) $args['btn_url'] : ($c['btn_url'] ?? '');
$show_hotline = !array_key_exists('show_hotline', $args) || (bool) $args['show_hotline'];
?>
<section class="jvs-cta-banner" aria-label="Liên hệ tư vấn và báo giá">
	<div class="jvs-container">
		<div class="jvs-cta-banner__inner">
			<div>
				<h2 class="jvs-cta-banner__title"><?php echo esc_html($cta_title); ?></h2>
				<p class="jvs-cta-banner__desc"><?php echo esc_html($cta_desc); ?></p>
			</div>
			<div class="jvs-cta-banner__actions">
				<a class="jvs-btn jvs-btn--white" href="<?php echo esc_url($cta_btn_url); ?>">
					<?php echo esc_html($cta_btn_text); ?>
				</a>
				<?php if ($show_hotline) : ?>
					<?php echo do_shortcode('[jvs_cta_hotline]'); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
