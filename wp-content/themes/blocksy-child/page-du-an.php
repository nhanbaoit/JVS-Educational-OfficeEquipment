<?php
/**
 * Template for the Projects page (/du-an/).
 *
 * Reuses shared JVS header, footer, and existing local media assets.
 * Supports category filtering via ?nhom=giao-duc|phong-hop|an-ninh.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_uploads_url  = content_url('/uploads/2026/12');
$jvs_contact_url  = home_url('/lien-he/');
$jvs_projects_url = home_url('/du-an/');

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

$jvs_all_projects = array(
	array(
		'group' => 'giao-duc',
		'badge' => 'Giáo dục',
		'title' => 'Khối phòng học tương tác Trường Tiểu học Hoàng Văn Thụ',
		'desc'  => 'Hạng mục: Màn hình tương tác & phần mềm giảng dạy đồng bộ.',
		'image' => $jvs_uploads_url . '/jvs-du-an-tieu-hoc-hoang-van-thu.jpg',
		'alt'   => 'Khối phòng học tương tác Trường Tiểu học Hoàng Văn Thụ',
	),
	array(
		'group' => 'phong-hop',
		'badge' => 'Phòng họp',
		'title' => 'Phòng họp điều hành & văn phòng số Chubb Việt Nam',
		'desc'  => 'Hạng mục: Họp trực tuyến 4K, hiển thị lớn và trình chiếu không dây.',
		'image' => $jvs_uploads_url . '/jvs-du-an-chubb-viet-nam.jpg',
		'alt'   => 'Phòng họp điều hành Chubb Việt Nam',
	),
	array(
		'group' => 'giao-duc',
		'badge' => 'Giáo dục',
		'title' => 'Hệ thống màn hình & máy chiếu Đại học Y Dược',
		'desc'  => 'Hạng mục: Máy chiếu laser gần, bảng tương tác và hạ tầng âm thanh.',
		'image' => $jvs_uploads_url . '/jvs-du-an-truong-hoc-eiki-86.jpg',
		'alt'   => 'Hệ thống màn hình và máy chiếu Đại học Y Dược',
	),
	array(
		'group' => 'phong-hop',
		'badge' => 'Phòng họp',
		'title' => 'Hệ thống in ấn & văn phòng số doanh nghiệp',
		'desc'  => 'Hạng mục: Thiết bị đa chức năng Ricoh IM Series và quản lý tài liệu.',
		'image' => $jvs_uploads_url . '/ricoh-im-series-van-phong-so.webp',
		'alt'   => 'Hệ thống in ấn và văn phòng số doanh nghiệp',
	),
	array(
		'group' => 'an-ninh',
		'badge' => 'An ninh',
		'title' => 'Hệ thống camera giám sát khuôn viên & tòa nhà',
		'desc'  => 'Hạng mục: Camera IP tập trung và kiểm soát ra vào tòa nhà.',
		'image' => $jvs_uploads_url . '/camera-grundig-dome.png',
		'alt'   => 'Hệ thống camera giám sát khuôn viên và tòa nhà',
	),
	array(
		'group' => 'phong-hop',
		'badge' => 'Phòng họp',
		'title' => 'Trung tâm số hóa hồ sơ & lưu trữ hành chính',
		'desc'  => 'Hạng mục: Máy scan tốc độ cao và phần mềm số hóa hồ sơ.',
		'image' => $jvs_uploads_url . '/ricoh-so-hoa-ho-so-hanh-chinh.webp',
		'alt'   => 'Trung tâm số hóa hồ sơ và lưu trữ hành chính',
	),
);

$jvs_filtered_projects = array_values(array_filter($jvs_all_projects, function ($item) use ($jvs_active_group) {
	return $jvs_active_group === '' || $item['group'] === $jvs_active_group;
}));

get_header();
?>
<div class="jvs-inner-page">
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
			<article class="jvs-card jvs-card-cream jvs-card-split">
				<div class="jvs-aspect-4-3" style="height: 100%;">
					<img src="<?php echo esc_url($jvs_uploads_url . '/jvs-du-an-truong-hoc-eiki-86.jpg'); ?>" alt="Công trình tiêu biểu Giảng đường Đại học" class="jvs-img-cover">
				</div>
				<div class="jvs-card-pad-lg" style="display: flex; flex-direction: column; justify-content: center; gap: 14px;">
					<div class="jvs-featured-badges">
						<span class="jvs-badge jvs-badge-success">Công trình tiêu biểu</span>
						<span class="jvs-badge jvs-badge-neutral">Giáo dục</span>
					</div>
					<h2 class="jvs-h2">Hệ thống giảng đường thông minh &amp; màn hình tương tác</h2>
					<p class="jvs-muted">Triển khai đồng bộ màn hình tương tác cỡ lớn, máy chiếu laser độ sáng cao và hệ thống âm thanh hội trường cho khối giảng đường đa năng.</p>
					<ul class="jvs-featured-specs jvs-small">
						<li><strong>Hạng mục:</strong> Màn hình tương tác 75&quot;–86&quot; &amp; máy chiếu laser</li>
						<li><strong>Phạm vi:</strong> Khảo sát, cung cấp thiết bị và lắp đặt đồng bộ</li>
					</ul>
					<div style="margin-top: 4px;">
						<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-primary">Trao đổi về mô hình tương tự</a>
					</div>
				</div>
			</article>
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
							<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-link">Xem dự án &rarr;</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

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
