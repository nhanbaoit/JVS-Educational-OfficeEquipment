<?php
/**
 * Template for the Projects page (/du-an/) and project detail view (?chi-tiet=<slug>).
 *
 * Reuses shared JVS header, footer, and existing local media assets.
 * Supports category filtering via ?nhom=giao-duc|phong-hop|an-ninh
 * and project detail view via ?chi-tiet=<slug>.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_contact_url  = home_url('/lien-he/');
$jvs_projects_url = home_url('/du-an/');

$jvs_all_projects = jvs_content_cards('projects');
$jvs_featured     = jvs_content_cards('featured');

$jvs_detail_slug    = isset($_GET['chi-tiet']) ? sanitize_title(wp_unslash($_GET['chi-tiet'])) : '';
$jvs_detail_project = null;
if ($jvs_detail_slug !== '') {
	foreach ($jvs_all_projects as $item) {
		if (!empty($item['slug']) && $item['slug'] === $jvs_detail_slug) {
			$jvs_detail_project = $item;
			break;
		}
	}
}

$jvs_active_group = isset($_GET['nhom']) ? sanitize_key(wp_unslash($_GET['nhom'])) : '';
$jvs_valid_groups = array(
	''          => 'Tất cả',
	'giao-duc'  => 'Giáo dục',
	'phong-hop' => 'Phòng họp',
	'an-ninh'   => 'An ninh',
);
if (!array_key_exists($jvs_active_group, $jvs_valid_groups)) {
	$jvs_active_group = '';
}

$jvs_filtered_projects = array_values(array_filter($jvs_all_projects, function ($item) use ($jvs_active_group) {
	return $jvs_active_group === '' || $item['group'] === $jvs_active_group;
}));

get_header();
?>
<div class="jvs-inner-page">
	<?php if ($jvs_detail_project) :
		$jvs_related_list = array_values(array_filter($jvs_all_projects, function ($item) use ($jvs_detail_project) {
			return ($item['slug'] ?? '') !== ($jvs_detail_project['slug'] ?? '');
		}));
		usort($jvs_related_list, function ($a, $b) use ($jvs_detail_project) {
			$a_match = ($a['group'] ?? '') === ($jvs_detail_project['group'] ?? '') ? 0 : 1;
			$b_match = ($b['group'] ?? '') === ($jvs_detail_project['group'] ?? '') ? 0 : 1;
			return $a_match <=> $b_match;
		});
		$jvs_related_list = array_slice($jvs_related_list, 0, 3);
	?>
		<section class="jvs-page-head">
			<div class="jvs-container">
				<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
					<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url($jvs_projects_url); ?>">Dự án</a>
					<span aria-hidden="true">/</span>
					<span class="jvs-breadcrumb-current" aria-current="page"><?php echo esc_html($jvs_detail_project['title']); ?></span>
				</nav>
				<div style="margin-bottom: 10px;">
					<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($jvs_detail_project['badge']); ?></span>
				</div>
				<h1 class="jvs-h1"><?php echo esc_html($jvs_detail_project['title']); ?></h1>
				<p class="jvs-lead"><?php echo esc_html($jvs_detail_project['desc']); ?></p>
			</div>
		</section>

		<section class="jvs-section jvs-bg-white" aria-label="Thông tin chi tiết dự án">
			<div class="jvs-container">
				<article class="jvs-card jvs-card-cream jvs-card-split">
					<div class="jvs-aspect-4-3" style="height: 100%;">
						<img src="<?php echo esc_url($jvs_detail_project['image']); ?>" alt="<?php echo esc_attr($jvs_detail_project['alt']); ?>" class="jvs-img-cover">
					</div>
					<div class="jvs-card-pad-lg" style="display: flex; flex-direction: column; justify-content: center; gap: 14px;">
						<h2 class="jvs-h2">Tổng quan triển khai</h2>
						<?php if (!empty($jvs_detail_project['overview'])) : ?>
							<p class="jvs-muted"><?php echo esc_html($jvs_detail_project['overview']); ?></p>
						<?php endif; ?>
						<ul class="jvs-featured-specs jvs-small">
							<li><strong>Nhóm giải pháp:</strong> <?php echo esc_html($jvs_detail_project['badge']); ?></li>
							<?php if (!empty($jvs_detail_project['scope'])) : ?>
								<li><strong>Phạm vi thực hiện:</strong> <?php echo esc_html($jvs_detail_project['scope']); ?></li>
							<?php endif; ?>
							<?php if (!empty($jvs_detail_project['equipment'])) : ?>
								<li><strong>Thiết bị chính:</strong> <?php echo esc_html($jvs_detail_project['equipment']); ?></li>
							<?php endif; ?>
						</ul>
						<div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 6px;">
							<a href="<?php echo esc_url(add_query_arg('du-an', $jvs_detail_project['slug'], $jvs_contact_url)); ?>" class="jvs-btn jvs-btn-primary">Tư vấn mô hình tương tự</a>
							<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-btn jvs-btn-secondary">&larr; Quay lại danh sách dự án</a>
						</div>
					</div>
				</article>
			</div>
		</section>

		<section class="jvs-section jvs-bg-low" aria-labelledby="jvs-other-projects-heading">
			<div class="jvs-container">
				<div class="jvs-section-row">
					<h2 id="jvs-other-projects-heading" class="jvs-h2">Công trình tiêu biểu khác</h2>
					<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-link">Xem tất cả dự án &rarr;</a>
				</div>
				<div class="jvs-grid-3">
					<?php foreach ($jvs_related_list as $proj) : ?>
						<article class="jvs-card jvs-card--interactive">
							<div class="jvs-aspect-video">
								<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
							</div>
							<div class="jvs-card-pad jvs-card-body-flex">
								<div>
									<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
									<h3 class="jvs-h3" style="margin-top: 8px;"><?php echo esc_html($proj['title']); ?></h3>
									<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($proj['desc']); ?></p>
								</div>
								<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-link">Xem dự án &rarr;</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php else : ?>
		<section class="jvs-page-head">
			<div class="jvs-container">
				<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
					<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
					<span aria-hidden="true">/</span>
					<span class="jvs-breadcrumb-current" aria-current="page">Dự án</span>
				</nav>
				<h1 class="jvs-h1">Dự án và công trình tiêu biểu</h1>
				<p class="jvs-lead">Các công trình giáo dục, phòng họp doanh nghiệp và hệ thống an ninh do JVS cung cấp thiết bị và triển khai đồng bộ.</p>
			</div>
		</section>

		<section class="jvs-section jvs-bg-white" aria-label="Công trình tiêu biểu">
			<div class="jvs-container">
				<?php foreach ($jvs_featured as $featured) : ?>
				<article class="jvs-card jvs-card-cream jvs-card-split">
					<div class="jvs-aspect-4-3" style="height: 100%;">
						<img src="<?php echo esc_url($featured['image']); ?>" alt="Công trình tiêu biểu Giảng đường Đại học" class="jvs-img-cover">
					</div>
					<div class="jvs-card-pad-lg" style="display: flex; flex-direction: column; justify-content: center; gap: 14px;">
						<div class="jvs-featured-badges">
							<span class="jvs-badge jvs-badge-success">Công trình tiêu biểu</span>
							<span class="jvs-badge jvs-badge-neutral">Giáo dục</span>
						</div>
						<h2 class="jvs-h2"><?php echo esc_html($featured['title']); ?></h2>
						<p class="jvs-muted"><?php echo esc_html($featured['desc']); ?></p>
						<ul class="jvs-featured-specs jvs-small">
							<li><strong>Hạng mục:</strong> Màn hình tương tác 75&quot;–86&quot; &amp; máy chiếu laser</li>
							<li><strong>Phạm vi:</strong> Khảo sát, cung cấp thiết bị và lắp đặt đồng bộ</li>
						</ul>
						<div style="margin-top: 4px;">
							<a href="<?php echo esc_url($featured['url']); ?>" class="jvs-btn jvs-btn-primary">Trao đổi về mô hình tương tự</a>
						</div>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</section>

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

				<div class="jvs-grid-3">
					<?php foreach ($jvs_filtered_projects as $proj) : ?>
						<article class="jvs-card jvs-card--interactive">
							<div class="jvs-aspect-video">
								<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
							</div>
							<div class="jvs-card-pad jvs-card-body-flex">
								<div>
									<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
									<h3 class="jvs-h3" style="margin-top: 8px;"><?php echo esc_html($proj['title']); ?></h3>
									<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($proj['desc']); ?></p>
								</div>
								<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-link">Xem dự án &rarr;</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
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
