<?php
/**
 * Template for the Solutions page (/giai-phap/).
 *
 * Renders Gutenberg dynamic blocks (WP Admin -> Pages -> Giải pháp)
 * with safe fallback to the 4 default modular shortcodes when empty.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>
<div class="jvs-inner-page">
	<section class="jvs-page-head">
		<div class="jvs-container">
			<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span class="jvs-breadcrumb-current" aria-current="page">Giải pháp</span>
			</nav>
			<h1 class="jvs-h1"><?php echo esc_html(get_the_title() ?: 'Giải pháp công nghệ theo nhu cầu'); ?></h1>
		</div>
	</section>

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
		echo do_shortcode('[jvs_solutions_list]');
		echo do_shortcode('[jvs_solutions_process]');
		echo do_shortcode('[jvs_solutions_related_projects]');
		echo do_shortcode('[jvs_solutions_consult_form]');
	}
	?>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
