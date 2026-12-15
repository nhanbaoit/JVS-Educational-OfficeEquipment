<?php
/**
 * Template for the Projects page (/du-an/).
 *
 * Queries latest `jvs_project` posts managed in wp-admin ("Dự án").
 * Supports category filtering via ?nhom=<term-slug>
 * and legacy project detail view via ?du-an=<slug> alongside /du-an-chi-tiet/<slug>/.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_contact_url  = home_url('/lien-he/');
$jvs_projects_url = home_url('/du-an/');

$jvs_valid_groups = jvs_get_project_filter_groups();
$jvs_active_group = isset($_GET['nhom']) ? sanitize_key(wp_unslash($_GET['nhom'])) : '';
if (!array_key_exists($jvs_active_group, $jvs_valid_groups)) {
	$jvs_active_group = '';
}

$jvs_project_slug    = isset($_GET['du-an']) ? sanitize_key(wp_unslash($_GET['du-an'])) : '';
$jvs_current_project = $jvs_project_slug !== '' ? jvs_get_project_by_slug($jvs_project_slug) : null;

$jvs_filtered_projects = $jvs_current_project ? array() : jvs_get_projects(array(
	'group'          => $jvs_active_group,
	'posts_per_page' => -1,
));

get_header();
?>
<div class="jvs-inner-page">
	<section class="jvs-page-head">
		<div class="jvs-container">
			<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<?php if ($jvs_current_project) : ?>
					<a href="<?php echo esc_url($jvs_projects_url); ?>">Dự án</a>
					<span aria-hidden="true">/</span>
					<span class="jvs-breadcrumb-current" aria-current="page"><?php echo esc_html($jvs_current_project['title']); ?></span>
				<?php else : ?>
					<span class="jvs-breadcrumb-current" aria-current="page">Dự án</span>
				<?php endif; ?>
			</nav>

			<?php if ($jvs_current_project) : ?>
				<div class="jvs-featured-badges" style="margin-bottom: 10px;">
					<span class="jvs-badge jvs-badge-success">Công trình đã nghiệm thu</span>
					<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($jvs_current_project['badge']); ?></span>
				</div>
				<h1 class="jvs-h1"><?php echo esc_html($jvs_current_project['title']); ?></h1>
				<?php if ($jvs_current_project['summary'] !== '') : ?>
					<p class="jvs-lead"><?php echo esc_html($jvs_current_project['summary']); ?></p>
				<?php endif; ?>
			<?php else : ?>
				<h1 class="jvs-h1">Dự án và công trình tiêu biểu</h1>
			<?php endif; ?>
		</div>
	</section>

	<?php if ($jvs_current_project) : ?>
		<?php include get_stylesheet_directory() . '/template-parts/projects/detail.php'; ?>
		<?php echo do_shortcode('[jvs_inner_cta_band]'); ?>
	<?php else : ?>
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
			echo do_shortcode('[jvs_projects_archive]');
			echo do_shortcode('[jvs_inner_cta_band]');
		}
		?>
	<?php endif; ?>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
