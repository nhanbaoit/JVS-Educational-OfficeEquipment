<?php
/**
 * JVS Trang chủ - Admin Settings Page (Non-Tech Friendly Form UI).
 * Stores all editable homepage sections and contact info in wp_options ('jvs_home_settings' & 'jvs_hotline' / 'jvs_email' / 'jvs_address').
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Default values for all editable JVS homepage sections.
 * Uses only verified local assets in /wp-content/uploads/2026/12/.
 */
function jvs_get_home_defaults()
{
	$home = rtrim(home_url('/'), '/');
	$up = content_url('/uploads/2026/12');

	return array(
		'hero' => array(
			'title' => 'Thiết bị công nghệ cho trường học và doanh nghiệp',
			'desc' => 'Tư vấn, cung cấp, lắp đặt và hỗ trợ kỹ thuật đồng bộ thiết bị trình chiếu, tương tác và văn phòng.',
			'btn_text' => 'Khám phá sản phẩm',
			'btn_url' => $home . '/san-pham/',
			'image' => $up . '/Ricoh-A6510.jpg',
			'side1_title' => 'Giải pháp giáo dục',
			'side1_url' => $home . '/giai-phap/',
			'side1_image' => $up . '/jvs-du-an-truong-hoc-eiki-86.jpg',
			'side2_title' => 'Giải pháp phòng họp',
			'side2_url' => $home . '/giai-phap/',
			'side2_image' => $up . '/jvs-du-an-chubb-viet-nam.jpg',
			'slides' => array(),
		),
		'commitments' => array(
			array('title' => 'Phân phối chính hãng', 'desc' => 'Đầy đủ chứng từ CO/CQ'),
			array('title' => 'Giải pháp trọn gói', 'desc' => 'Tư vấn đến lắp đặt'),
			array('title' => 'Kinh nghiệm triển khai', 'desc' => 'Triển khai thực tế B2B'),
			array('title' => 'Hỗ trợ kỹ thuật', 'desc' => 'Bảo hành & bảo trì tận nơi'),
		),
		'solutions' => array(
			'heading' => 'Giải pháp theo nhu cầu',
			'items' => array(
				array(
					'title' => 'Giáo dục',
					'desc' => 'Phòng học tương tác thông minh và hệ thống STEM đồng bộ.',
					'url' => $home . '/giai-phap/',
					'image' => $up . '/jvs-du-an-tieu-hoc-hoang-van-thu.jpg',
				),
				array(
					'title' => 'Phòng họp',
					'desc' => 'Hội nghị truyền hình trực tuyến và trình chiếu không dây.',
					'url' => $home . '/giai-phap/',
					'image' => $up . '/ricoh-im-series-van-phong-so.webp',
				),
				array(
					'title' => 'Số hóa tài liệu',
					'desc' => 'Scan tốc độ cao và quản lý lưu trữ dữ liệu số.',
					'url' => $home . '/giai-phap/',
					'image' => $up . '/ricoh-so-hoa-ho-so-hanh-chinh.webp',
				),
				array(
					'title' => 'Camera giám sát',
					'desc' => 'An ninh tập trung cho trường học và tòa nhà.',
					'url' => $home . '/giai-phap/',
					'image' => $up . '/camera-grundig-dome.png',
				),
			),
		),
		'process' => array(
			'heading' => 'Năng lực triển khai và dịch vụ',
			'steps' => array(
				array('title' => 'Tư vấn', 'desc' => 'Đề xuất cấu hình phù hợp'),
				array('title' => 'Khảo sát', 'desc' => 'Đo đạc mặt bằng, hạ tầng'),
				array('title' => 'Cung cấp thiết bị', 'desc' => 'Chính hãng, đúng tiến độ'),
				array('title' => 'Thi công lắp đặt', 'desc' => 'An toàn, gọn gàng, thẩm mỹ'),
				array('title' => 'Bàn giao và hỗ trợ', 'desc' => 'Vận hành ổn định và bảo hành'),
			),
		),
		'projects' => array(
			'heading' => 'Dự án tiêu biểu',
			'items' => array(
				array(
					'title' => 'Hệ sinh thái phòng học & giảng đường thông minh',
					'desc' => 'Triển khai đồng bộ màn hình tương tác, máy chiếu laser và hệ thống âm thanh cho trường học, giảng đường đại học.',
					'url' => $home . '/du-an/',
					'image' => $up . '/jvs-du-an-truong-hoc-eiki-86.jpg',
				),
				array(
					'title' => 'Triển khai thiết bị in ấn & văn phòng số doanh nghiệp',
					'desc' => 'Cung cấp hệ thống máy photocopy đa chức năng, quản lý in ấn tập trung và bảo mật tài liệu doanh nghiệp.',
					'url' => $home . '/du-an/',
					'image' => $up . '/ricoh-im-series-van-phong-so.webp',
				),
				array(
					'title' => 'Giải pháp số hóa hồ sơ & lưu trữ hành chính tập trung',
					'desc' => 'Tích hợp máy scan tốc độ cao và phần mềm số hóa OCR giúp tra cứu, lưu trữ hồ sơ hành chính nhanh chóng.',
					'url' => $home . '/du-an/',
					'image' => $up . '/ricoh-so-hoa-ho-so-hanh-chinh.webp',
				),
			),
		),
		'brands' => array(
			'heading' => 'Thương hiệu phân phối',
			'items' => array(
				array('name' => 'Ricoh', 'logo' => get_stylesheet_directory_uri() . '/assets/images/brands/ricoh.png'),
				array('name' => 'Boxlight', 'logo' => get_stylesheet_directory_uri() . '/assets/images/brands/boxlight.png'),
				array('name' => 'Eiki', 'logo' => get_stylesheet_directory_uri() . '/assets/images/brands/eiki.png'),
				array('name' => 'IQ', 'logo' => get_stylesheet_directory_uri() . '/assets/images/brands/iq.png'),
				array('name' => 'Magitech', 'logo' => get_stylesheet_directory_uri() . '/assets/images/brands/magitech.png'),
				array('name' => 'Plustek', 'logo' => get_stylesheet_directory_uri() . '/assets/images/brands/plustek.png'),
				array('name' => 'Summy', 'logo' => get_stylesheet_directory_uri() . '/assets/images/brands/summy.png'),
			),
		),
		'footer' => array(
			'contact_heading' => 'Liên hệ',
			'links_heading' => 'Danh mục và hỗ trợ',
			'social_heading' => 'Kênh kết nối',
			'positions' => array('brand' => 1, 'contact' => 2, 'links' => 3, 'social' => 4),

			'logo' => $up . '/LOGO-2025-thiet-bi-giao-duc-van-phong-nen-trang-1.png',
			'description' => 'Phân phối thiết bị giáo dục, thiết bị văn phòng và giải pháp công nghệ B2B cho trường học, cơ quan và doanh nghiệp.',
			'copyright' => 'JVS. Thiết bị giáo dục & văn phòng.',
		),

		'contact_guide' => array(
			'heading' => 'Thông tin cần chuẩn bị',
			'items' => array(
				array('title' => 'Báo giá thiết bị', 'description' => 'Tên hoặc model thiết bị và số lượng dự kiến.'),
				array('title' => 'Tư vấn dự án', 'description' => 'Loại phòng hoặc công trình, quy mô và thời gian dự kiến.'),
				array('title' => 'Hỗ trợ kỹ thuật', 'description' => 'Model thiết bị và tình trạng đang gặp.'),
			),
		),

		'cta' => array(
			'title' => 'Bạn cần tư vấn thiết bị hoặc giải pháp phù hợp?',
			'desc' => 'Đội ngũ kỹ thuật JVS sẵn sàng khảo sát và báo giá chi tiết cho dự án của bạn.',
			'btn_text' => 'Yêu cầu báo giá',
			'btn_url' => $home . '/lien-he/',
		),
		'featured_products' => array(
			'heading' => 'Sản phẩm nổi bật',
			'tabs' => array(
				array(
					'label' => 'Máy photocopy',
					'slugs' => array('may-photocopy', 'may-in', 'ricoh', 'may-scan', 'may-huy-tai-lieu', 'may-huy-tai-lieu-magitech'),
				),
				array(
					'label' => 'Thiết bị trình chiếu',
					'slugs' => array('may-chieu', 'man-hinh-tuong-tac', 'man-hinh-led-trong-nha', 'man-hinh', 'boxlight', 'eiki', 'epson', 'iq', 'sony', 'maxell'),
				),
				array(
					'label' => 'Thiết bị mạng & Camera',
					'slugs' => array('dahua', 'idis', 'grundig', 'cisco', 'imou', 'linh-phu-kien', 'chuong-cua-co-hinh', 'camera-giam-sat', 'phglock', 'ronald-jack'),
				),
			),
		),
	);
}

/**
 * Retrieve merged settings (saved values + defaults).
 */
function jvs_get_home_settings()
{
	$defaults = jvs_get_home_defaults();
	$saved = get_option('jvs_home_settings', array());
	if (!is_array($saved)) {
		$saved = array();
	}
	$settings = array_replace_recursive($defaults, $saved);

	if (isset($saved['featured_products']['tabs']) && is_array($saved['featured_products']['tabs'])) {
		$settings['featured_products']['tabs'] = array_values($saved['featured_products']['tabs']);
	}

	// Refresh the original demo images while respecting separately selected media.
	$legacy_hero_images = array(
		'side1_image' => 'ricoh-he-sinh-thai-van-phong-thong-minh.webp',
		'side2_image' => 'ricoh-im-series-van-phong-so.webp',
	);
	foreach ($legacy_hero_images as $field => $filename) {
		if ($settings['hero'][$field] === content_url('/uploads/2026/12/' . $filename)) {
			$settings['hero'][$field] = $defaults['hero'][$field];
		}
	}

	$lead_image = $settings['projects']['items'][0]['image'] ?? '';
	if ($lead_image === content_url('/uploads/2026/12/ricoh-he-sinh-thai-van-phong-thong-minh.webp')) {
		$settings['projects']['items'][0]['image'] = $defaults['projects']['items'][0]['image'];
	}

	return $settings;
}

/**
 * Register WP Admin menu "JVS Trang chủ".
 */
add_action('admin_menu', function () {
	add_menu_page(
		'Cấu hình Trang chủ JVS',
		'JVS Trang chủ',
		'manage_options',
		'jvs-home-settings',
		'jvs_render_home_settings_page',
		'dashicons-layout',
		3
	);
});

/**
 * Enqueue WP Media Library & small picker script only on our settings page.
 */
add_action('admin_enqueue_scripts', function ($hook) {
	if ($hook !== 'toplevel_page_jvs-home-settings') {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'jvs-admin-media',
		get_stylesheet_directory_uri() . '/assets/js/jvs-admin-media.js',
		array('jquery'),
		filemtime(get_stylesheet_directory() . '/assets/js/jvs-admin-media.js'),
		true
	);
});

/**
 * Helper: render a clean image picker field for non-tech editors.
 */
function jvs_admin_media_field($name, $value, $label)
{
	$val = esc_url($value);
	?>
	<tr>
		<th scope="row"><label><?php echo esc_html($label); ?></label></th>
		<td>
			<div class="jvs-media-field" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
				<img class="jvs-media-preview" src="<?php echo $val; ?>" alt=""
					style="width:72px;height:54px;object-fit:contain;border:1px solid #dcdcde;border-radius:4px;background:#f6f7f7;<?php echo $val ? '' : 'display:none;'; ?>">
				<input type="url" class="regular-text jvs-media-url" name="<?php echo esc_attr($name); ?>"
					value="<?php echo $val; ?>" placeholder="Chọn ảnh từ thư viện...">
				<button type="button" class="button jvs-media-pick">Chọn ảnh</button>
				<button type="button" class="button jvs-media-clear">Xóa</button>
			</div>
		</td>
	</tr>
	<?php
}

/**
 * Handle save & render the tabbed settings page.
 */
function jvs_render_home_settings_page()
{
	if (!current_user_can('manage_options')) {
		return;
	}

	$tabs = array(
		'hero' => '1. Banner chính',
		'solutions' => '2. Giải pháp',
		'projects' => '3. Dự án & Thương hiệu',
		'contact' => '4. Liên hệ & Hotline',
		'footer' => '5. Footer',
		'featured_products' => '6. Sản phẩm nổi bật',
	);

	$requested_tab = isset($_REQUEST['jvs_active_tab']) ? sanitize_key(wp_unslash($_REQUEST['jvs_active_tab'])) : (isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'hero');
	$active_tab = isset($tabs[$requested_tab]) ? $requested_tab : 'hero';
	$saved_notice = false;

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jvs_save_home_settings'])) {
		check_admin_referer('jvs_home_settings_nonce');
		$current = jvs_get_home_settings();
		$post = wp_unslash($_POST);

		if (isset($post['hero'])) {
			$h = $post['hero'];
			$extra_slides = array();
			if (!empty($h['slides']) && is_array($h['slides'])) {
				for ($i = 0; $i < 3; $i++) {
					$sl = $h['slides'][$i] ?? array();
					$extra_slides[] = array(
						'title'    => sanitize_text_field($sl['title'] ?? ''),
						'desc'     => sanitize_textarea_field($sl['desc'] ?? ''),
						'btn_text' => sanitize_text_field($sl['btn_text'] ?? ''),
						'btn_url'  => esc_url_raw($sl['btn_url'] ?? ''),
						'image'    => esc_url_raw($sl['image'] ?? ''),
					);
				}
			}
			$current['hero'] = array(
				'title'       => sanitize_text_field($h['title'] ?? ''),
				'desc'        => sanitize_textarea_field($h['desc'] ?? ''),
				'btn_text'    => sanitize_text_field($h['btn_text'] ?? ''),
				'btn_url'     => esc_url_raw($h['btn_url'] ?? ''),
				'image'       => esc_url_raw($h['image'] ?? ''),
				'side1_title' => sanitize_text_field($h['side1_title'] ?? ''),
				'side1_url'   => esc_url_raw($h['side1_url'] ?? ''),
				'side1_image' => esc_url_raw($h['side1_image'] ?? ''),
				'side2_title' => sanitize_text_field($h['side2_title'] ?? ''),
				'side2_url'   => esc_url_raw($h['side2_url'] ?? ''),
				'side2_image' => esc_url_raw($h['side2_image'] ?? ''),
				'slides'      => $extra_slides,
			);
		}
		if (isset($post['solutions'])) {
			$s = $post['solutions'];
			$items = array();
			for ($i = 0; $i < 4; $i++) {
				$items[] = array(
					'title' => sanitize_text_field($s['items'][$i]['title'] ?? ''),
					'desc' => sanitize_textarea_field($s['items'][$i]['desc'] ?? ''),
					'url' => esc_url_raw($s['items'][$i]['url'] ?? ''),
					'image' => esc_url_raw($s['items'][$i]['image'] ?? ''),
				);
			}
			$current['solutions'] = array(
				'heading' => sanitize_text_field($s['heading'] ?? ''),
				'items' => $items,
			);
		}
		if (isset($post['projects']) || isset($post['brands'])) {
			if (isset($post['projects'])) {
				$pr = $post['projects'];
				$items = array();
				for ($i = 0; $i < 3; $i++) {
					$items[] = array(
						'title' => sanitize_text_field($pr['items'][$i]['title'] ?? ''),
						'desc' => sanitize_textarea_field($pr['items'][$i]['desc'] ?? ''),
						'url' => esc_url_raw($pr['items'][$i]['url'] ?? ''),
						'image' => esc_url_raw($pr['items'][$i]['image'] ?? ''),
					);
				}
				$current['projects'] = array(
					'heading' => sanitize_text_field($pr['heading'] ?? ''),
					'items' => $items,
				);
			}
			if (isset($post['brands'])) {
				$br = $post['brands'];
				$items = array();
				for ($i = 0; $i < 4; $i++) {
					$items[] = array(
						'name' => sanitize_text_field($br['items'][$i]['name'] ?? ''),
						'logo' => esc_url_raw($br['items'][$i]['logo'] ?? ''),
					);
				}
				$current['brands'] = array(
					'heading' => sanitize_text_field($br['heading'] ?? ''),
					'items' => $items,
				);
			}
		}
		if (isset($post['cta']) || isset($post['jvs_hotline'])) {
			if (isset($post['cta'])) {
				$c = $post['cta'];
				$current['cta'] = array(
					'title' => sanitize_text_field($c['title'] ?? ''),
					'desc' => sanitize_textarea_field($c['desc'] ?? ''),
					'btn_text' => sanitize_text_field($c['btn_text'] ?? ''),
					'btn_url' => esc_url_raw($c['btn_url'] ?? ''),
				);
			}
			update_option('jvs_hotline', sanitize_text_field($post['jvs_hotline'] ?? ''));
			update_option('jvs_email', sanitize_email($post['jvs_email'] ?? ''));
			update_option('jvs_address', sanitize_text_field($post['jvs_address'] ?? ''));
		}

		if (isset($post['footer']) && is_array($post['footer'])) {
			$footer = $post['footer'];
			$current['footer'] = array(
				'contact_heading' => sanitize_text_field($footer['contact_heading'] ?? $current['footer']['contact_heading']),
				'links_heading' => sanitize_text_field($footer['links_heading'] ?? $current['footer']['links_heading']),
				'social_heading' => sanitize_text_field($footer['social_heading'] ?? $current['footer']['social_heading']),
				'positions' => $current['footer']['positions'],

				'logo' => esc_url_raw($footer['logo'] ?? ''),
				'description' => sanitize_textarea_field($footer['description'] ?? ''),
				'copyright' => sanitize_text_field($footer['copyright'] ?? ''),
			);
			foreach ($current['footer']['positions'] as $group => $position) {
				if (isset($footer['positions'][$group])) {
					$current['footer']['positions'][$group] = max(1, min(4, absint($footer['positions'][$group])));
				}
			}

		}

		if (isset($post['jvs_contact_form_id'])) {
			$form_id = absint($post['jvs_contact_form_id']);
			$form = $form_id ? get_post($form_id) : null;
			update_option('jvs_contact_form_id', $form && $form->post_type === 'wpforms' && $form->post_status === 'publish' ? $form_id : 0);
			update_option('jvs_contact_hours', sanitize_text_field($post['jvs_contact_hours'] ?? ''));
			update_option('jvs_contact_map_url', esc_url_raw($post['jvs_contact_map_url'] ?? ''));
			update_option('jvs_contact_form_heading', sanitize_text_field($post['jvs_contact_form_heading'] ?? ''));
			update_option('jvs_contact_form_lead', sanitize_text_field($post['jvs_contact_form_lead'] ?? ''));
			if (isset($post['jvs_news_layout'])) {
				$allowed_news = array('editorial', 'hover_zoom', 'image_overlay');
				$news_layout  = sanitize_key($post['jvs_news_layout']);
				update_option('jvs_news_layout', in_array($news_layout, $allowed_news, true) ? $news_layout : 'editorial');
				update_option('jvs_news_heading', sanitize_text_field($post['jvs_news_heading'] ?? ''));
				update_option('jvs_news_lead', sanitize_text_field($post['jvs_news_lead'] ?? ''));
			}
		}

		if (isset($post['contact_guide']) && is_array($post['contact_guide'])) {
			$guide = $post['contact_guide'];
			$defaults = jvs_get_home_defaults()['contact_guide'];
			$current_guide = $current['contact_guide'];
			$heading = sanitize_text_field($guide['heading'] ?? $current_guide['heading']);
			$items = array();
			foreach ($defaults['items'] as $i => $item) {
				$title = sanitize_text_field($guide['items'][$i]['title'] ?? $current_guide['items'][$i]['title']);
				$description = sanitize_text_field($guide['items'][$i]['description'] ?? $current_guide['items'][$i]['description']);
				$items[] = array(
					'title' => $title !== '' ? $title : $item['title'],
					'description' => $description !== '' ? $description : $item['description'],
				);
			}
			$current['contact_guide'] = array(
				'heading' => $heading !== '' ? $heading : $defaults['heading'],
				'items' => $items,
			);
		}

		if (isset($post['featured_products']) && is_array($post['featured_products'])) {
			$fp = $post['featured_products'];
			$fp_tabs = array();
			$raw_tabs = isset($fp['tabs']) && is_array($fp['tabs']) ? $fp['tabs'] : array();
			foreach ($raw_tabs as $tab_row) {
				$label = sanitize_text_field($tab_row['label'] ?? '');
				if ($label === '') {
					continue;
				}
				$slugs = array();
				if (!empty($tab_row['slugs']) && is_array($tab_row['slugs'])) {
					$slugs = array_values(array_filter(array_map('sanitize_title', $tab_row['slugs'])));
				}
				$fp_tabs[] = array(
					'label' => $label,
					'slugs' => $slugs,
				);
			}
			$current['featured_products'] = array(
				'heading' => sanitize_text_field($fp['heading'] ?? 'Sản phẩm nổi bật'),
				'tabs' => $fp_tabs,
			);
		}

		update_option('jvs_home_settings', $current);
		$saved_notice = true;
	}

	$data = jvs_get_home_settings();
	?>
	<div class="wrap">
		<h1>Cấu hình Trang chủ JVS</h1>
		<p class="description">Chỉnh sửa trực tiếp nội dung, hình ảnh và thông tin liên hệ trên trang chủ mà không cần chạm
			vào HTML/CSS. (Sản phẩm, Danh mục và Tin tức được lấy tự động từ WooCommerce &amp; Bài viết.)</p>

		<?php if ($saved_notice): ?>
			<div class="notice notice-success is-dismissible">
				<p><strong>Đã lưu thay đổi trang chủ!</strong></p>
			</div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper" style="margin-top:16px;">
			<?php foreach ($tabs as $slug => $label): ?>
				<a href="#jvs-tab-<?php echo esc_attr($slug); ?>" data-tab="<?php echo esc_attr($slug); ?>"
					class="nav-tab jvs-tab-link <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html($label); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="">
			<?php wp_nonce_field('jvs_home_settings_nonce'); ?>
			<input type="hidden" name="jvs_save_home_settings" value="1">

			<div class="jvs-tab-panel<?php echo $active_tab === 'hero' ? ' is-active' : ''; ?>" data-tab="hero">
				<?php if (true):
					$h = $data['hero']; ?>
					<h2>Banner chính (Hero Trang chủ)</h2>
					<table class="form-table">
						<tr>
							<th scope="row"><label for="hero_title">Tiêu đề chính (H1)</label></th>
							<td><input id="hero_title" type="text" class="large-text" name="hero[title]"
									value="<?php echo esc_attr($h['title']); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="hero_desc">Mô tả ngắn</label></th>
							<td><textarea id="hero_desc" class="large-text" rows="3"
									name="hero[desc]"><?php echo esc_textarea($h['desc']); ?></textarea></td>
						</tr>
						<tr>
							<th scope="row"><label for="hero_btn_text">Chữ trên nút</label></th>
							<td><input id="hero_btn_text" type="text" class="regular-text" name="hero[btn_text]"
									value="<?php echo esc_attr($h['btn_text']); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="hero_btn_url">Đường dẫn nút</label></th>
							<td><input id="hero_btn_url" type="url" class="regular-text" name="hero[btn_url]"
									value="<?php echo esc_url($h['btn_url']); ?>"></td>
						</tr>
						<?php jvs_admin_media_field('hero[image]', $h['image'], 'Ảnh nền Banner'); ?>
					</table>

					<h2>Các slide bổ sung (Tùy chọn — bỏ trống nếu không dùng)</h2>
					<p class="description">Khi nhập từ 2 slide trở lên, Banner trang chủ sẽ tự động chạy dạng Slider kèm nút chuyển trái/phải và chấm tròn.</p>
					<?php
					$extra_slides = isset($h['slides']) && is_array($h['slides']) ? $h['slides'] : array();
					for ($i = 0; $i < 3; $i++):
						$sl = wp_parse_args(
							$extra_slides[$i] ?? array(),
							array('title' => '', 'desc' => '', 'btn_text' => '', 'btn_url' => '', 'image' => '')
						);
						$is_filled = ($sl['title'] !== '' || $sl['image'] !== '');
						?>
						<details style="margin: 14px 0; padding: 12px 16px; background: #fff; border: 1px solid #dcdcde; border-radius: 6px;"<?php echo $is_filled ? ' open' : ''; ?>>
							<summary style="cursor: pointer; font-weight: 600; font-size: 14px;">
								Slide <?php echo (int) ($i + 2); ?><?php echo $sl['title'] !== '' ? ' — ' . esc_html($sl['title']) : ' (Chưa kích hoạt)'; ?>
							</summary>
							<table class="form-table" style="margin-top: 8px;">
								<tr>
									<th scope="row"><label>Tiêu đề</label></th>
									<td><input type="text" class="large-text" name="hero[slides][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr($sl['title']); ?>" placeholder="Ví dụ: Giải pháp phòng học thông minh..."></td>
								</tr>
								<tr>
									<th scope="row"><label>Mô tả ngắn</label></th>
									<td><textarea class="large-text" rows="2" name="hero[slides][<?php echo (int) $i; ?>][desc]"><?php echo esc_textarea($sl['desc']); ?></textarea></td>
								</tr>
								<tr>
									<th scope="row"><label>Chữ trên nút</label></th>
									<td><input type="text" class="regular-text" name="hero[slides][<?php echo (int) $i; ?>][btn_text]" value="<?php echo esc_attr($sl['btn_text']); ?>" placeholder="Xem giải pháp"></td>
								</tr>
								<tr>
									<th scope="row"><label>Đường dẫn nút</label></th>
									<td><input type="url" class="regular-text" name="hero[slides][<?php echo (int) $i; ?>][btn_url]" value="<?php echo esc_url($sl['btn_url']); ?>" placeholder="<?php echo esc_attr(home_url('/giai-phap/')); ?>"></td>
								</tr>
								<?php jvs_admin_media_field('hero[slides][' . $i . '][image]', $sl['image'], 'Ảnh nền Slide ' . ($i + 2)); ?>
							</table>
						</details>
					<?php endfor; ?>

				<?php endif; ?>
			</div>
			<div class="jvs-tab-panel<?php echo $active_tab === 'solutions' ? ' is-active' : ''; ?>" data-tab="solutions">
				<?php if (true):
					$s = $data['solutions']; ?>
					<h2>Giải pháp theo nhu cầu</h2>
					<table class="form-table">
						<tr>
							<th scope="row"><label>Tiêu đề mục</label></th>
							<td><input type="text" class="regular-text" name="solutions[heading]"
									value="<?php echo esc_attr($s['heading']); ?>"></td>
						</tr>
						<?php foreach ($s['items'] as $i => $item): ?>
							<tr>
								<th colspan="2">
									<h3 style="margin:8px 0 0;">Thẻ giải pháp <?php echo (int) ($i + 1); ?></h3>
								</th>
							</tr>
							<tr>
								<th scope="row"><label>Tiêu đề</label></th>
								<td><input type="text" class="regular-text" name="solutions[items][<?php echo (int) $i; ?>][title]"
										value="<?php echo esc_attr($item['title']); ?>"></td>
							</tr>
							<tr>
								<th scope="row"><label>Mô tả</label></th>
								<td><textarea class="large-text" rows="2"
										name="solutions[items][<?php echo (int) $i; ?>][desc]"><?php echo esc_textarea($item['desc']); ?></textarea>
								</td>
							</tr>
							<tr>
								<th scope="row"><label>Đường dẫn</label></th>
								<td><input type="url" class="regular-text" name="solutions[items][<?php echo (int) $i; ?>][url]"
										value="<?php echo esc_url($item['url']); ?>"></td>
							</tr>
							<?php jvs_admin_media_field('solutions[items][' . $i . '][image]', $item['image'], 'Ảnh minh họa'); ?>
						<?php endforeach; ?>
					</table>

				<?php endif; ?>
			</div>
			<div class="jvs-tab-panel<?php echo $active_tab === 'projects' ? ' is-active' : ''; ?>" data-tab="projects">
				<?php if (true):
					$pr = $data['projects'];
					$br = $data['brands']; ?>
					<h2>Dự án tiêu biểu (3 thẻ)</h2>
					<table class="form-table">
						<tr>
							<th scope="row"><label>Tiêu đề mục</label></th>
							<td><input type="text" class="regular-text" name="projects[heading]"
									value="<?php echo esc_attr($pr['heading']); ?>"></td>
						</tr>
						<?php foreach ($pr['items'] as $i => $item): ?>
							<tr>
								<th scope="row"><label>Dự án <?php echo (int) ($i + 1); ?> - Tên</label></th>
								<td><input type="text" class="large-text" name="projects[items][<?php echo (int) $i; ?>][title]"
										value="<?php echo esc_attr($item['title']); ?>"></td>
							</tr>
							<tr>
								<th scope="row"><label>Dự án <?php echo (int) ($i + 1); ?> - Mô tả ngắn</label></th>
								<td><textarea class="large-text" rows="2" name="projects[items][<?php echo (int) $i; ?>][desc]"><?php echo esc_textarea($item['desc'] ?? ''); ?></textarea></td>
							</tr>
							<tr>
								<th scope="row"><label>Dự án <?php echo (int) $i + 1; ?> - Đường dẫn</label></th>
								<td><input type="url" class="regular-text" name="projects[items][<?php echo (int) $i; ?>][url]"
										value="<?php echo esc_url($item['url']); ?>"></td>
							</tr>
							<?php jvs_admin_media_field('projects[items][' . $i . '][image]', $item['image'], 'Dự án ' . ($i + 1) . ' - Ảnh'); ?>
						<?php endforeach; ?>
					</table>

					<h2>Thương hiệu phân phối (4 logo)</h2>
					<table class="form-table">
						<tr>
							<th scope="row"><label>Tiêu đề mục</label></th>
							<td><input type="text" class="regular-text" name="brands[heading]"
									value="<?php echo esc_attr($br['heading']); ?>"></td>
						</tr>
						<?php foreach ($br['items'] as $i => $item): ?>
							<tr>
								<th scope="row"><label>Thương hiệu <?php echo (int) ($i + 1); ?></label></th>
								<td><input type="text" class="regular-text" name="brands[items][<?php echo (int) $i; ?>][name]"
										value="<?php echo esc_attr($item['name']); ?>"></td>
							</tr>
							<?php jvs_admin_media_field('brands[items][' . $i . '][logo]', $item['logo'], 'Logo ' . ($i + 1)); ?>
						<?php endforeach; ?>
					</table>

				<?php endif; ?>
			</div>
			<div class="jvs-tab-panel<?php echo $active_tab === 'contact' ? ' is-active' : ''; ?>" data-tab="contact">
				<?php if (true):
					$c = $data['cta']; ?>
					<h2>Dải liên hệ nền đỏ (Cuối trang chủ)</h2>
					<table class="form-table">
						<tr>
							<th scope="row"><label>Tiêu đề</label></th>
							<td><input type="text" class="large-text" name="cta[title]"
									value="<?php echo esc_attr($c['title']); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label>Mô tả ngắn</label></th>
							<td><textarea class="large-text" rows="2"
									name="cta[desc]"><?php echo esc_textarea($c['desc']); ?></textarea></td>
						</tr>
						<tr>
							<th scope="row"><label>Chữ trên nút chính</label></th>
							<td><input type="text" class="regular-text" name="cta[btn_text]"
									value="<?php echo esc_attr($c['btn_text']); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label>Đường dẫn nút chính</label></th>
							<td><input type="url" class="regular-text" name="cta[btn_url]"
									value="<?php echo esc_url($c['btn_url']); ?>"></td>
						</tr>
					</table>

					<h2>Thông tin liên hệ chung (Header, CTA &amp; Footer)</h2>
					<table class="form-table">
						<tr>
							<th scope="row"><label for="jvs_hotline">Hotline</label></th>
							<td><input id="jvs_hotline" type="text" class="regular-text" name="jvs_hotline"
									value="<?php echo esc_attr(get_option('jvs_hotline', '')); ?>"
									placeholder="Để trống nếu chưa công bố"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_email">Email liên hệ</label></th>
							<td><input id="jvs_email" type="email" class="regular-text" name="jvs_email"
									value="<?php echo esc_attr(get_option('jvs_email', '')); ?>"
									placeholder="Ví dụ: contact@jvs.vn"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_address">Địa chỉ</label></th>
							<td><input id="jvs_address" type="text" class="large-text" name="jvs_address"
									value="<?php echo esc_attr(get_option('jvs_address', '24 Giải Phóng, Phường Tân Sơn Nhất, TP.HCM')); ?>"
									placeholder="24 Giải Phóng, Phường Tân Sơn Nhất, TP.HCM"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_contact_hours">Giờ làm việc</label></th>
							<td><input id="jvs_contact_hours" name="jvs_contact_hours" type="text" class="large-text"
									value="<?php echo esc_attr(get_option('jvs_contact_hours', '')); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_news_layout">Kiểu hiển thị trang Tin tức (/tin-tuc/)</label></th>
							<td>
								<?php $current_news_layout = get_option('jvs_news_layout', 'editorial'); ?>
								<select id="jvs_news_layout" name="jvs_news_layout">
									<option value="editorial" <?php selected($current_news_layout, 'editorial'); ?>>Mẫu 1: Editorial 3 cột (1 bài ảnh nổi bật + 2 cột danh sách)</option>
									<option value="hover_zoom" <?php selected($current_news_layout, 'hover_zoom'); ?>>Mẫu 2: Lưới 2 cột Hover Zoom + gạch chân + nhãn chuyên mục</option>
									<option value="image_overlay" <?php selected($current_news_layout, 'image_overlay'); ?>>Mẫu 3: Lưới 2 cột Image Overlay (tác giả + tiêu đề trên ảnh)</option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_news_heading">Tiêu đề trang Tin tức</label></th>
							<td><input id="jvs_news_heading" name="jvs_news_heading" type="text" class="regular-text"
									value="<?php echo esc_attr(get_option('jvs_news_heading', 'Tin tức & Tư vấn')); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_news_lead">Mô tả trang Tin tức</label></th>
							<td><input id="jvs_news_lead" name="jvs_news_lead" type="text" class="large-text"
									value="<?php echo esc_attr(get_option('jvs_news_lead', 'Cập nhật xu hướng công nghệ giáo dục, giải pháp phòng họp thông minh và văn phòng số từ JVS.')); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_contact_map_url">Link nhúng Google Maps</label></th>
							<td>
								<input id="jvs_contact_map_url" name="jvs_contact_map_url" type="url" class="large-text"
									value="<?php echo esc_attr(get_option('jvs_contact_map_url', '')); ?>"
									placeholder="https://www.google.com/maps/embed?pb=...">
								<p class="description">Dán URL thuộc tính <code>src</code> từ Google Maps &rarr; Chia sẻ &rarr; Nhúng bản đồ. Nếu để trống sẽ tự tạo bản đồ theo Địa chỉ ở trên.</p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_contact_form_heading">Tiêu đề khối Form</label></th>
							<td><input id="jvs_contact_form_heading" name="jvs_contact_form_heading" type="text" class="regular-text"
									value="<?php echo esc_attr(get_option('jvs_contact_form_heading', 'Gửi yêu cầu tư vấn')); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_contact_form_lead">Mô tả khối Form</label></th>
							<td><input id="jvs_contact_form_lead" name="jvs_contact_form_lead" type="text" class="large-text"
									value="<?php echo esc_attr(get_option('jvs_contact_form_lead', 'Để lại thông tin bên dưới, đội ngũ JVS sẽ liên hệ tư vấn và báo giá nhanh chóng.')); ?>"></td>
						</tr>
						<tr>
							<th scope="row"><label for="jvs_contact_form_id">Biểu mẫu trang Liên hệ</label></th>
							<td>
								<select id="jvs_contact_form_id" name="jvs_contact_form_id">
									<option value="0">Dùng biểu mẫu gắn sẵn trong trang, nếu có</option>
									<?php foreach (get_posts(array('post_type' => 'wpforms', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC')) as $form): ?>
										<option value="<?php echo esc_attr($form->ID); ?>" <?php selected(get_option('jvs_contact_form_id', 0), $form->ID); ?>>
											<?php echo esc_html(get_the_title($form)); ?>
										</option>
									<?php endforeach; ?>
								</select>
								<p class="description"><a
										href="<?php echo esc_url(admin_url('admin.php?page=wpforms-overview')); ?>">Quản lý
										trường, thông báo và địa chỉ nhận trong WPForms</a></p>
							</td>
						</tr>
					</table>

					<?php $guide = $data['contact_guide']; ?>
					<h2>Thông tin cần chuẩn bị</h2>
					<p class="description">Nội dung hiển thị cạnh biểu mẫu trên trang Liên hệ. Xóa nội dung một ô để dùng lại
						nội dung mặc định của ô đó.</p>
					<table class="form-table">
						<tr>
							<th scope="row"><label for="jvs-contact-guide-heading">Tiêu đề khối</label></th>
							<td><input type="text" class="large-text" id="jvs-contact-guide-heading"
									name="contact_guide[heading]" value="<?php echo esc_attr($guide['heading']); ?>"></td>
						</tr>
						<?php foreach ($guide['items'] as $i => $item): ?>
							<tr>
								<th scope="row"><label for="jvs-contact-guide-title-<?php echo (int) $i; ?>">Tiêu đề mục
										<?php echo (int) ($i + 1); ?></label></th>
								<td><input type="text" class="large-text" id="jvs-contact-guide-title-<?php echo (int) $i; ?>"
										name="contact_guide[items][<?php echo (int) $i; ?>][title]"
										value="<?php echo esc_attr($item['title']); ?>"></td>
							</tr>
							<tr>
								<th scope="row"><label for="jvs-contact-guide-description-<?php echo (int) $i; ?>">Mô tả mục
										<?php echo (int) ($i + 1); ?></label></th>
								<td><textarea class="large-text" rows="2" id="jvs-contact-guide-description-<?php echo (int) $i; ?>"
										name="contact_guide[items][<?php echo (int) $i; ?>][description]"><?php echo esc_textarea($item['description']); ?></textarea>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				<?php endif; ?>

			</div>
			<div class="jvs-tab-panel<?php echo $active_tab === 'footer' ? ' is-active' : ''; ?>" data-tab="footer">
				<h2>Footer toàn website</h2>
				<p class="description">Số nhỏ xuất hiện trước, từ trái sang phải trên desktop và từ trên xuống dưới trên
					điện thoại. Khi trùng số, dùng thứ tự mặc định trong bảng.</p>
				<table class="form-table">
					<?php foreach (array('brand' => 'Nhận diện JVS', 'contact' => 'Thông tin liên hệ', 'links' => 'Danh mục và hỗ trợ', 'social' => 'Kênh kết nối') as $group => $label): ?>
						<tr>
							<th scope="row"><label
									for="jvs-footer-order-<?php echo esc_attr($group); ?>"><?php echo esc_html($label); ?></label>
							</th>
							<td><input type="number" min="1" max="4" step="1"
									id="jvs-footer-order-<?php echo esc_attr($group); ?>"
									name="footer[positions][<?php echo esc_attr($group); ?>]"
									value="<?php echo esc_attr($data['footer']['positions'][$group]); ?>"></td>
						</tr>
					<?php endforeach; ?>
				</table>
				<h3>Nhận diện JVS</h3>
				<table class="form-table">
					<?php jvs_admin_media_field('footer[logo]', $data['footer']['logo'], 'Logo Footer'); ?>
					<tr>
						<th scope="row"><label for="jvs-footer-description">Giới thiệu ngắn</label></th>
						<td><textarea id="jvs-footer-description" name="footer[description]" class="large-text"
								rows="3"><?php echo esc_textarea($data['footer']['description']); ?></textarea></td>
					</tr>
				</table>
				<h3>Tiêu đề các nhóm</h3>
				<table class="form-table">
					<?php foreach (array('contact_heading' => 'Thông tin liên hệ', 'links_heading' => 'Danh mục và hỗ trợ', 'social_heading' => 'Kênh kết nối') as $field => $label): ?>
						<tr>
							<th scope="row"><label
									for="jvs-footer-<?php echo esc_attr($field); ?>"><?php echo esc_html($label); ?></label>
							</th>
							<td><input id="jvs-footer-<?php echo esc_attr($field); ?>"
									name="footer[<?php echo esc_attr($field); ?>]" class="regular-text"
									value="<?php echo esc_attr($data['footer'][$field]); ?>"></td>
						</tr>
					<?php endforeach; ?>
				</table>
				<p><a href="<?php echo esc_url(admin_url('admin.php?page=jvs-home-settings&tab=contact')); ?>">Sửa hotline,
						email, địa chỉ và nút báo giá</a></p>
				<p><a href="<?php echo esc_url(admin_url('nav-menus.php?action=locations')); ?>">Gán menu liên kết và kênh
						kết nối cho Footer</a></p>
				<h3>Bản quyền</h3>
				<table class="form-table">
					<tr>
						<th scope="row"><label for="jvs-footer-copyright">Nội dung bản quyền</label></th>
						<td>
							<input id="jvs-footer-copyright" name="footer[copyright]" class="large-text"
								value="<?php echo esc_attr($data['footer']['copyright']); ?>">
							<p class="description">Năm được cập nhật tự động.</p>
						</td>
					</tr>
				</table>

			</div>

			<?php
			$fp_data = $data['featured_products'] ?? jvs_get_home_defaults()['featured_products'];
			$fp_tabs = isset($fp_data['tabs']) && is_array($fp_data['tabs']) ? $fp_data['tabs'] : array();
			$all_cats = taxonomy_exists('product_cat') ? get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC')) : array();
			if (is_wp_error($all_cats)) {
				$all_cats = array();
			}
			?>
			<div class="jvs-tab-panel <?php echo $active_tab === 'featured_products' ? 'is-active' : ''; ?>"
				data-tab="featured_products">
				<table class="form-table">
					<tr>
						<th scope="row"><label for="jvs-fp-heading">Tiêu đề mục</label></th>
						<td>
							<input id="jvs-fp-heading" type="text" class="regular-text" name="featured_products[heading]"
								value="<?php echo esc_attr($fp_data['heading'] ?? 'Sản phẩm nổi bật'); ?>">
						</td>
					</tr>
				</table>

				<h3>Các Tab lọc sản phẩm (Tab "Tất cả" luôn hiển thị đầu tiên tự động)</h3>
				<p class="description">Thêm, sửa, xóa các tab lọc hiển thị ngay dưới tiêu đề "Sản phẩm nổi bật" trên trang
					chủ và tick chọn danh mục WooCommerce thuộc từng tab.</p>

				<div id="jvs-fp-tabs-list" style="margin-top:14px;">
					<?php foreach ($fp_tabs as $idx => $fp_tab):
						$selected_slugs = isset($fp_tab['slugs']) && is_array($fp_tab['slugs']) ? $fp_tab['slugs'] : array();
						?>
						<div class="jvs-fp-tab-row"
							style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:14px 16px;margin-bottom:14px;">
							<div
								style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px;flex-wrap:wrap;">
								<label style="font-weight:600;">
									Tên Tab:
									<input type="text" class="regular-text"
										name="featured_products[tabs][<?php echo (int) $idx; ?>][label]"
										value="<?php echo esc_attr($fp_tab['label'] ?? ''); ?>"
										placeholder="Ví dụ: Máy photocopy">
								</label>
								<button type="button" class="button jvs-fp-remove-tab"
									style="color:#b32d2e;border-color:#b32d2e;">Xóa Tab</button>
							</div>
							<div style="font-weight:500;margin-bottom:6px;">Danh mục sản phẩm thuộc Tab này:</div>
							<div
								style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:6px 12px;max-height:190px;overflow-y:auto;padding:10px;border:1px solid #e2e4e7;border-radius:4px;background:#f8f9fa;">
								<?php foreach ($all_cats as $cat): ?>
									<label style="display:flex;align-items:center;gap:6px;font-size:12.5px;">
										<input type="checkbox" name="featured_products[tabs][<?php echo (int) $idx; ?>][slugs][]"
											value="<?php echo esc_attr($cat->slug); ?>" <?php checked(in_array($cat->slug, $selected_slugs, true)); ?>>
										<span><?php echo esc_html($cat->name); ?> (<?php echo (int) $cat->count; ?>)</span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<p>
					<button type="button" class="button button-secondary" id="jvs-fp-add-tab">+ Thêm Tab mới</button>
				</p>

				<template id="jvs-fp-tab-template">
					<div class="jvs-fp-tab-row"
						style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:14px 16px;margin-bottom:14px;">
						<div
							style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px;flex-wrap:wrap;">
							<label style="font-weight:600;">
								Tên Tab:
								<input type="text" class="regular-text" name="featured_products[tabs][__INDEX__][label]"
									value="" placeholder="Ví dụ: Màn hình tương tác">
							</label>
							<button type="button" class="button jvs-fp-remove-tab"
								style="color:#b32d2e;border-color:#b32d2e;">Xóa Tab</button>
						</div>
						<div style="font-weight:500;margin-bottom:6px;">Danh mục sản phẩm thuộc Tab này:</div>
						<div
							style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:6px 12px;max-height:190px;overflow-y:auto;padding:10px;border:1px solid #e2e4e7;border-radius:4px;background:#f8f9fa;">
							<?php foreach ($all_cats as $cat): ?>
								<label style="display:flex;align-items:center;gap:6px;font-size:12.5px;">
									<input type="checkbox" name="featured_products[tabs][__INDEX__][slugs][]"
										value="<?php echo esc_attr($cat->slug); ?>">
									<span><?php echo esc_html($cat->name); ?> (<?php echo (int) $cat->count; ?>)</span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				</template>
			</div>

			<input type="hidden" name="jvs_active_tab" id="jvs-active-tab" value="<?php echo esc_attr($active_tab); ?>">
			<?php submit_button('Lưu tất cả thay đổi'); ?>
		</form>
	</div>
	<?php
}

/**
 * Instant client-side tab switching for the JVS settings page (no page reload).
 */
add_action('admin_footer-toplevel_page_jvs-home-settings', function () {
	?>
	<style>
		.jvs-tab-panel {
			display: none;
		}

		.jvs-tab-panel.is-active {
			display: block;
		}
	</style>
	<script>
		(function () {
			var links = document.querySelectorAll('.jvs-tab-link');
			var panels = document.querySelectorAll('.jvs-tab-panel');
			var hidden = document.getElementById('jvs-active-tab');
			function show(tab) {
				links.forEach(function (l) { l.classList.toggle('nav-tab-active', l.dataset.tab === tab); });
				panels.forEach(function (p) { p.classList.toggle('is-active', p.dataset.tab === tab); });
				if (hidden) { hidden.value = tab; }
			}
			links.forEach(function (l) {
				l.addEventListener('click', function (e) { e.preventDefault(); show(l.dataset.tab); });
			});

			var fpList = document.getElementById('jvs-fp-tabs-list');
			var fpAddBtn = document.getElementById('jvs-fp-add-tab');
			var fpTpl = document.getElementById('jvs-fp-tab-template');
			if (fpList && fpAddBtn && fpTpl) {
				var nextIdx = fpList.querySelectorAll('.jvs-fp-tab-row').length;
				fpAddBtn.addEventListener('click', function () {
					var html = fpTpl.innerHTML.replace(/__INDEX__/g, String(nextIdx++));
					var wrap = document.createElement('div');
					wrap.innerHTML = html.trim();
					fpList.appendChild(wrap.firstElementChild);
				});
				fpList.addEventListener('click', function (e) {
					if (e.target && e.target.classList.contains('jvs-fp-remove-tab')) {
						var row = e.target.closest('.jvs-fp-tab-row');
						if (row) { row.remove(); }
					}
				});
			}
		})();
	</script>
	<?php
});

add_action('after_setup_theme', function () {
	register_nav_menus(array(
		'jvs-footer-links' => 'JVS Footer — Danh mục và hỗ trợ',
		'jvs-footer-social' => 'JVS Footer — Kênh kết nối',
	));
});
