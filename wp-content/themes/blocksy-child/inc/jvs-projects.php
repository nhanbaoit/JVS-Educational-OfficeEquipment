<?php
/**
 * JVS Projects Custom Post Type, Taxonomy, Meta Boxes & Seeder.
 *
 * Manages "Dự án" (jvs_project) posts in wp-admin and provides query helpers
 * for /du-an/ and single project pages.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Register Custom Post Type `jvs_project` and Taxonomy `jvs_project_group`.
 */
function jvs_register_projects_cpt()
{
	$labels = array(
		'name'                  => 'Dự án',
		'singular_name'         => 'Dự án',
		'menu_name'             => 'Dự án',
		'name_admin_bar'        => 'Dự án',
		'add_new'               => 'Thêm dự án mới',
		'add_new_item'          => 'Thêm dự án mới',
		'new_item'              => 'Dự án mới',
		'edit_item'             => 'Sửa dự án',
		'view_item'             => 'Xem dự án',
		'all_items'             => 'Tất cả dự án',
		'search_items'          => 'Tìm kiếm dự án',
		'not_found'             => 'Chưa có dự án nào.',
		'not_found_in_trash'    => 'Không có dự án nào trong thùng rác.',
		'featured_image'        => 'Ảnh đại diện dự án',
		'set_featured_image'    => 'Chọn ảnh đại diện dự án',
		'remove_featured_image' => 'Xóa ảnh đại diện',
		'use_featured_image'    => 'Dùng làm ảnh đại diện',
	);

	register_post_type('jvs_project', array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
		'has_archive'        => false,
		'rewrite'            => array('slug' => 'du-an-chi-tiet', 'with_front' => false),
	));

	register_taxonomy('jvs_project_group', array('jvs_project'), array(
		'labels'            => array(
			'name'          => 'Nhóm giải pháp',
			'singular_name' => 'Nhóm giải pháp',
			'search_items'  => 'Tìm nhóm giải pháp',
			'all_items'     => 'Tất cả nhóm giải pháp',
			'edit_item'     => 'Sửa nhóm giải pháp',
			'update_item'   => 'Cập nhật nhóm giải pháp',
			'add_new_item'  => 'Thêm nhóm giải pháp mới',
			'new_item_name' => 'Tên nhóm giải pháp mới',
			'menu_name'     => 'Nhóm giải pháp',
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array('slug' => 'nhom-du-an', 'with_front' => false),
	));
}
add_action('init', 'jvs_register_projects_cpt');

/**
 * Flush rewrite rules once after CPT registration if needed.
 */
function jvs_projects_maybe_flush_rewrites()
{
	if (get_option('jvs_projects_rewrites_flushed_v1')) {
		return;
	}
	flush_rewrite_rules(false);
	update_option('jvs_projects_rewrites_flushed_v1', 1, false);
}
add_action('init', 'jvs_projects_maybe_flush_rewrites', 99);

/**
 * Default project groups (slug => label).
 *
 * @return array<string, string>
 */
function jvs_get_default_project_groups()
{
	return array(
		'giao-duc'  => 'Giáo dục',
		'phong-hop' => 'Phòng họp',
		'an-ninh'   => 'An ninh',
	);
}

/**
 * Ensure default taxonomy terms exist.
 */
function jvs_ensure_project_group_terms()
{
	foreach (jvs_get_default_project_groups() as $slug => $label) {
		if (!term_exists($slug, 'jvs_project_group')) {
			wp_insert_term($label, 'jvs_project_group', array('slug' => $slug));
		}
	}
}

/**
 * Find attachment ID by filename in uploads, if already imported into Media Library.
 *
 * @param string $filename Filename without path.
 * @return int
 */
function jvs_find_attachment_id_by_filename($filename)
{
	global $wpdb;
	$like = '%' . $wpdb->esc_like($filename);
	$id   = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1",
			$like
		)
	);
	return $id ? (int) $id : 0;
}

/**
 * Seed the initial 6 projects into `jvs_project` once so wp-admin has all existing projects ready to edit.
 */
function jvs_seed_initial_projects()
{
	if (get_option('jvs_projects_seeded_v1')) {
		return;
	}

	jvs_ensure_project_group_terms();

	$existing = wp_count_posts('jvs_project');
	if ($existing && ((int) $existing->publish + (int) $existing->draft + (int) $existing->pending) > 0) {
		update_option('jvs_projects_seeded_v1', 1, false);
		return;
	}

	$uploads_url = content_url('/uploads/2026/12');
	$initial     = array(
		array(
			'slug'       => 'khoi-phong-hoc-tuong-tac-hoang-van-thu',
			'group'      => 'giao-duc',
			'title'      => 'Khối phòng học tương tác Trường Tiểu học Hoàng Văn Thụ',
			'desc'       => 'Hạng mục: Màn hình tương tác & phần mềm giảng dạy đồng bộ.',
			'image_file' => 'Ricoh-A7510.jpg',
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
			'title'      => 'Phòng họp điều hành & văn phòng số Chubb Việt Nam',
			'desc'       => 'Hạng mục: Họp trực tuyến 4K, hiển thị lớn và trình chiếu không dây.',
			'image_file' => 'ricoh-he-sinh-thai-van-phong-thong-minh.webp',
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
			'title'      => 'Hệ thống màn hình & máy chiếu Đại học Y Dược',
			'desc'       => 'Hạng mục: Máy chiếu laser gần, bảng tương tác và hạ tầng âm thanh.',
			'image_file' => 'san-pham-Eiki-110-inch.png',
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
			'title'      => 'Hệ thống in ấn & văn phòng số doanh nghiệp',
			'desc'       => 'Hạng mục: Thiết bị đa chức năng Ricoh IM Series và quản lý tài liệu.',
			'image_file' => 'ricoh-im-series-van-phong-so.webp',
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
			'title'      => 'Hệ thống camera giám sát khuôn viên & tòa nhà',
			'desc'       => 'Hạng mục: Camera IP tập trung và kiểm soát ra vào tòa nhà.',
			'image_file' => 'camera-grundig-dome.png',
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
			'title'      => 'Trung tâm số hóa hồ sơ & lưu trữ hành chính',
			'desc'       => 'Hạng mục: Máy scan tốc độ cao và phần mềm số hóa hồ sơ.',
			'image_file' => 'ricoh-so-hoa-ho-so-hanh-chinh.webp',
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

	$base_time = current_time('timestamp');
	foreach ($initial as $idx => $item) {
		$post_date = gmdate('Y-m-d H:i:s', $base_time - ($idx * 60));
		$post_id   = wp_insert_post(array(
			'post_type'    => 'jvs_project',
			'post_status'  => 'publish',
			'post_title'   => $item['title'],
			'post_name'    => $item['slug'],
			'post_excerpt' => $item['summary'],
			'post_date'    => $post_date,
		));

		if (is_wp_error($post_id) || !$post_id) {
			continue;
		}

		wp_set_object_terms($post_id, $item['group'], 'jvs_project_group');

		update_post_meta($post_id, '_jvs_project_desc', $item['desc']);
		update_post_meta($post_id, '_jvs_project_client', $item['client']);
		update_post_meta($post_id, '_jvs_project_location', $item['location']);
		update_post_meta($post_id, '_jvs_project_scope', $item['scope']);
		update_post_meta($post_id, '_jvs_project_devices', $item['devices']);
		update_post_meta($post_id, '_jvs_project_highlights', implode("\n", $item['highlights']));
		update_post_meta($post_id, '_jvs_project_fallback_image', $uploads_url . '/' . $item['image_file']);

		$att_id = jvs_find_attachment_id_by_filename($item['image_file']);
		if ($att_id > 0) {
			set_post_thumbnail($post_id, $att_id);
		}
	}

	update_option('jvs_projects_seeded_v1', 1, false);
}
add_action('init', 'jvs_seed_initial_projects', 20);

/**
 * Add Meta Box "Thông tin công trình" in wp-admin for `jvs_project`.
 */
function jvs_add_project_meta_boxes()
{
	add_meta_box(
		'jvs_project_details',
		'Thông tin công trình',
		'jvs_render_project_meta_box',
		'jvs_project',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'jvs_add_project_meta_boxes');

/**
 * Render the "Thông tin công trình" meta box.
 *
 * @param WP_Post $post Current post object.
 */
function jvs_render_project_meta_box($post)
{
	wp_nonce_field('jvs_save_project_meta', 'jvs_project_meta_nonce');

	$desc       = get_post_meta($post->ID, '_jvs_project_desc', true);
	$client     = get_post_meta($post->ID, '_jvs_project_client', true);
	$location   = get_post_meta($post->ID, '_jvs_project_location', true);
	$scope      = get_post_meta($post->ID, '_jvs_project_scope', true);
	$devices    = get_post_meta($post->ID, '_jvs_project_devices', true);
	$highlights = get_post_meta($post->ID, '_jvs_project_highlights', true);
	?>
	<style>
		.jvs-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 20px; }
		.jvs-meta-field { display: flex; flex-direction: column; gap: 4px; }
		.jvs-meta-field--full { grid-column: 1 / -1; }
		.jvs-meta-field label { font-weight: 600; }
		.jvs-meta-field input, .jvs-meta-field textarea { width: 100%; }
		.jvs-meta-hint { color: #646970; font-size: 12px; margin: 0; }
		@media (max-width: 782px) { .jvs-meta-grid { grid-template-columns: 1fr; } }
	</style>
	<div class="jvs-meta-grid">
		<div class="jvs-meta-field jvs-meta-field--full">
			<label for="jvs_project_desc">Mô tả ngắn trên thẻ danh sách</label>
			<input type="text" id="jvs_project_desc" name="jvs_project_desc" value="<?php echo esc_attr($desc); ?>" placeholder="VD: Hạng mục: Màn hình tương tác &amp; phần mềm giảng dạy đồng bộ.">
			<p class="jvs-meta-hint">Hiển thị dưới tiêu đề ở trang danh sách /du-an/. Nếu để trống sẽ tự lấy phần Tóm tắt (Excerpt).</p>
		</div>
		<div class="jvs-meta-field">
			<label for="jvs_project_client">Đơn vị triển khai</label>
			<input type="text" id="jvs_project_client" name="jvs_project_client" value="<?php echo esc_attr($client); ?>" placeholder="VD: Trường Tiểu học Hoàng Văn Thụ">
		</div>
		<div class="jvs-meta-field">
			<label for="jvs_project_location">Khu vực</label>
			<input type="text" id="jvs_project_location" name="jvs_project_location" value="<?php echo esc_attr($location); ?>" placeholder="VD: TP. Hồ Chí Minh">
		</div>
		<div class="jvs-meta-field jvs-meta-field--full">
			<label for="jvs_project_scope">Phạm vi thực hiện</label>
			<input type="text" id="jvs_project_scope" name="jvs_project_scope" value="<?php echo esc_attr($scope); ?>" placeholder="VD: Khảo sát, cung cấp thiết bị, lắp đặt đồng bộ và tập huấn giáo viên">
		</div>
		<div class="jvs-meta-field jvs-meta-field--full">
			<label for="jvs_project_devices">Thiết bị chủ lực</label>
			<input type="text" id="jvs_project_devices" name="jvs_project_devices" value="<?php echo esc_attr($devices); ?>" placeholder="VD: Màn hình tương tác thông minh 75&quot;, bảng trượt kết hợp...">
		</div>
		<div class="jvs-meta-field jvs-meta-field--full">
			<label for="jvs_project_highlights">Điểm nhấn triển khai &amp; hiệu quả vận hành (mỗi dòng 1 ý)</label>
			<textarea id="jvs_project_highlights" name="jvs_project_highlights" rows="4" placeholder="Nhập mỗi điểm nhấn trên một dòng..."><?php echo esc_textarea($highlights); ?></textarea>
		</div>
	</div>
	<?php
}

/**
 * Save `jvs_project` meta box fields.
 *
 * @param int $post_id Post ID.
 */
function jvs_save_project_meta_box($post_id)
{
	if (!isset($_POST['jvs_project_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['jvs_project_meta_nonce'])), 'jvs_save_project_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$text_fields = array(
		'jvs_project_desc'     => '_jvs_project_desc',
		'jvs_project_client'   => '_jvs_project_client',
		'jvs_project_location' => '_jvs_project_location',
		'jvs_project_scope'    => '_jvs_project_scope',
		'jvs_project_devices'  => '_jvs_project_devices',
	);

	foreach ($text_fields as $input_key => $meta_key) {
		if (isset($_POST[$input_key])) {
			update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$input_key])));
		}
	}

	if (isset($_POST['jvs_project_highlights'])) {
		update_post_meta($post_id, '_jvs_project_highlights', sanitize_textarea_field(wp_unslash($_POST['jvs_project_highlights'])));
	}
}
add_action('save_post_jvs_project', 'jvs_save_project_meta_box');

/**
 * Convert a WP_Post of type `jvs_project` into a normalized array for templates.
 *
 * @param WP_Post $post Project post.
 * @return array<string, mixed>
 */
function jvs_format_project_item($post)
{
	$terms       = get_the_terms($post->ID, 'jvs_project_group');
	$first_term  = (!is_wp_error($terms) && !empty($terms)) ? $terms[0] : null;
	$group_slug  = $first_term ? $first_term->slug : '';
	$badge_label = $first_term ? $first_term->name : 'Dự án';

	$image_url = get_the_post_thumbnail_url($post->ID, 'large');
	if (!$image_url) {
		$image_url = get_post_meta($post->ID, '_jvs_project_fallback_image', true);
	}
	if (!$image_url) {
		$image_url = content_url('/uploads/2026/12/Ricoh-A7510.jpg');
	}

	$summary = has_excerpt($post->ID) ? get_the_excerpt($post) : '';
	$desc    = get_post_meta($post->ID, '_jvs_project_desc', true);
	if ($desc === '') {
		$desc = $summary !== '' ? wp_trim_words($summary, 18, '...') : wp_trim_words(wp_strip_all_tags($post->post_content), 18, '...');
	}

	$raw_highlights = (string) get_post_meta($post->ID, '_jvs_project_highlights', true);
	$highlights     = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw_highlights))));

	return array(
		'id'         => (int) $post->ID,
		'slug'       => $post->post_name,
		'url'        => get_permalink($post->ID),
		'group'      => $group_slug,
		'badge'      => $badge_label,
		'title'      => get_the_title($post),
		'desc'       => $desc,
		'image'      => $image_url,
		'alt'        => get_the_title($post),
		'client'     => get_post_meta($post->ID, '_jvs_project_client', true),
		'location'   => get_post_meta($post->ID, '_jvs_project_location', true),
		'scope'      => get_post_meta($post->ID, '_jvs_project_scope', true),
		'devices'    => get_post_meta($post->ID, '_jvs_project_devices', true),
		'summary'    => $summary,
		'content'    => $post->post_content,
		'highlights' => $highlights,
	);
}

/**
 * Query latest `jvs_project` posts.
 *
 * @param array<string, mixed> $args Optional: group, posts_per_page, exclude_id.
 * @return array<int, array<string, mixed>>
 */
function jvs_get_projects($args = array())
{
	$defaults = array(
		'group'          => '',
		'posts_per_page' => -1,
		'exclude_id'     => 0,
	);
	$opts     = wp_parse_args($args, $defaults);

	$query_args = array(
		'post_type'           => 'jvs_project',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $opts['posts_per_page'],
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
	);

	if (!empty($opts['exclude_id'])) {
		$query_args['post__not_in'] = array((int) $opts['exclude_id']);
	}

	if (!empty($opts['group'])) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'jvs_project_group',
				'field'    => 'slug',
				'terms'    => sanitize_key($opts['group']),
			),
		);
	}

	$query = new WP_Query($query_args);
	$items = array();
	foreach ($query->posts as $post) {
		$items[] = jvs_format_project_item($post);
	}

	return $items;
}

/**
 * Find a single `jvs_project` by slug.
 *
 * @param string $slug Project post_name.
 * @return array<string, mixed>|null
 */
function jvs_get_project_by_slug($slug)
{
	$slug = sanitize_title($slug);
	if ($slug === '') {
		return null;
	}

	$post = get_page_by_path($slug, OBJECT, 'jvs_project');
	if (!$post || $post->post_status !== 'publish') {
		return null;
	}

	return jvs_format_project_item($post);
}

/**
 * Get filter groups for /du-an/ toolbar ('' => 'Tất cả' + taxonomy terms).
 *
 * @return array<string, string>
 */
function jvs_get_project_filter_groups()
{
	$groups = array('' => 'Tất cả');
	$terms  = get_terms(array(
		'taxonomy'   => 'jvs_project_group',
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	));

	if (!is_wp_error($terms) && !empty($terms)) {
		foreach ($terms as $term) {
			$groups[$term->slug] = $term->name;
		}
	} else {
		$groups = array_merge($groups, jvs_get_default_project_groups());
	}

	return $groups;
}

/**
 * Shortcode [jvs_latest_projects count="3" group=""] to embed latest projects in any Page.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function jvs_latest_projects_shortcode($atts)
{
	$atts = shortcode_atts(array(
		'count' => 3,
		'group' => '',
	), $atts, 'jvs_latest_projects');

	$projects = jvs_get_projects(array(
		'posts_per_page' => max(1, (int) $atts['count']),
		'group'          => (string) $atts['group'],
	));

	if (empty($projects)) {
		return '';
	}

	ob_start();
	?>
	<div class="jvs-grid-3">
		<?php foreach ($projects as $proj) : ?>
			<article class="jvs-card jvs-card--interactive">
				<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-aspect-video">
					<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
				</a>
				<div class="jvs-card-pad jvs-card-body-flex">
					<div>
						<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
						<h3 class="jvs-h3" style="margin-top: 8px;">
							<a href="<?php echo esc_url($proj['url']); ?>"><?php echo esc_html($proj['title']); ?></a>
						</h3>
						<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($proj['desc']); ?></p>
					</div>
					<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-link">Xem dự án &rarr;</a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_latest_projects', 'jvs_latest_projects_shortcode');
