<?php
/**
 * Template for the Projects page (/du-an/).
 *
 * Reuses shared JVS header, footer, and existing local media assets.
 * Supports category filtering via ?nhom=giao-duc|phong-hop|an-ninh
 * and project detail view via ?du-an=<slug>.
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
		'slug'       => 'khoi-phong-hoc-tuong-tac-hoang-van-thu',
		'group'      => 'giao-duc',
		'badge'      => 'Giáo dục',
		'title'      => 'Khối phòng học tương tác Trường Tiểu học Hoàng Văn Thụ',
		'desc'       => 'Hạng mục: Màn hình tương tác & phần mềm giảng dạy đồng bộ.',
		'image'      => $jvs_uploads_url . '/Ricoh-A7510.jpg',
		'alt'        => 'Khối phòng học tương tác Trường Tiểu học Hoàng Văn Thụ',
		'client'     => 'Trường Tiểu học Hoàng Văn Thụ',
		'location'   => 'TP. Hồ Chí Minh',
		'scope'      => 'Khảo sát, cung cấp thiết bị, lắp đặt đồng bộ và tập huấn giáo viên',
		'devices'    => 'Màn hình tương tác thông minh 75", bảng trượt kết hợp, phần mềm bài giảng số',
		'summary'    => 'Triển khai hệ thống phòng học tương tác hiện đại giúp giáo viên trình chiếu trực quan, tương tác đa điểm và nâng cao hiệu quả tiếp thu của học sinh tiểu học.',
		'highlights' => array(
			'Đồng bộ màn hình tương tác độ phân giải 4K chống chói bảo vệ thị lực học sinh.',
			'Tích hợp khung bảng trượt thông minh tối ưu không gian bảng viết truyền thống và màn hình số.',
			'Đào tạo chuyển giao quy trình vận hành và bảo trì định kỳ cho đội ngũ nhà trường.',
		),
	),
	array(
		'slug'       => 'phong-hop-dieu-hanh-chubb-viet-nam',
		'group'      => 'phong-hop',
		'badge'      => 'Phòng họp',
		'title'      => 'Phòng họp điều hành & văn phòng số Chubb Việt Nam',
		'desc'       => 'Hạng mục: Họp trực tuyến 4K, hiển thị lớn và trình chiếu không dây.',
		'image'      => $jvs_uploads_url . '/ricoh-he-sinh-thai-van-phong-thong-minh.webp',
		'alt'        => 'Phòng họp điều hành Chubb Việt Nam',
		'client'     => 'Chubb Việt Nam',
		'location'   => 'TP. Hồ Chí Minh',
		'scope'      => 'Tư vấn giải pháp AV, cung cấp thiết bị và tích hợp phòng họp trực tuyến',
		'devices'    => 'Màn hình hiển thị chuyên dụng, hệ thống camera hội nghị 4K, thiết bị trình chiếu không dây',
		'summary'    => 'Xây dựng không gian phòng họp điều hành chuẩn doanh nghiệp đa quốc gia với khả năng kết nối họp trực tuyến ổn định, chia sẻ nội dung tức thì và vận hành đơn giản.',
		'highlights' => array(
			'Trình chiếu không dây đa nền tảng, rút ngắn thời gian chuẩn bị trước mỗi cuộc họp.',
			'Hệ thống âm thanh và camera tự động lấy nét người phát biểu cho trải nghiệm họp từ xa rõ nét.',
			'Thi công giấu cáp gọn gàng, đảm bảo thẩm mỹ cao cho phòng họp ban điều hành.',
		),
	),
	array(
		'slug'       => 'he-thong-man-hinh-may-chieu-dai-hoc-y-duoc',
		'group'      => 'giao-duc',
		'badge'      => 'Giáo dục',
		'title'      => 'Hệ thống màn hình & máy chiếu Đại học Y Dược',
		'desc'       => 'Hạng mục: Máy chiếu laser gần, bảng tương tác và hạ tầng âm thanh.',
		'image'      => $jvs_uploads_url . '/san-pham-Eiki-110-inch.png',
		'alt'        => 'Hệ thống màn hình và máy chiếu Đại học Y Dược',
		'client'     => 'Đại học Y Dược',
		'location'   => 'TP. Hồ Chí Minh',
		'scope'      => 'Cung cấp, lắp đặt thiết bị trình chiếu giảng đường và cân chỉnh âm thanh',
		'devices'    => 'Máy chiếu laser EIKI cường độ sáng cao, màn hình cỡ lớn, hệ thống âm thanh giảng đường',
		'summary'    => 'Nâng cấp hạ tầng trình chiếu tại các giảng đường lớn, đáp ứng nhu cầu hiển thị hình ảnh y khoa chi tiết và âm thanh đồng đều trong không gian đông sinh viên.',
		'highlights' => array(
			'Nguồn sáng laser tuổi thọ cao, vận hành bền bỉ liên tục suốt nhiều ca giảng dạy.',
			'Hình ảnh sắc nét ngay cả trong điều kiện giảng đường mở đèn chiếu sáng.',
			'Dịch vụ hậu mãi, bảo hành chính hãng và hỗ trợ kỹ thuật nhanh chóng từ JVS.',
		),
	),
	array(
		'slug'       => 'he-thong-in-an-van-phong-so-doanh-nghiep',
		'group'      => 'phong-hop',
		'badge'      => 'Phòng họp',
		'title'      => 'Hệ thống in ấn & văn phòng số doanh nghiệp',
		'desc'       => 'Hạng mục: Thiết bị đa chức năng Ricoh IM Series và quản lý tài liệu.',
		'image'      => $jvs_uploads_url . '/ricoh-im-series-van-phong-so.webp',
		'alt'        => 'Hệ thống in ấn và văn phòng số doanh nghiệp',
		'client'     => 'Khối doanh nghiệp & tập đoàn',
		'location'   => 'Toàn quốc',
		'scope'      => 'Tư vấn tối ưu TCO, cung cấp máy đa chức năng và phần mềm kiểm soát in ấn',
		'devices'    => 'Máy photocopy đa chức năng Ricoh IM Series, giải pháp xác thực người dùng & quản lý tài liệu',
		'summary'    => 'Chuẩn hóa quy trình in ấn, sao chụp và số hóa tài liệu tập trung giúp doanh nghiệp kiểm soát chi phí vận hành và tăng cường bảo mật thông tin nội bộ.',
		'highlights' => array(
			'Phân quyền in ấn theo thẻ từ/mã PIN, hạn chế thất thoát tài liệu bảo mật.',
			'Tự động đồng bộ hóa file scan về thư mục lưu trữ dùng chung của từng phòng ban.',
			'Theo dõi định mức vật tư và bảo trì chủ động giúp thiết bị luôn sẵn sàng.',
		),
	),
	array(
		'slug'       => 'he-thong-camera-giam-sat-khuon-vien-toa-nha',
		'group'      => 'an-ninh',
		'badge'      => 'An ninh',
		'title'      => 'Hệ thống camera giám sát khuôn viên & tòa nhà',
		'desc'       => 'Hạng mục: Camera IP tập trung và kiểm soát ra vào tòa nhà.',
		'image'      => $jvs_uploads_url . '/camera-grundig-dome.png',
		'alt'        => 'Hệ thống camera giám sát khuôn viên và tòa nhà',
		'client'     => 'Khuôn viên trường học & tòa nhà văn phòng',
		'location'   => 'TP. Hồ Chí Minh & các tỉnh lân cận',
		'scope'      => 'Khảo sát điểm mù, thiết kế hạ tầng mạng PoE và lắp đặt trung tâm giám sát',
		'devices'    => 'Camera IP Grundig, Switch PoE công nghiệp, đầu ghi NVR lưu trữ tập trung',
		'summary'    => 'Triển khai hệ thống giám sát an ninh 24/7 với hình ảnh rõ nét ngày đêm, kết hợp quản lý tập trung giúp ban quản lý chủ động kiểm soát toàn bộ khuôn viên.',
		'highlights' => array(
			'Bao phủ toàn diện cổng ra vào, hành lang, bãi xe và các khu vực trọng yếu.',
			'Hạ tầng Switch PoE ổn định, dễ dàng mở rộng thêm camera khi tăng quy mô.',
			'Cảnh báo thông minh và truy xuất dữ liệu ghi hình nhanh theo mốc thời gian.',
		),
	),
	array(
		'slug'       => 'trung-tam-so-hoa-ho-so-luu-tru-hanh-chinh',
		'group'      => 'phong-hop',
		'badge'      => 'Phòng họp',
		'title'      => 'Trung tâm số hóa hồ sơ & lưu trữ hành chính',
		'desc'       => 'Hạng mục: Máy scan tốc độ cao và phần mềm số hóa hồ sơ.',
		'image'      => $jvs_uploads_url . '/ricoh-so-hoa-ho-so-hanh-chinh.webp',
		'alt'        => 'Trung tâm số hóa hồ sơ và lưu trữ hành chính',
		'client'     => 'Cơ quan hành chính & đơn vị lưu trữ',
		'location'   => 'TP. Hồ Chí Minh',
		'scope'      => 'Cung cấp máy scan chuyên dụng, phần mềm OCR và đào tạo vận hành',
		'devices'    => 'Máy scan tốc độ cao Ricoh Fi Series, phần mềm PaperStream Capture & OCR tiếng Việt',
		'summary'    => 'Tăng tốc chuyển đổi hồ sơ giấy sang dữ liệu số có thể tìm kiếm toàn văn, phục vụ tra cứu nhanh tại bộ phận một cửa và kho lưu trữ hành chính.',
		'highlights' => array(
			'Tốc độ quét hai mặt cao cùng công nghệ chống nạp giấy kép bảo vệ tài liệu gốc.',
			'Nhận dạng ký tự OCR chính xác, tự động tách bộ và đặt tên file theo biểu mẫu.',
			'Giảm thiểu diện tích lưu trữ vật lý và rút ngắn thời gian xử lý hồ sơ cho công dân.',
		),
	),
);

$jvs_project_slug    = isset($_GET['du-an']) ? sanitize_key(wp_unslash($_GET['du-an'])) : '';
$jvs_current_project = null;
if ($jvs_project_slug !== '') {
	foreach ($jvs_all_projects as $proj_item) {
		if ($proj_item['slug'] === $jvs_project_slug) {
			$jvs_current_project = $proj_item;
			break;
		}
	}
}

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
				<p class="jvs-lead"><?php echo esc_html($jvs_current_project['summary']); ?></p>
			<?php else : ?>
				<h1 class="jvs-h1">Dự án và công trình tiêu biểu</h1>
				<p class="jvs-lead">Các công trình giáo dục, phòng họp doanh nghiệp và hệ thống an ninh do JVS cung cấp thiết bị và triển khai đồng bộ.</p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ($jvs_current_project) : ?>
		<?php
		$jvs_related_projects = array_values(array_filter($jvs_all_projects, function ($item) use ($jvs_current_project) {
			return $item['slug'] !== $jvs_current_project['slug'];
		}));
		$jvs_related_projects = array_slice($jvs_related_projects, 0, 3);
		?>
		<section class="jvs-section jvs-bg-white" aria-label="Chi tiết dự án">
			<div class="jvs-container">
				<div class="jvs-project-detail-grid">
					<div class="jvs-project-detail-media">
						<img src="<?php echo esc_url($jvs_current_project['image']); ?>" alt="<?php echo esc_attr($jvs_current_project['alt']); ?>" class="jvs-img-cover">
					</div>

					<div class="jvs-card jvs-card-low jvs-card-pad-lg jvs-project-detail-info">
						<h2 class="jvs-h2">Thông tin công trình</h2>
						<dl class="jvs-project-meta-list">
							<div class="jvs-project-meta-row">
								<dt>Đơn vị triển khai</dt>
								<dd><?php echo esc_html($jvs_current_project['client']); ?></dd>
							</div>
							<div class="jvs-project-meta-row">
								<dt>Nhóm giải pháp</dt>
								<dd><?php echo esc_html($jvs_current_project['badge']); ?></dd>
							</div>
							<div class="jvs-project-meta-row">
								<dt>Khu vực</dt>
								<dd><?php echo esc_html($jvs_current_project['location']); ?></dd>
							</div>
							<div class="jvs-project-meta-row">
								<dt>Phạm vi thực hiện</dt>
								<dd><?php echo esc_html($jvs_current_project['scope']); ?></dd>
							</div>
							<div class="jvs-project-meta-row">
								<dt>Thiết bị chủ lực</dt>
								<dd><?php echo esc_html($jvs_current_project['devices']); ?></dd>
							</div>
						</dl>

						<div class="jvs-project-detail-actions">
							<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-primary">Trao đổi về mô hình tương tự</a>
							<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-btn jvs-btn-secondary">&larr; Quay lại danh sách</a>
						</div>
					</div>
				</div>

				<?php if (!empty($jvs_current_project['highlights'])) : ?>
					<div class="jvs-card jvs-card-pad-lg" style="margin-top: 28px;">
						<h2 class="jvs-h2">Điểm nhấn triển khai &amp; hiệu quả vận hành</h2>
						<ul class="jvs-project-highlights">
							<?php foreach ($jvs_current_project['highlights'] as $highlight) : ?>
								<li><?php echo esc_html($highlight); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<section class="jvs-section jvs-bg-low" aria-label="Các dự án khác">
			<div class="jvs-container">
				<div class="jvs-section-row">
					<h2 class="jvs-h2">Các dự án khác</h2>
					<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-link">Xem tất cả dự án &rarr;</a>
				</div>
				<div class="jvs-grid-3">
					<?php foreach ($jvs_related_projects as $proj) :
						$detail_url = add_query_arg('du-an', $proj['slug'], $jvs_projects_url);
					?>
						<article class="jvs-card jvs-card--interactive">
							<a href="<?php echo esc_url($detail_url); ?>" class="jvs-aspect-video">
								<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
							</a>
							<div class="jvs-card-pad jvs-card-body-flex">
								<div>
									<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
									<h3 class="jvs-h3" style="margin-top: 8px;">
										<a href="<?php echo esc_url($detail_url); ?>"><?php echo esc_html($proj['title']); ?></a>
									</h3>
									<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($proj['desc']); ?></p>
								</div>
								<a href="<?php echo esc_url($detail_url); ?>" class="jvs-link">Xem dự án &rarr;</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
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

				<div class="jvs-grid-3">
					<?php foreach ($jvs_filtered_projects as $proj) :
						$detail_url = add_query_arg('du-an', $proj['slug'], $jvs_projects_url);
					?>
						<article class="jvs-card jvs-card--interactive">
							<a href="<?php echo esc_url($detail_url); ?>" class="jvs-aspect-video">
								<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
							</a>
							<div class="jvs-card-pad jvs-card-body-flex">
								<div>
									<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
									<h2 class="jvs-h3" style="margin-top: 8px;">
										<a href="<?php echo esc_url($detail_url); ?>"><?php echo esc_html($proj['title']); ?></a>
									</h2>
									<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($proj['desc']); ?></p>
								</div>
								<a href="<?php echo esc_url($detail_url); ?>" class="jvs-link">Xem dự án &rarr;</a>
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
