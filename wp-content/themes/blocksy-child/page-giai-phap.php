<?php
/**
 * Template for the Solutions page (/giai-phap/).
 *
 * Reuses shared JVS header, footer, and existing jvs_get_home_settings() data.
 * Layout and sections follow the approved /giai-phap/ desktop mockup.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_settings    = function_exists('jvs_get_home_settings') ? jvs_get_home_settings() : array();
$jvs_uploads_url = content_url('/uploads/2026/12');
$jvs_contact_url = home_url('/lien-he/');
$jvs_projects_url = home_url('/du-an/');

$jvs_sol_items = $jvs_settings['solutions']['items'] ?? array();

$jvs_solutions = array(
	array(
		'title' => $jvs_sol_items[0]['title'] ?? 'Giáo dục',
		'desc'  => 'Trang bị màn hình tương tác, máy chiếu laser và phòng Lab STEM cho trường phổ thông và đại học. Hỗ trợ dạy học trực quan và quản lý lớp học đồng bộ.',
		'image' => !empty($jvs_sol_items[0]['image']) ? $jvs_sol_items[0]['image'] : $jvs_uploads_url . '/jvs-du-an-tieu-hoc-hoang-van-thu.jpg',
		'alt'   => 'Giải pháp Giáo dục',
		'url'   => add_query_arg('giai-phap', 'giao-duc', $jvs_contact_url),
	),
	array(
		'title' => $jvs_sol_items[1]['title'] ?? 'Phòng họp',
		'desc'  => 'Tích hợp màn hình hiển thị lớn, hệ thống họp trực tuyến và trình chiếu không dây. Đáp ứng phòng họp điều hành và hội trường đa điểm cầu.',
		'image' => !empty($jvs_sol_items[1]['image']) ? $jvs_sol_items[1]['image'] : $jvs_uploads_url . '/ricoh-im-series-van-phong-so.webp',
		'alt'   => 'Giải pháp Phòng họp',
		'url'   => add_query_arg('giai-phap', 'phong-hop', $jvs_contact_url),
	),
	array(
		'title' => $jvs_sol_items[2]['title'] ?? 'Số hóa tài liệu',
		'desc'  => 'Máy scan tốc độ cao kết hợp phần mềm nhận dạng văn bản và lưu trữ tập trung.',
		'image' => !empty($jvs_sol_items[2]['image']) ? $jvs_sol_items[2]['image'] : $jvs_uploads_url . '/ricoh-so-hoa-ho-so-hanh-chinh.webp',
		'alt'   => 'Số hóa tài liệu',
		'url'   => add_query_arg('giai-phap', 'so-hoa-tai-lieu', $jvs_contact_url),
	),
	array(
		'title' => $jvs_sol_items[3]['title'] ?? 'Camera giám sát',
		'desc'  => 'Hệ thống camera an ninh và kiểm soát ra vào cho khuôn viên trường học, văn phòng.',
		'image' => !empty($jvs_sol_items[3]['image']) ? $jvs_sol_items[3]['image'] : $jvs_uploads_url . '/camera-grundig-dome.png',
		'alt'   => 'Camera giám sát',
		'url'   => add_query_arg('giai-phap', 'camera-giam-sat', $jvs_contact_url),
	),
);

$jvs_proj_items = $jvs_settings['projects']['items'] ?? array();

$jvs_related_projects = array(
	array(
		'badge' => 'Giáo dục',
		'title' => $jvs_proj_items[0]['title'] ?? 'Hệ sinh thái phòng học & giảng đường thông minh',
		'image' => !empty($jvs_proj_items[0]['image']) ? $jvs_proj_items[0]['image'] : $jvs_uploads_url . '/jvs-du-an-truong-hoc-eiki-86.jpg',
		'alt'   => 'Dự án Giáo dục',
		'url'   => add_query_arg('nhom', 'giao-duc', $jvs_projects_url),
	),
	array(
		'badge' => 'Phòng họp',
		'title' => $jvs_proj_items[1]['title'] ?? 'Triển khai thiết bị in ấn & văn phòng số doanh nghiệp',
		'image' => !empty($jvs_proj_items[1]['image']) ? $jvs_proj_items[1]['image'] : $jvs_uploads_url . '/jvs-du-an-chubb-viet-nam.jpg',
		'alt'   => 'Dự án Phòng họp',
		'url'   => add_query_arg('nhom', 'phong-hop', $jvs_projects_url),
	),
	array(
		'badge' => 'Giáo dục',
		'title' => 'Phòng học tương tác thông minh & Lab STEM',
		'image' => $jvs_uploads_url . '/jvs-du-an-tieu-hoc-hoang-van-thu.jpg',
		'alt'   => 'Dự án Phòng học tương tác STEM',
		'url'   => add_query_arg('nhom', 'giao-duc', $jvs_projects_url),
	),
);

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
			<h1 class="jvs-h1">Giải pháp công nghệ theo nhu cầu</h1>
			<p class="jvs-lead">Lựa chọn mô hình triển khai phù hợp cho trường học, phòng họp doanh nghiệp, lưu trữ số và an ninh tòa nhà.</p>
		</div>
	</section>

	<section class="jvs-section jvs-bg-white" aria-label="Các nhóm giải pháp">
		<div class="jvs-container">
			<div class="jvs-bento-2-2">
				<?php for ($i = 0; $i < 2; $i++) :
					$sol = $jvs_solutions[$i];
				?>
					<article class="jvs-card jvs-card-low jvs-card--interactive">
						<div class="jvs-aspect-4-3">
							<img src="<?php echo esc_url($sol['image']); ?>" alt="<?php echo esc_attr($sol['alt']); ?>" class="jvs-img-cover">
						</div>
						<div class="jvs-card-pad-lg jvs-card-body-flex">
							<div style="display: flex; flex-direction: column; gap: 8px;">
								<h2 class="jvs-h2"><?php echo esc_html($sol['title']); ?></h2>
								<p class="jvs-muted"><?php echo esc_html($sol['desc']); ?></p>
							</div>
							<a href="<?php echo esc_url($sol['url']); ?>" class="jvs-link">Xem giải pháp &rarr;</a>
						</div>
					</article>
				<?php endfor; ?>

				<div class="jvs-bento-stack">
					<?php for ($i = 2; $i < 4; $i++) :
						$sol = $jvs_solutions[$i];
					?>
						<article class="jvs-card jvs-card-low jvs-card-horiz jvs-card--interactive">
							<div class="jvs-horiz-media">
								<img src="<?php echo esc_url($sol['image']); ?>" alt="<?php echo esc_attr($sol['alt']); ?>" class="jvs-img-cover">
							</div>
							<div class="jvs-card-pad jvs-card-body-flex">
								<div>
									<h2 class="jvs-h3"><?php echo esc_html($sol['title']); ?></h2>
									<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($sol['desc']); ?></p>
								</div>
								<a href="<?php echo esc_url($sol['url']); ?>" class="jvs-link">Xem giải pháp &rarr;</a>
							</div>
						</article>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="jvs-section jvs-bg-low" aria-labelledby="jvs-related-projects-heading">
		<div class="jvs-container">
			<div class="jvs-section-row">
				<h2 id="jvs-related-projects-heading" class="jvs-h2">Công trình liên quan</h2>
				<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-link">Xem tất cả dự án &rarr;</a>
			</div>

			<div class="jvs-grid-3">
				<?php foreach ($jvs_related_projects as $proj) : ?>
					<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-card">
						<div class="jvs-aspect-video">
							<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
						</div>
						<div class="jvs-card-pad">
							<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
							<h3 class="jvs-h3" style="margin-top: 8px;"><?php echo esc_html($proj['title']); ?></h3>
						</div>
					</a>
				<?php endforeach; ?>
			</div>

			<div class="jvs-card jvs-card-cream jvs-card-pad-lg jvs-cta-inline">
				<div>
					<h2 class="jvs-h2">Cần đề xuất cấu hình thiết bị theo mặt bằng thực tế?</h2>
					<p class="jvs-muted" style="margin-top: 4px;">Kỹ sư giải pháp JVS sẽ tư vấn phương án tối ưu chi phí và khả năng mở rộng.</p>
				</div>
				<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-primary">Tư vấn cấu hình</a>
			</div>
		</div>
	</section>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
