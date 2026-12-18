<?php
/**
 * JVS Solutions & Projects Gutenberg Dynamic Blocks.
 *
 * Modularizes /giai-phap/ and /du-an/ sections into real Gutenberg Dynamic Blocks
 * under the "JVS - Giải pháp & Dự án" category so admins can edit, reorder,
 * or reuse them directly inside WP Admin -> Pages.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Add "JVS - Giải pháp & Dự án" category to Gutenberg Block Inserter.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
add_filter('block_categories_all', function ($categories) {
	return array_merge(
		array(
			array(
				'slug'  => 'jvs-pages',
				'title' => 'JVS - Giải pháp & Dự án',
				'icon'  => 'layout',
			),
		),
		$categories
	);
});

/**
 * Shared options for the Solutions consultation form.
 *
 * @return array<string, string>
 */
function jvs_get_solution_consult_options()
{
	return array(
		'giao-duc'        => 'Giải pháp Giáo dục',
		'phong-hop'       => 'Giải pháp Phòng họp',
		'so-hoa-tai-lieu' => 'Số hóa tài liệu',
		'camera-giam-sat' => 'Camera giám sát',
		'khac'            => 'Khác',
	);
}

/**
 * Process POST submission for the Solutions consultation form and return state.
 *
 * @return array<string, string>
 */
function jvs_get_solution_consult_state()
{
	static $state = null;
	if ($state !== null) {
		return $state;
	}

	$options  = jvs_get_solution_consult_options();
	$selected = isset($_GET['giai-phap']) ? sanitize_key(wp_unslash($_GET['giai-phap'])) : 'giao-duc';
	if (!array_key_exists($selected, $options)) {
		$selected = 'giao-duc';
	}

	$state = array(
		'status'   => '',
		'notice'   => '',
		'name'     => '',
		'phone'    => '',
		'selected' => $selected,
	);

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jvs_sol_consult_submit'])) {
		$nonce           = isset($_POST['jvs_sol_consult_nonce']) ? sanitize_text_field(wp_unslash($_POST['jvs_sol_consult_nonce'])) : '';
		$state['name']   = isset($_POST['jvs_consult_name']) ? sanitize_text_field(wp_unslash($_POST['jvs_consult_name'])) : '';
		$state['phone']  = isset($_POST['jvs_consult_phone']) ? sanitize_text_field(wp_unslash($_POST['jvs_consult_phone'])) : '';
		$posted_solution = isset($_POST['jvs_consult_solution']) ? sanitize_key(wp_unslash($_POST['jvs_consult_solution'])) : 'khac';

		if (array_key_exists($posted_solution, $options)) {
			$state['selected'] = $posted_solution;
		}

		if (!$nonce || !wp_verify_nonce($nonce, 'jvs_sol_consult_action')) {
			$state['status'] = 'error';
			$state['notice'] = 'Phiên gửi biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.';
		} elseif ($state['name'] === '' || $state['phone'] === '') {
			$state['status'] = 'error';
			$state['notice'] = 'Vui lòng nhập đầy đủ Họ tên / Tên đơn vị và Số điện thoại / Zalo.';
		} else {
			$sol_label = $options[$state['selected']];
			$subject   = '[JVS Giải pháp] Yêu cầu tư vấn cấu hình: ' . $sol_label;
			$body      = "Họ tên / Đơn vị: {$state['name']}\nSố điện thoại / Zalo: {$state['phone']}\nGiải pháp quan tâm: {$sol_label}\nNguồn: Trang Giải pháp (/giai-phap/)";
			wp_mail(get_option('admin_email'), $subject, $body);

			if (post_type_exists('jvs_quote_log')) {
				wp_insert_post(array(
					'post_type'    => 'jvs_quote_log',
					'post_status'  => 'publish',
					'post_title'   => sprintf('Tư vấn %s — %s (%s)', $sol_label, $state['name'], $state['phone']),
					'post_content' => $body,
				));
			}

			$state['status'] = 'success';
			$state['notice'] = 'Đã tiếp nhận yêu cầu! Kỹ sư JVS sẽ liên hệ qua Zalo hoặc điện thoại trong thời gian sớm nhất.';
			$state['name']   = '';
			$state['phone']  = '';
		}
	}

	return $state;
}

/**
 * Block 1: Solutions 4-group editorial grid.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_solutions_list_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'show_quote_btn' => true,
	), $atts, 'jvs_solutions_list');

	$jvs_settings     = function_exists('jvs_get_home_settings') ? jvs_get_home_settings() : array();
	$jvs_sol_items    = $jvs_settings['solutions']['items'] ?? array();
	$jvs_projects_url = home_url('/du-an/');
	$jvs_sol_page_url = home_url('/giai-phap/');
	$show_quote       = (bool) $atts['show_quote_btn'];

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

	ob_start();
	?>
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
								<?php if ($show_quote) : ?>
									<a href="<?php echo esc_url($sol['quote_url']); ?>" class="jvs-sol-ed-quote">Tư vấn cấu hình</a>
								<?php endif; ?>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode('jvs_solutions_list', 'jvs_solutions_list_shortcode');

/**
 * Block 2: 4-step implementation process.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_solutions_process_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'heading'  => 'Quy trình triển khai trọn gói',
		'subtitle' => 'Đồng bộ từ khảo sát mặt bằng đến bảo trì chính hãng',
	), $atts, 'jvs_solutions_process');

	$heading  = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : 'Quy trình triển khai trọn gói';
	$subtitle = trim((string) $atts['subtitle']) !== '' ? trim((string) $atts['subtitle']) : 'Đồng bộ từ khảo sát mặt bằng đến bảo trì chính hãng';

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

	ob_start();
	?>
	<section class="jvs-section jvs-bg-low" aria-labelledby="jvs-process-heading">
		<div class="jvs-container">
			<div class="jvs-section-row">
				<h2 id="jvs-process-heading" class="jvs-h2"><?php echo esc_html($heading); ?></h2>
				<span class="jvs-small"><?php echo esc_html($subtitle); ?></span>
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
	<?php
	return (string) ob_get_clean();
}
add_shortcode('jvs_solutions_process', 'jvs_solutions_process_shortcode');

/**
 * Block 3: Related Projects 3-column grid.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_solutions_related_projects_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'heading'   => 'Công trình liên quan',
		'more_text' => 'Xem tất cả dự án',
	), $atts, 'jvs_solutions_related_projects');

	$heading   = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : 'Công trình liên quan';
	$more_text = trim((string) $atts['more_text']) !== '' ? trim((string) $atts['more_text']) : 'Xem tất cả dự án';

	$jvs_settings     = function_exists('jvs_get_home_settings') ? jvs_get_home_settings() : array();
	$jvs_uploads_url  = content_url('/uploads/2026/12');
	$jvs_projects_url = home_url('/du-an/');
	$jvs_fallback_img = $jvs_uploads_url . '/ricoh-im-series-van-phong-so.webp';
	$jvs_proj_items   = $jvs_settings['projects']['items'] ?? array();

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

	ob_start();
	?>
	<section class="jvs-section jvs-bg-low" aria-labelledby="jvs-related-projects-heading">
		<div class="jvs-container">
			<div class="jvs-section-row">
				<h2 id="jvs-related-projects-heading" class="jvs-h2"><?php echo esc_html($heading); ?></h2>
				<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-link"><?php echo esc_html($more_text); ?> &rarr;</a>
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
	<?php
	return (string) ob_get_clean();
}
add_shortcode('jvs_solutions_related_projects', 'jvs_solutions_related_projects_shortcode');

/**
 * Block 4: Solutions B2B consultation form section.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_solutions_consult_form_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'eyebrow'    => 'TƯ VẤN DỰ ÁN B2B',
		'heading'    => 'Cần đề xuất cấu hình thiết bị theo mặt bằng thực tế?',
		'desc'       => 'Đội ngũ kỹ sư giải pháp JVS hỗ trợ đánh giá mặt bằng, lựa chọn cấu hình thiết bị tối ưu chi phí đầu tư và đảm bảo khả năng mở rộng lâu dài cho đơn vị của bạn.',
		'form_title' => 'Đăng ký nhận tư vấn cấu hình',
		'btn_text'   => 'Gửi yêu cầu tư vấn',
	), $atts, 'jvs_solutions_consult_form');

	$eyebrow    = trim((string) $atts['eyebrow']) !== '' ? trim((string) $atts['eyebrow']) : 'TƯ VẤN DỰ ÁN B2B';
	$heading    = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : 'Cần đề xuất cấu hình thiết bị theo mặt bằng thực tế?';
	$desc       = trim((string) $atts['desc']) !== '' ? trim((string) $atts['desc']) : 'Đội ngũ kỹ sư giải pháp JVS hỗ trợ đánh giá mặt bằng, lựa chọn cấu hình thiết bị tối ưu chi phí đầu tư và đảm bảo khả năng mở rộng lâu dài cho đơn vị của bạn.';
	$form_title = trim((string) $atts['form_title']) !== '' ? trim((string) $atts['form_title']) : 'Đăng ký nhận tư vấn cấu hình';
	$btn_text   = trim((string) $atts['btn_text']) !== '' ? trim((string) $atts['btn_text']) : 'Gửi yêu cầu tư vấn';

	$options = jvs_get_solution_consult_options();
	$state   = jvs_get_solution_consult_state();

	ob_start();
	?>
	<section id="jvs-sol-consult" class="jvs-sol-consult-section" aria-labelledby="jvs-sol-consult-heading">
		<div class="jvs-container">
			<div class="jvs-sol-consult-grid">
				<div class="jvs-sol-consult-copy">
					<span class="jvs-sol-consult-eyebrow"><?php echo esc_html($eyebrow); ?></span>
					<h2 id="jvs-sol-consult-heading" class="jvs-sol-consult-title"><?php echo esc_html($heading); ?></h2>
					<p class="jvs-sol-consult-desc"><?php echo esc_html($desc); ?></p>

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
					<h3 class="jvs-sol-consult-form-title"><?php echo esc_html($form_title); ?></h3>

					<?php if ($state['notice'] !== '') : ?>
						<div class="jvs-sol-consult-alert <?php echo $state['status'] === 'success' ? 'is-success' : 'is-error'; ?>" role="status">
							<?php echo esc_html($state['notice']); ?>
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
								value="<?php echo esc_attr($state['name']); ?>"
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
								value="<?php echo esc_attr($state['phone']); ?>"
								placeholder="Ví dụ: 0909 612 352"
								required
							>
						</div>

						<div class="jvs-sol-consult-field">
							<label for="jvs-consult-solution">Giải pháp quan tâm</label>
							<select id="jvs-consult-solution" name="jvs_consult_solution">
								<?php foreach ($options as $opt_key => $opt_label) : ?>
									<option value="<?php echo esc_attr($opt_key); ?>"<?php selected($state['selected'], $opt_key); ?>><?php echo esc_html($opt_label); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<button type="submit" name="jvs_sol_consult_submit" value="1" class="jvs-btn jvs-btn-primary jvs-sol-consult-submit">
							<?php echo esc_html($btn_text); ?>
						</button>

						<p class="jvs-sol-consult-note">Chuyên viên kỹ thuật JVS sẽ liên hệ hỗ trợ trực tiếp qua Zalo hoặc điện thoại.</p>
					</form>
				</div>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode('jvs_solutions_consult_form', 'jvs_solutions_consult_form_shortcode');

/**
 * Block 5: Projects Archive Grid + Category Filter Pills.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_projects_archive_shortcode($atts = array())
{
	if (!function_exists('jvs_get_project_filter_groups') || !function_exists('jvs_get_projects')) {
		return '';
	}

	$atts = shortcode_atts(array(
		'group'       => '',
		'show_filter' => true,
		'count'       => 0,
	), $atts, 'jvs_projects_archive');

	$projects_url = home_url('/du-an/');
	$valid_groups = jvs_get_project_filter_groups();
	$active_group = isset($_GET['nhom']) ? sanitize_key(wp_unslash($_GET['nhom'])) : sanitize_key((string) $atts['group']);
	if (!array_key_exists($active_group, $valid_groups)) {
		$active_group = '';
	}

	$count = (int) $atts['count'];
	$projects = jvs_get_projects(array(
		'group'          => $active_group,
		'posts_per_page' => $count > 0 ? $count : -1,
	));

	$show_filter = (bool) $atts['show_filter'];

	ob_start();
	?>
	<section class="jvs-section jvs-bg-low" aria-label="Danh sách công trình đã nghiệm thu">
		<div class="jvs-container">
			<?php if ($show_filter) : ?>
				<div class="jvs-toolbar">
					<div class="jvs-filter-pills" role="navigation" aria-label="Lọc dự án theo nhóm giải pháp">
						<?php foreach ($valid_groups as $slug => $label) :
							$url       = $slug === '' ? $projects_url : add_query_arg('nhom', $slug, $projects_url);
							$btn_class = $active_group === $slug ? 'jvs-btn jvs-btn-primary jvs-btn-filter' : 'jvs-btn jvs-btn-secondary jvs-btn-filter';
						?>
							<a href="<?php echo esc_url($url); ?>" class="<?php echo esc_attr($btn_class); ?>"<?php echo $active_group === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html($label); ?></a>
						<?php endforeach; ?>
					</div>
					<span class="jvs-small">Hiển thị <?php echo esc_html(count($projects)); ?> công trình đã nghiệm thu</span>
				</div>
			<?php endif; ?>

			<?php if (!empty($projects)) : ?>
				<div class="jvs-grid-3">
					<?php foreach ($projects as $proj) : ?>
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
	<?php
	return (string) ob_get_clean();
}
add_shortcode('jvs_projects_archive', 'jvs_projects_archive_shortcode');

/**
 * Block 6: Inner Pages Red CTA Band.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_inner_cta_band_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'title'    => 'Trao đổi về dự án của bạn',
		'desc'     => 'Gửi thông tin mặt bằng hoặc danh mục thiết bị dự kiến để JVS tư vấn phương án phù hợp.',
		'btn_text' => 'Gửi yêu cầu dự án',
		'btn_url'  => '',
	), $atts, 'jvs_inner_cta_band');

	$title    = trim((string) $atts['title']) !== '' ? trim((string) $atts['title']) : 'Trao đổi về dự án của bạn';
	$desc     = trim((string) $atts['desc']) !== '' ? trim((string) $atts['desc']) : 'Gửi thông tin mặt bằng hoặc danh mục thiết bị dự kiến để JVS tư vấn phương án phù hợp.';
	$btn_text = trim((string) $atts['btn_text']) !== '' ? trim((string) $atts['btn_text']) : 'Gửi yêu cầu dự án';
	$btn_url  = trim((string) $atts['btn_url']) !== '' ? trim((string) $atts['btn_url']) : home_url('/lien-he/');

	ob_start();
	?>
	<section class="jvs-cta-band">
		<div class="jvs-container jvs-cta-inner">
			<div>
				<h2 class="jvs-h2" style="color: #FFFFFF;"><?php echo esc_html($title); ?></h2>
				<p style="color: rgba(255,255,255,0.9); margin-top: 4px;"><?php echo esc_html($desc); ?></p>
			</div>
			<div class="jvs-cta-actions">
				<a href="<?php echo esc_url($btn_url); ?>" class="jvs-btn jvs-btn-white"><?php echo esc_html($btn_text); ?></a>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode('jvs_inner_cta_band', 'jvs_inner_cta_band_shortcode');

/**
 * Register all 6 JVS Inner Page Dynamic Blocks.
 */
function jvs_register_page_dynamic_blocks()
{
	if (!function_exists('register_block_type')) {
		return;
	}

	$js_path  = get_stylesheet_directory() . '/assets/js/jvs-page-blocks.js';
	$css_path = get_stylesheet_directory() . '/assets/css/jvs-inner-pages.css';

	wp_register_script(
		'jvs-page-blocks-editor',
		get_stylesheet_directory_uri() . '/assets/js/jvs-page-blocks.js',
		array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render'),
		file_exists($js_path) ? (string) filemtime($js_path) : '1.0',
		true
	);

	$group_options = array();
	if (function_exists('jvs_get_project_filter_groups')) {
		foreach (jvs_get_project_filter_groups() as $slug => $label) {
			$group_options[] = array('label' => $label, 'value' => $slug);
		}
	} else {
		$group_options[] = array('label' => 'Tất cả dự án', 'value' => '');
	}

	wp_localize_script('jvs-page-blocks-editor', 'jvsPageEditorData', array(
		'projectGroups' => $group_options,
	));

	wp_register_style(
		'jvs-page-blocks-editor-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-inner-pages.css',
		array(),
		file_exists($css_path) ? (string) filemtime($css_path) : '1.0'
	);

	$blocks = array(
		'jvs/solutions-list' => array(
			'render_callback' => 'jvs_solutions_list_shortcode',
			'attributes'      => array(
				'show_quote_btn' => array('type' => 'boolean', 'default' => true),
			),
		),
		'jvs/solutions-process' => array(
			'render_callback' => 'jvs_solutions_process_shortcode',
			'attributes'      => array(
				'heading'  => array('type' => 'string', 'default' => 'Quy trình triển khai trọn gói'),
				'subtitle' => array('type' => 'string', 'default' => 'Đồng bộ từ khảo sát mặt bằng đến bảo trì chính hãng'),
			),
		),
		'jvs/solutions-related-projects' => array(
			'render_callback' => 'jvs_solutions_related_projects_shortcode',
			'attributes'      => array(
				'heading'   => array('type' => 'string', 'default' => 'Công trình liên quan'),
				'more_text' => array('type' => 'string', 'default' => 'Xem tất cả dự án'),
			),
		),
		'jvs/solutions-consult-form' => array(
			'render_callback' => 'jvs_solutions_consult_form_shortcode',
			'attributes'      => array(
				'eyebrow'    => array('type' => 'string', 'default' => 'TƯ VẤN DỰ ÁN B2B'),
				'heading'    => array('type' => 'string', 'default' => 'Cần đề xuất cấu hình thiết bị theo mặt bằng thực tế?'),
				'desc'       => array('type' => 'string', 'default' => 'Đội ngũ kỹ sư giải pháp JVS hỗ trợ đánh giá mặt bằng, lựa chọn cấu hình thiết bị tối ưu chi phí đầu tư và đảm bảo khả năng mở rộng lâu dài cho đơn vị của bạn.'),
				'form_title' => array('type' => 'string', 'default' => 'Đăng ký nhận tư vấn cấu hình'),
				'btn_text'   => array('type' => 'string', 'default' => 'Gửi yêu cầu tư vấn'),
			),
		),
		'jvs/projects-archive' => array(
			'render_callback' => 'jvs_projects_archive_shortcode',
			'attributes'      => array(
				'group'       => array('type' => 'string', 'default' => ''),
				'show_filter' => array('type' => 'boolean', 'default' => true),
				'count'       => array('type' => 'number', 'default' => 0),
			),
		),
		'jvs/inner-cta-band' => array(
			'render_callback' => 'jvs_inner_cta_band_shortcode',
			'attributes'      => array(
				'title'    => array('type' => 'string', 'default' => 'Trao đổi về dự án của bạn'),
				'desc'     => array('type' => 'string', 'default' => 'Gửi thông tin mặt bằng hoặc danh mục thiết bị dự kiến để JVS tư vấn phương án phù hợp.'),
				'btn_text' => array('type' => 'string', 'default' => 'Gửi yêu cầu dự án'),
				'btn_url'  => array('type' => 'string', 'default' => ''),
			),
		),
	);

	foreach ($blocks as $block_name => $config) {
		register_block_type($block_name, array(
			'api_version'     => 2,
			'editor_script'   => 'jvs-page-blocks-editor',
			'editor_style'    => 'jvs-page-blocks-editor-style',
			'render_callback' => $config['render_callback'],
			'attributes'      => $config['attributes'],
		));
	}
}
add_action('init', 'jvs_register_page_dynamic_blocks');

/**
 * Enqueue inner page block editor assets in Gutenberg.
 */
add_action('enqueue_block_editor_assets', function () {
	wp_enqueue_script('jvs-page-blocks-editor');
	wp_enqueue_style('jvs-page-blocks-editor-style');
});
