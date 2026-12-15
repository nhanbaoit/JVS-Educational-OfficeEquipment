<?php
/**
 * Front page template for Blocksy Child (JVS B2B Homepage).
 * Renders modular template parts editable via WP Admin -> JVS Trang chủ
 * combined with live WooCommerce & WordPress data shortcodes.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>
<div class="jvs-home jvs-home--catalog-v2">
	<?php
	$has_custom_blocks = false;
	if (have_posts()) {
		the_post();
		$raw_content = trim((string) get_the_content());
		if ($raw_content !== '') {
			$has_custom_blocks = true;
			the_content();
		}
	}

	if (!$has_custom_blocks) {
		get_template_part('template-parts/home/hero-bento');
		echo do_shortcode('[jvs_home_categories]');
		echo do_shortcode('[jvs_home_products]');
		get_template_part('template-parts/home/solutions');
		echo do_shortcode('[jvs_home_projects]');
		echo do_shortcode('[jvs_home_news]');
		echo do_shortcode('[jvs_home_brands]');
		get_template_part('template-parts/home/cta-banner');
	}
	?>
</div>
<?php
get_footer();
