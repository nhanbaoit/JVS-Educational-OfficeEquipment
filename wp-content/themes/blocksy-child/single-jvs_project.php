<?php
/**
 * Single Project template for `jvs_project` Custom Post Type.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_contact_url     = home_url('/lien-he/');
$jvs_projects_url    = home_url('/du-an/');
$jvs_current_project = jvs_format_project_item(get_post());

get_header();
?>
<div class="jvs-inner-page">
	<section class="jvs-page-head">
		<div class="jvs-container">
			<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url($jvs_projects_url); ?>">Dự án</a>
				<span aria-hidden="true">/</span>
				<span class="jvs-breadcrumb-current" aria-current="page"><?php echo esc_html($jvs_current_project['title']); ?></span>
			</nav>

			<div class="jvs-featured-badges" style="margin-bottom: 10px;">
				<span class="jvs-badge jvs-badge-success">Công trình đã nghiệm thu</span>
				<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($jvs_current_project['badge']); ?></span>
			</div>
			<h1 class="jvs-h1"><?php echo esc_html($jvs_current_project['title']); ?></h1>
			<?php if ($jvs_current_project['summary'] !== '') : ?>
				<p class="jvs-lead"><?php echo esc_html($jvs_current_project['summary']); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php include get_stylesheet_directory() . '/template-parts/projects/detail.php'; ?>

	<section class="jvs-cta-band">
		<div class="jvs-container jvs-cta-inner">
			<div>
				<h2 class="jvs-h2" style="color: #FFFFFF;">Trao đổi về dự án của bạn</h2>
				<p style="color: rgba(255,255,255,0.9); margin-top: 4px;">Gửi thông tin mặt bằng hoặc danh mục thiết bị dự kiến để JVS tư vấn phương án phù hợp.</p>
			</div>
			<div class="jvs-cta-actions">
				<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-white">Gửi yêu cầu dự án</a>
			</div>
		</div>
	</section>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
