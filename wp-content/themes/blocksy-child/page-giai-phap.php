<?php
/**
 * Template for the Solutions page (/giai-phap/).
 *
 * Reuses shared JVS header, footer, and existing jvs_get_home_settings() data.
 * Zig-zag 2-column alternating B2B layout + 4-step implementation process + related projects.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_settings     = function_exists('jvs_get_home_settings') ? jvs_get_home_settings() : array();
$jvs_uploads_url  = content_url('/uploads/2026/12');
$jvs_contact_url  = home_url('/lien-he/');
$jvs_projects_url = home_url('/du-an/');
$jvs_sol_page_url = home_url('/giai-phap/');
$jvs_shop_url     = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/san-pham/');
$jvs_fallback_img = $jvs_uploads_url . '/ricoh-im-series-van-phong-so.webp';

$jvs_solution_options = array(
	'giao-duc'        => 'Giải pháp Giáo dục',
	'phong-hop'       => 'Giải pháp Phòng họp',
	'so-hoa-tai-lieu' => 'Số hóa tài liệu',
	'camera-giam-sat' => 'Camera giám sát',
	'khac'            => 'Khác',
);

$jvs_selected_solution = isset($_GET['giai-phap']) ? sanitize_key(wp_unslash($_GET['giai-phap'])) : 'giao-duc';
if (!array_key_exists($jvs_selected_solution, $jvs_solution_options)) {
	$jvs_selected_solution = 'giao-duc';
}

$jvs_consult_status = '';
$jvs_consult_notice = '';
$jvs_consult_name   = '';
$jvs_consult_phone  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jvs_sol_consult_submit'])) {
	$nonce = isset($_POST['jvs_sol_consult_nonce']) ? sanitize_text_field(wp_unslash($_POST['jvs_sol_consult_nonce'])) : '';
	$jvs_consult_name  = isset($_POST['jvs_consult_name']) ? sanitize_text_field(wp_unslash($_POST['jvs_consult_name'])) : '';
	$jvs_consult_phone = isset($_POST['jvs_consult_phone']) ? sanitize_text_field(wp_unslash($_POST['jvs_consult_phone'])) : '';
	$posted_solution   = isset($_POST['jvs_consult_solution']) ? sanitize_key(wp_unslash($_POST['jvs_consult_solution'])) : 'khac';

	if (array_key_exists($posted_solution, $jvs_solution_options)) {
		$jvs_selected_solution = $posted_solution;
	}

	if (!$nonce || !wp_verify_nonce($nonce, 'jvs_sol_consult_action')) {
		$jvs_consult_status = 'error';
		$jvs_consult_notice = 'Phiên gửi biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
	} elseif ($jvs_consult_name === '' || $jvs_consult_phone === '') {
		$jvs_consult_status = 'error';
		$jvs_consult_notice = 'Vui lòng nhập đầy đủ Họ tên / Tên đơn vị và Số điện thoại / Zalo.';
	} else {
		$sol_label = $jvs_solution_options[$jvs_selected_solution];
		$subject   = '[JVS Giải pháp] Yêu cầu tư vấn cấu hình: ' . $sol_label;
		$body      = "Họ tên / Đơn vị: {$jvs_consult_name}\nSố điện thoại / Zalo: {$jvs_consult_phone}\nGiải pháp quan tâm: {$sol_label}\nNguồn: Trang Giải pháp (/giai-phap/)";
		wp_mail(get_option('admin_email'), $subject, $body);

		if (post_type_exists('jvs_quote_log')) {
			wp_insert_post(array(
				'post_type'    => 'jvs_quote_log',
				'post_status'  => 'publish',
				'post_title'   => sprintf('Tư vấn %s — %s (%s)', $sol_label, $jvs_consult_name, $jvs_consult_phone),
				'post_content' => $body,
			));
		}

		$jvs_consult_status = 'success';
		$jvs_consult_notice = 'Đã tiếp nhận yêu cầu! Kỹ sư JVS sẽ liên hệ qua Zalo hoặc điện thoại trong thời gian sớm nhất.';
		$jvs_consult_name   = '';
		$jvs_consult_phone  = '';
	}
}

$jvs_sol_items = $jvs_settings['solutions']['items'] ?? array();

$jvs_solutions = array(
	array(
		'num'        => '01',
		'category'   => 'GIÁO DỤC & ĐÀO TẠO',
		'title'      => $jvs_sol_items[0]['title'] ?? 'Giải pháp phòng học & giảng đường thông minh',
		'desc'       => 'Trang bị màn hình tương tác cỡ lớn, máy chiếu laser cường độ sáng cao và phòng Lab STEM đồng bộ cho trường phổ thông và đại học, hỗ trợ dạy học trực quan và quản lý lớp học hiệu quả.',
		'detail_url' => add_query_arg('nhom', 'giao-duc', $jvs_projects_url),
		'quote_url'  => add_query_arg('giai-phap', 'giao-duc', $jvs_sol_page_url) . '#jvs-sol-consult',
	),
	array(
		'num'        => '02',
		'category'   => 'PHÒNG HỌP & HỘI NGHỊ',
		'title'      => $jvs_sol_items[1]['title'] ?? 'Giải pháp phòng họp trực tuyến & văn phòng số',
		'desc'       => 'Tích hợp màn hình hiển thị chuyên dụng, camera hội nghị 4K và thiết bị trình chiếu không dây cho phòng họp ban điều hành và hội trường đa điểm cầu với kết nối ổn định.',
		'detail_url' => add_query_arg('nhom', 'phong-hop', $jvs_projects_url),
		'quote_url'  => add_query_arg('giai-phap', 'phong-hop', $jvs_sol_page_url) . '#jvs-sol-consult',
	),
	array(
		'num'        => '03',
		'category'   => 'SỐ HÓA & LƯU TRỮ',
		'title'      => $jvs_sol_items[2]['title'] ?? 'Giải pháp số hóa tài liệu & lưu trữ hành chính',
		'desc'       => 'Kết hợp máy scan tốc độ cao công nghiệp với phần mềm nhận dạng ký tự OCR tiếng Việt và phân loại hồ sơ tự động, giúp rút ngắn thời gian tra cứu và bảo mật dữ liệu tập trung.',
		'detail_url' => add_query_arg('nhom', 'phong-hop', $jvs_projects_url),
		'quote_url'  => add_query_arg('giai-phap', 'so-hoa-tai-lieu', $jvs_sol_page_url) . '#jvs-sol-consult',
	),
	array(
		'num'        => '04',
		'category'   => 'AN NINH & GIÁM SÁT',
		'title'      => $jvs_sol_items[3]['title'] ?? 'Giải pháp camera giám sát & kiểm soát ra vào',
		'desc'       => 'Triển khai hệ thống camera IP chuẩn châu Âu cùng hạ tầng mạng PoE ổn định cho khuôn viên trường học và tòa nhà văn phòng, hỗ trợ giám sát 24/7 và cảnh báo thông minh.',
		'detail_url' => add_query_arg('nhom', 'an-ninh', $jvs_projects_url),
		'quote_url'  => add_query_arg('giai-phap', 'camera-giam-sat', $jvs_sol_page_url) . '#jvs-sol-consult',
	),
);

$jvs_process_steps = array(
	array(
		'num'   => '01',
		'title' => '01. Khảo sát & Tư vấn',
		'desc'  => 'Đội ngũ kỹ sư khảo sát mặt bằng thực tế, đánh giá hạ tầng mạng/điện và nhu cầu vận hành của đơn vị.',
	),
	array(
		'num'   => '02',
		'title' => '02. Đề xuất cấu hình & Báo giá',
		'desc'  => 'Lên phương án thiết bị đồng bộ chính hãng, tối ưu chi phí đầu tư (TCO) và gửi báo giá chi tiết.',
	),
	array(
		'num'   => '03',
		'title' => '03. Lắp đặt & Tích hợp hệ thống',
		'desc'  => 'Thi công gọn gàng, cân chỉnh hiển thị/âm thanh và tích hợp phần mềm quản lý theo đúng tiến độ.',
	),
	array(
		'num'   => '04',
		'title' => '04. Chuyển giao & Bảo trì 24/7',
		'desc'  => 'Đào tạo sử dụng cho nhân sự vận hành, bàn giao hồ sơ nghiệm thu và bảo hành chính hãng tận nơi.',
	),
);

$jvs_proj_items = $jvs_settings['projects']['items'] ?? array();

$jvs_related_projects = array(
	array(
		'badge' => 'Giáo dục',
		'title' => $jvs_proj_items[0]['title'] ?? 'Hệ sinh thái phòng học & giảng đường thông minh',
		'image' => !empty($jvs_proj_items[0]['image']) ? $jvs_proj_items[0]['image'] : $jvs_uploads_url . '/san-pham-Eiki-110-inch.png',
		'alt'   => 'Dự án Giáo dục',
		'url'   => add_query_arg('nhom', 'giao-duc', $jvs_projects_url),
	),
	array(
		'badge' => 'Phòng họp',
		'title' => $jvs_proj_items[1]['title'] ?? 'Triển khai thiết bị in ấn & văn phòng số doanh nghiệp',
		'image' => !empty($jvs_proj_items[1]['image']) ? $jvs_proj_items[1]['image'] : $jvs_uploads_url . '/ricoh-he-sinh-thai-van-phong-thong-minh.webp',
		'alt'   => 'Dự án Phòng họp',
		'url'   => add_query_arg('nhom', 'phong-hop', $jvs_projects_url),
	),
	array(
		'badge' => 'Giáo dục',
		'title' => 'Phòng học tương tác thông minh & Lab STEM',
		'image' => $jvs_uploads_url . '/Ricoh-A7510.jpg',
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
			<div class="jvs-sol-ed-grid">
				<?php foreach ($jvs_solutions as $sol) : ?>
					<article class="jvs-sol-ed-item">
						<div class="jvs-sol-ed-aside" aria-hidden="true">
							<span class="jvs-sol-ed-aside__label">Gói</span>
							<span class="jvs-sol-ed-aside__line"></span>
							<span class="jvs-sol-ed-aside__num"><?php echo esc_html($sol['num']); ?></span>
						</div>

						<div class="jvs-sol-ed-body">
							<span class="jvs-sol-ed-cat"><?php echo esc_html($sol['category']); ?></span>
							<h2 class="jvs-sol-ed-title">
								<a href="<?php echo esc_url($sol['detail_url']); ?>"><?php echo esc_html($sol['title']); ?></a>
							</h2>
							<p class="jvs-sol-ed-desc"><?php echo esc_html($sol['desc']); ?></p>
							<div class="jvs-sol-ed-footer">
								<a href="<?php echo esc_url($sol['detail_url']); ?>" class="jvs-link">Xem chi tiết &rarr;</a>
								<a href="<?php echo esc_url($sol['quote_url']); ?>" class="jvs-sol-ed-quote">Tư vấn cấu hình</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="jvs-section jvs-bg-low" aria-labelledby="jvs-process-heading">
		<div class="jvs-container">
			<div class="jvs-section-row">
				<h2 id="jvs-process-heading" class="jvs-h2">Quy trình triển khai trọn gói</h2>
				<span class="jvs-small">Đồng bộ từ khảo sát mặt bằng đến bảo trì chính hãng</span>
			</div>

			<div class="jvs-process-grid">
				<?php foreach ($jvs_process_steps as $step) : ?>
					<article class="jvs-card jvs-card-low jvs-card-pad jvs-process-step">
						<span class="jvs-process-step__num"><?php echo esc_html($step['num']); ?></span>
						<h3 class="jvs-h3"><?php echo esc_html($step['title']); ?></h3>
						<p class="jvs-small"><?php echo esc_html($step['desc']); ?></p>
					</article>
				<?php endforeach; ?>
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
							<img
								src="<?php echo esc_url($proj['image']); ?>"
								alt="<?php echo esc_attr($proj['alt']); ?>"
								class="jvs-img-cover"
								onerror="this.onerror=null;this.src='<?php echo esc_js($jvs_fallback_img); ?>';"
							>
						</div>
						<div class="jvs-card-pad">
							<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
							<h3 class="jvs-h3" style="margin-top: 8px;"><?php echo esc_html($proj['title']); ?></h3>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="jvs-sol-consult" class="jvs-sol-consult-section" aria-labelledby="jvs-sol-consult-heading">
		<div class="jvs-container">
			<div class="jvs-sol-consult-grid">
				<div class="jvs-sol-consult-copy">
					<span class="jvs-sol-consult-eyebrow">TƯ VẤN DỰ ÁN B2B</span>
					<h2 id="jvs-sol-consult-heading" class="jvs-sol-consult-title">Cần đề xuất cấu hình thiết bị theo mặt bằng thực tế?</h2>
					<p class="jvs-sol-consult-desc">Đội ngũ kỹ sư giải pháp JVS hỗ trợ đánh giá mặt bằng, lựa chọn cấu hình thiết bị tối ưu chi phí đầu tư và đảm bảo khả năng mở rộng lâu dài cho đơn vị của bạn.</p>

					<ul class="jvs-sol-consult-list">
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C8102E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="20 6 9 17 4 12"></polyline>
							</svg>
							<span>Khảo sát &amp; lên sơ đồ bố trí miễn phí</span>
						</li>
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C8102E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="20 6 9 17 4 12"></polyline>
							</svg>
							<span>Thiết bị chính hãng đầy đủ chứng từ CO/CQ</span>
						</li>
						<li>
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#C8102E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="20 6 9 17 4 12"></polyline>
							</svg>
							<span>Gửi báo giá dự toán trong 2 giờ làm việc</span>
						</li>
					</ul>
				</div>

				<div class="jvs-sol-consult-card">
					<h3 class="jvs-sol-consult-form-title">Đăng ký nhận tư vấn cấu hình</h3>

					<?php if ($jvs_consult_notice !== '') : ?>
						<div class="jvs-sol-consult-alert <?php echo $jvs_consult_status === 'success' ? 'is-success' : 'is-error'; ?>" role="status">
							<?php echo esc_html($jvs_consult_notice); ?>
						</div>
					<?php endif; ?>

					<form method="post" action="#jvs-sol-consult" class="jvs-sol-consult-form">
						<?php wp_nonce_field('jvs_sol_consult_action', 'jvs_sol_consult_nonce'); ?>

						<div class="jvs-sol-consult-field">
							<label for="jvs-consult-name">Họ tên / Tên đơn vị <span class="jvs-req">*</span></label>
							<input
								type="text"
								id="jvs-consult-name"
								name="jvs_consult_name"
								value="<?php echo esc_attr($jvs_consult_name); ?>"
								placeholder="Ví dụ: Nguyễn Văn A - Trường THPT..."
								required
							>
						</div>

						<div class="jvs-sol-consult-field">
							<label for="jvs-consult-phone">Số điện thoại / Zalo <span class="jvs-req">*</span></label>
							<input
								type="tel"
								id="jvs-consult-phone"
								name="jvs_consult_phone"
								value="<?php echo esc_attr($jvs_consult_phone); ?>"
								placeholder="Ví dụ: 0909 612 352"
								required
							>
						</div>

						<div class="jvs-sol-consult-field">
							<label for="jvs-consult-solution">Giải pháp quan tâm</label>
							<select id="jvs-consult-solution" name="jvs_consult_solution">
								<?php foreach ($jvs_solution_options as $opt_key => $opt_label) : ?>
									<option value="<?php echo esc_attr($opt_key); ?>"<?php selected($jvs_selected_solution, $opt_key); ?>><?php echo esc_html($opt_label); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<button type="submit" name="jvs_sol_consult_submit" value="1" class="jvs-btn jvs-btn-primary jvs-sol-consult-submit">
							Gửi yêu cầu tư vấn
						</button>

						<p class="jvs-sol-consult-note">Chuyên viên kỹ thuật JVS sẽ liên hệ hỗ trợ trực tiếp qua Zalo hoặc điện thoại.</p>
					</form>
				</div>
			</div>
		</div>
	</section>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
