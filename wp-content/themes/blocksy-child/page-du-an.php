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
				<p class="jvs-lead">Các công trình giáo dục, phòng họp doanh nghiệp và hệ thống an ninh do JVS cung cấp thiết bị và triển khai đồng bộ.</p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ($jvs_current_project) : ?>
		<?php include get_stylesheet_directory() . '/template-parts/projects/detail.php'; ?>
	<?php else : ?>
		<section class="jvs-section jvs-bg-low" aria-label="Danh sách công trình đã nghiệm thu">
			<div class="jvs-container">
				<div class="jvs-toolbar">
					<div class="jvs-filter-pills" role="navigation" aria-label="Lọc dự án theo nhóm giải pháp">
						<?php foreach ($jvs_valid_groups as $slug => $label) :
							$url       = $slug === '' ? $jvs_projects_url : add_query_arg('nhom', $slug, $jvs_projects_url);
							$btn_class = $jvs_active_group === $slug ? 'jvs-btn jvs-btn-primary jvs-btn-filter' : 'jvs-btn jvs-btn-secondary jvs-btn-filter';
						?>
							<a href="<?php echo esc_url($url); ?>" class="<?php echo esc_attr($btn_class); ?>"<?php echo $jvs_active_group === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html($label); ?></a>
						<?php endforeach; ?>
					</div>
					<span class="jvs-small">Hiển thị <?php echo esc_html(count($jvs_filtered_projects)); ?> công trình đã nghiệm thu</span>
				</div>

				<?php if (!empty($jvs_filtered_projects)) : ?>
					<div class="jvs-grid-3">
						<?php foreach ($jvs_filtered_projects as $proj) : ?>
							<article class="jvs-card jvs-card--interactive">
								<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-aspect-video">
									<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
								</a>
								<div class="jvs-card-pad jvs-card-body-flex">
									<div>
										<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
										<h2 class="jvs-h3" style="margin-top: 8px;">
											<a href="<?php echo esc_url($proj['url']); ?>"><?php echo esc_html($proj['title']); ?></a>
										</h2>
										<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($proj['desc']); ?></p>
									</div>
									<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-link">Xem dự án &rarr;</a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="jvs-card jvs-card-pad-lg">
						<p class="jvs-small">Chưa có dự án nào trong nhóm này.</p>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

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
