<?php
/** Editorial content for the existing JVS landing page templates. */
if (!defined('ABSPATH')) {
	exit;
}

function jvs_content_types() {
	return array('jvs_solution' => 'Giải pháp', 'jvs_service' => 'Dịch vụ', 'jvs_project' => 'Dự án');
}

function jvs_content_locations($type) {
	$locations = array(
		'jvs_solution' => array('solutions' => 'Danh sách giải pháp'),
		'jvs_service' => array('services' => 'Danh sách dịch vụ'),
		'jvs_project' => array('projects' => 'Danh sách dự án', 'featured' => 'Công trình tiêu biểu', 'related' => 'Công trình liên quan trên trang Giải pháp'),
	);
	return $locations[$type] ?? array();
}

add_action('init', function () {
	foreach (jvs_content_types() as $type => $label) {
		register_post_type($type, array(
			'labels' => array('name' => $label, 'singular_name' => $label, 'add_new_item' => 'Thêm ' . mb_strtolower($label), 'edit_item' => 'Chỉnh sửa ' . mb_strtolower($label)),
			'public' => false,
			'show_ui' => true,
			'rewrite' => false,
			'query_var' => false,
			'menu_icon' => 'dashicons-portfolio',
			'supports' => array('title', 'thumbnail', 'page-attributes'),
		));
	}
});

function jvs_content_legacy_cards($section) {
	$defaults = jvs_content_defaults()[$section] ?? array();
	$saved = get_option('jvs_content_cards', array());
	foreach ($defaults as $index => &$card) {
		$overrides = $saved[$section][$index] ?? array();
		$card = array_replace($card, $overrides);
		if (isset($overrides['title'])) {
			$card['alt'] = $card['title'];
		}
	}
	unset($card);
	return $defaults;
}

// Keep the old pages functional until all records have been migrated.
add_action('admin_init', function () {
	if (get_option('jvs_editorial_migrated') || !current_user_can('manage_options')) {
		return;
	}

	global $wpdb;
	$lock = 'jvs_editorial_' . md5($wpdb->options);
	if ('1' !== (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock))) {
		return;
	}

	try {
		if (get_option('jvs_editorial_migrated')) {
			return;
		}

		foreach (jvs_content_types() as $type => $label) {
			foreach (jvs_content_locations($type) as $section => $location) {
				foreach (jvs_content_legacy_cards($section) as $index => $card) {
					$source = $section . '-' . $index;
					$existing = get_posts(array(
						'post_type' => $type,
						'post_status' => array_values(get_post_stati()),
						'meta_key' => '_jvs_source',
						'meta_value' => $source,
						'fields' => 'ids',
						'numberposts' => 1,
					));
					if ($existing) {
						continue;
					}

					$id = wp_insert_post(wp_slash(array(
						'post_type' => $type,
						'post_status' => 'publish',
						'post_title' => $card['title'],
						'menu_order' => $index,
						'meta_input' => array('_jvs_source' => $source, '_jvs_location' => $section, '_jvs_card' => $card),
					)), true);
					if (is_wp_error($id) || !$id) {
						return;
					}
				}
			}
		}
		update_option('jvs_editorial_migrated', 1);
	} finally {
		$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
	}
});

function jvs_content_cards($section) {
	if (!get_option('jvs_editorial_migrated')) {
		return jvs_content_legacy_cards($section);
	}

	$cards = array();
	foreach (jvs_content_types() as $type => $label) {
		if (!isset(jvs_content_locations($type)[$section])) {
			continue;
		}
		$posts = get_posts(array(
			'post_type' => $type,
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby' => array('menu_order' => 'ASC', 'ID' => 'ASC'),
		));
		foreach ($posts as $post) {
			$locations    = jvs_content_locations($type);
			$raw_location = get_post_meta($post->ID, '_jvs_location', true);
			$stored       = get_post_meta($post->ID, '_jvs_card', true);
			if ('' === $raw_location && !is_array($stored)) {
				continue;
			}
			$location = $raw_location ?: array_key_first($locations);
			if ($section !== $location) {
				continue;
			}
			$card = array_merge(array_fill_keys(array_keys(jvs_content_fields($type)), ''), (array) $stored);
			$card['alt'] = ($card['title'] ?? '') === $post->post_title ? ($card['alt'] ?? $post->post_title) : $post->post_title;
			$card['title'] = $post->post_title;
			$card['image'] = get_the_post_thumbnail_url($post, 'full') ?: $card['image'];
			$card['slug'] = $card['slug'] ?? $post->post_name;
			if ('' === $card['url']) {
				$card['url'] = 'projects' === $section
					? add_query_arg('chi-tiet', $card['slug'], home_url('/du-an/'))
					: home_url('/lien-he/');
			}
			$cards[] = $card;
		}
	}
	return $cards;
}

function jvs_content_fields($type) {
	$fields = array('desc' => 'Mô tả', 'image' => 'Đường dẫn ảnh (dùng khi chưa chọn ảnh đại diện)', 'url' => 'Đường dẫn nút');
	if ('jvs_project' === $type) {
		$fields += array('badge' => 'Nhãn', 'group' => 'Nhóm lọc', 'overview' => 'Tổng quan', 'scope' => 'Phạm vi triển khai', 'equipment' => 'Thiết bị');
	}
	return $fields;
}

add_action('add_meta_boxes', function ($type) {
	if (isset(jvs_content_types()[$type])) {
		add_meta_box('jvs-card', 'Nội dung hiển thị', 'jvs_content_meta_box', $type, 'normal', 'high');
	}
});

function jvs_content_meta_box($post) {
	$card = (array) get_post_meta($post->ID, '_jvs_card', true);
	$locations = jvs_content_locations($post->post_type);
	$location = get_post_meta($post->ID, '_jvs_location', true) ?: array_key_first($locations);
	wp_nonce_field('jvs_save_card', 'jvs_card_nonce');
	?>
	<p>Đặt tên trong ô Tiêu đề, chọn ảnh đại diện hoặc nhập đường dẫn ảnh, rồi Xuất bản để hiển thị trên trang.</p>
	<?php if (count($locations) > 1) : ?>
		<p><label for="jvs-location">Vị trí hiển thị</label>
			<select id="jvs-location" name="jvs_location">
				<?php foreach ($locations as $key => $label) : ?>
					<option value="<?php echo esc_attr($key); ?>" <?php selected($location, $key); ?>><?php echo esc_html($label); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
	<?php endif; ?>
	<?php foreach (jvs_content_fields($post->post_type) as $field => $label) : ?>
		<p>
			<label for="jvs-card-<?php echo esc_attr($field); ?>"><?php echo esc_html($label); ?></label><br>
			<?php if ('group' === $field) : ?>
				<select id="jvs-card-group" name="jvs_card[group]">
					<?php foreach (array('' => 'Chưa chọn', 'giao-duc' => 'Giáo dục', 'phong-hop' => 'Phòng họp', 'an-ninh' => 'An ninh') as $key => $group) : ?>
						<option value="<?php echo esc_attr($key); ?>" <?php selected($card['group'] ?? '', $key); ?>><?php echo esc_html($group); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif (in_array($field, array('desc', 'overview', 'scope', 'equipment'), true)) : ?>
				<textarea class="large-text" rows="3" id="jvs-card-<?php echo esc_attr($field); ?>" name="jvs_card[<?php echo esc_attr($field); ?>]"><?php echo esc_textarea($card[$field] ?? ''); ?></textarea>
			<?php else : ?>
				<input class="large-text" id="jvs-card-<?php echo esc_attr($field); ?>" name="jvs_card[<?php echo esc_attr($field); ?>]" value="<?php echo esc_attr($card[$field] ?? ''); ?>">
			<?php endif; ?>
		</p>
	<?php endforeach;
}

add_action('save_post', function ($id, $post) {
	if (!isset(jvs_content_types()[$post->post_type]) || wp_is_post_revision($id) || wp_is_post_autosave($id) ||
		!isset($_POST['jvs_card_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['jvs_card_nonce'])), 'jvs_save_card') ||
		!current_user_can('edit_post', $id)) {
		return;
	}

	$input = wp_unslash($_POST['jvs_card'] ?? array());
	$card = (array) get_post_meta($id, '_jvs_card', true);
	foreach (jvs_content_fields($post->post_type) as $field => $label) {
		$value = $input[$field] ?? null;
		if (!is_string($value)) {
			continue;
		}
		$card[$field] = in_array($field, array('image', 'url'), true)
			? esc_url_raw($value, array('http', 'https'))
			: sanitize_textarea_field($value);
	}
	update_post_meta($id, '_jvs_card', wp_slash($card));

	$locations = jvs_content_locations($post->post_type);
	$location = sanitize_key(wp_unslash($_POST['jvs_location'] ?? ''));
	if (isset($locations[$location])) {
		update_post_meta($id, '_jvs_location', $location);
	}
}, 10, 2);

function jvs_content_defaults() {
	$jvs_settings = jvs_get_home_settings();
	$jvs_sol_items = $jvs_settings['solutions']['items'] ?? array();
	$jvs_proj_items = $jvs_settings['projects']['items'] ?? array();
	$jvs_projects_url = home_url('/du-an/');
	$jvs_uploads_url = content_url('/uploads/2026/12');
	$jvs_contact_url = home_url('/lien-he/');
	return array(
		'solutions' => array(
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
),
		'projects' => array(
	array(
		'slug'      => 'truong-tieu-hoc-hoang-van-thu',
		'url'       => add_query_arg('chi-tiet', 'truong-tieu-hoc-hoang-van-thu', $jvs_projects_url),
		'group'     => 'giao-duc',
		'badge'     => 'Giáo dục',
		'title'     => 'Khối phòng học tương tác Trường Tiểu học Hoàng Văn Thụ',
		'desc'      => 'Hạng mục: Màn hình tương tác & phần mềm giảng dạy đồng bộ.',
		'overview'  => 'Trang bị hệ thống màn hình tương tác thông minh kết hợp bảng trượt ngang truyền thống, giúp giáo viên giảng dạy trực quan và bảo vệ mắt học sinh trong suốt tiết học.',
		'scope'     => 'Khảo sát phòng học, lắp đặt màn hình tương tác tích hợp bảng trượt và tập huấn giáo viên.',
		'equipment' => 'Màn hình tương tác 75", bảng trượt đồng bộ, phần mềm giảng dạy.',
		'image'     => $jvs_uploads_url . '/jvs-du-an-tieu-hoc-hoang-van-thu.jpg',
		'alt'       => 'Khối phòng học tương tác Trường Tiểu học Hoàng Văn Thụ',
	),
	array(
		'slug'      => 'phong-hop-chubb-viet-nam',
		'url'       => add_query_arg('chi-tiet', 'phong-hop-chubb-viet-nam', $jvs_projects_url),
		'group'     => 'phong-hop',
		'badge'     => 'Phòng họp',
		'title'     => 'Phòng họp điều hành & văn phòng số Chubb Việt Nam',
		'desc'      => 'Hạng mục: Họp trực tuyến 4K, hiển thị lớn và trình chiếu không dây.',
		'overview'  => 'Triển khai phòng họp điều hành chuẩn doanh nghiệp với màn hình hiển thị kép độ phân giải 4K, kết nối họp trực tuyến đa điểm cầu và chia sẻ nội dung không dây nhanh chóng.',
		'scope'     => 'Tư vấn cấu hình AV, lắp đặt hệ thống hiển thị kép và cân chỉnh âm thanh phòng họp.',
		'equipment' => 'Màn hình hiển thị chuyên dụng 4K, thiết bị họp trực tuyến, bộ trình chiếu không dây.',
		'image'     => $jvs_uploads_url . '/jvs-du-an-chubb-viet-nam.jpg',
		'alt'       => 'Phòng họp điều hành Chubb Việt Nam',
	),
	array(
		'slug'      => 'dai-hoc-y-duoc',
		'url'       => add_query_arg('chi-tiet', 'dai-hoc-y-duoc', $jvs_projects_url),
		'group'     => 'giao-duc',
		'badge'     => 'Giáo dục',
		'title'     => 'Hệ thống màn hình & máy chiếu Đại học Y Dược',
		'desc'      => 'Hạng mục: Máy chiếu laser gần, bảng tương tác và hạ tầng âm thanh.',
		'overview'  => 'Cung cấp và lắp đặt hệ thống trình chiếu độ sáng cao và màn hình tương tác 86" cho khối giảng đường lớn, đảm bảo hiển thị sắc nét từ mọi vị trí ngồi của sinh viên.',
		'scope'     => 'Khảo sát giảng đường, thi công đi dây âm tường, lắp đặt thiết bị và nghiệm thu bàn giao.',
		'equipment' => 'Màn hình tương tác Eiki 86", máy chiếu laser, hệ thống âm thanh giảng đường.',
		'image'     => $jvs_uploads_url . '/jvs-du-an-truong-hoc-eiki-86.jpg',
		'alt'       => 'Hệ thống màn hình và máy chiếu Đại học Y Dược',
	),
	array(
		'slug'      => 'van-phong-so-ricoh-im',
		'url'       => add_query_arg('chi-tiet', 'van-phong-so-ricoh-im', $jvs_projects_url),
		'group'     => 'phong-hop',
		'badge'     => 'Phòng họp',
		'title'     => 'Hệ thống in ấn & văn phòng số doanh nghiệp',
		'desc'      => 'Hạng mục: Thiết bị đa chức năng Ricoh IM Series và quản lý tài liệu.',
		'overview'  => 'Chuẩn hóa hạ tầng in ấn, sao chụp và quét tài liệu tập trung cho khối văn phòng với dòng máy đa chức năng Ricoh IM Series tích hợp bảo mật người dùng.',
		'scope'     => 'Đánh giá lưu lượng in ấn, cung cấp thiết bị Ricoh IM Series và cấu hình phân quyền.',
		'equipment' => 'Máy photocopy đa chức năng Ricoh IM Series, giải pháp xác thực người dùng.',
		'image'     => $jvs_uploads_url . '/ricoh-im-series-van-phong-so.webp',
		'alt'       => 'Hệ thống in ấn và văn phòng số doanh nghiệp',
	),
	array(
		'slug'      => 'camera-giam-sat-toa-nha',
		'url'       => add_query_arg('chi-tiet', 'camera-giam-sat-toa-nha', $jvs_projects_url),
		'group'     => 'an-ninh',
		'badge'     => 'An ninh',
		'title'     => 'Hệ thống camera giám sát khuôn viên & tòa nhà',
		'desc'      => 'Hạng mục: Camera IP tập trung và kiểm soát ra vào tòa nhà.',
		'overview'  => 'Xây dựng hệ thống giám sát an ninh 24/7 cho khu vực hành lang, cổng ra vào và bãi xe với camera IP độ phân giải cao kết hợp đầu ghi lưu trữ tập trung.',
		'scope'     => 'Khảo sát điểm mù, thiết kế sơ đồ camera, thi công cáp mạng và cấu hình trung tâm giám sát.',
		'equipment' => 'Camera IP Grundig Dome, đầu ghi hình NVR, hệ thống kiểm soát ra vào.',
		'image'     => $jvs_uploads_url . '/camera-grundig-dome.png',
		'alt'       => 'Hệ thống camera giám sát khuôn viên và tòa nhà',
	),
	array(
		'slug'      => 'trung-tam-so-hoa-ho-so',
		'url'       => add_query_arg('chi-tiet', 'trung-tam-so-hoa-ho-so', $jvs_projects_url),
		'group'     => 'phong-hop',
		'badge'     => 'Phòng họp',
		'title'     => 'Trung tâm số hóa hồ sơ & lưu trữ hành chính',
		'desc'      => 'Hạng mục: Máy scan tốc độ cao và phần mềm số hóa hồ sơ.',
		'overview'  => 'Triển khai dây chuyền số hóa hồ sơ hành chính với máy scan tốc độ cao chống nạp giấy kép và phần mềm OCR nhận dạng tiếng Việt chính xác.',
		'scope'     => 'Tư vấn quy trình số hóa, cung cấp máy scan Ricoh và đào tạo vận hành phần mềm OCR.',
		'equipment' => 'Máy scan tài liệu Ricoh tốc độ cao, phần mềm PaperStream Capture & OCR.',
		'image'     => $jvs_uploads_url . '/ricoh-so-hoa-ho-so-hanh-chinh.webp',
		'alt'       => 'Trung tâm số hóa hồ sơ và lưu trữ hành chính',
	),
),
		'related' => array(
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
),
		'services' => array(
			array('title' => 'Tư vấn và khảo sát', 'desc' => 'Đội ngũ kỹ sư khảo sát trực tiếp hiện trạng phòng học, phòng họp hoặc tòa nhà để đề xuất cấu hình thiết bị, sơ đồ đi dây và dự toán tối ưu.', 'image' => $jvs_uploads_url . '/jvs-doi-ngu-trien-khai.jpg', 'url' => $jvs_contact_url),
			array('title' => 'Thi công và lắp đặt', 'desc' => 'Lắp đặt an toàn, thẩm mỹ, cân chỉnh hình ảnh, âm thanh và kiểm thử kết nối trước khi nghiệm thu.', 'image' => '', 'url' => $jvs_contact_url),
			array('title' => 'Bàn giao và hỗ trợ kỹ thuật', 'desc' => 'Hướng dẫn vận hành cho giáo viên/nhân sự, bảo hành chính hãng và xử lý sự cố nhanh.', 'image' => '', 'url' => $jvs_contact_url)
		),
		'featured' => array(array('title' => 'Hệ thống giảng đường thông minh & màn hình tương tác', 'desc' => 'Triển khai đồng bộ màn hình tương tác cỡ lớn, máy chiếu laser độ sáng cao và hệ thống âm thanh hội trường cho khối giảng đường đa năng.', 'image' => $jvs_uploads_url . '/jvs-du-an-truong-hoc-eiki-86.jpg', 'url' => $jvs_contact_url)),
	);
}
