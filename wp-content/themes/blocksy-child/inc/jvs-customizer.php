<?php
/** Expose the same options as JVS Trang chủ in the live Customizer preview. */
function jvs_header_defaults() {
	return array(
		'logo' => content_url('/uploads/2026/12/LOGO-2025-thiet-bi-giao-duc-van-phong-nen-trang-1.png'),
		'search' => 'Tìm theo tên, model, thương hiệu...',
		'quote' => 'Yêu cầu báo giá',
		'quote_url' => home_url('/lien-he/'),
		'support' => 'Hỗ trợ',
		'support_url' => home_url('/lien-he/'),
	);
}

add_action('customize_register', function (WP_Customize_Manager $customizer) {
	$customizer->add_panel('jvs_site', array('title' => 'Nội dung giao diện JVS', 'priority' => 1));
	$sections = array(
		'header' => 'Đầu trang',
		'hero' => 'Banner trang chủ',
		'commitments' => 'Cam kết',
		'solutions' => 'Thẻ giải pháp trên trang chủ',
		'process' => 'Quy trình trên trang chủ',
		'projects' => 'Thẻ dự án trên trang chủ',
		'brands' => 'Thương hiệu phân phối',
		'footer' => 'Chân trang',
		'cta' => 'Nút kêu gọi hành động',
		'contact_guide' => 'Hướng dẫn trên trang Liên hệ',
		'contact' => 'Thông tin liên hệ',
	);
	$labels = array(
		'search' => 'Gợi ý tìm kiếm', 'quote' => 'Nhãn nút báo giá', 'quote_url' => 'Link báo giá',
		'support' => 'Nhãn nút hỗ trợ', 'support_url' => 'Link hỗ trợ',
		'title' => 'Tiêu đề', 'desc' => 'Mô tả', 'heading' => 'Tiêu đề khối',
		'btn_text' => 'Nhãn nút', 'btn_url' => 'Đường dẫn nút', 'image' => 'Ảnh',
		'url' => 'Đường dẫn', 'name' => 'Tên', 'logo' => 'Logo',
		'description' => 'Mô tả', 'copyright' => 'Bản quyền',
		'contact_heading' => 'Tiêu đề liên hệ', 'links_heading' => 'Tiêu đề liên kết',
		'social_heading' => 'Tiêu đề mạng xã hội',

		'side1_url' => 'Link nút Xem giải pháp',
	);
	$defaults = jvs_get_home_defaults();
	unset($defaults['footer']['positions'], $defaults['hero']['side1_title'], $defaults['hero']['side1_image'], $defaults['hero']['side2_title'], $defaults['hero']['side2_url'], $defaults['hero']['side2_image']);

	foreach ($sections as $key => $label) {
		$customizer->add_section('jvs_' . $key, array('title' => $label, 'panel' => 'jvs_site'));
	}

	$add_fields = function ($values, $path, $section, $prefix = '') use (&$add_fields, $customizer, $labels) {
		foreach ($values as $key => $default) {
			$id = $path . '[' . $key . ']';
			if (is_array($default)) {
				$add_fields($default, $id, $section, is_int($key) ? 'Mục ' . ($key + 1) . ' – ' : $prefix);
				continue;
			}
			$image = ('logo' === $key || substr($key, -5) === 'image');
			$type = substr($key, -3) === 'url' ? 'url' : (in_array($key, array('desc', 'description'), true) ? 'textarea' : 'text');
			$sanitize = $image || 'url' === $type ? 'esc_url_raw' : ('textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field');
			$customizer->add_setting($id, array('type' => 'option', 'default' => $default, 'sanitize_callback' => $sanitize));
			$args = array('section' => $section, 'label' => $prefix . ($labels[$key] ?? $key), 'type' => $type);
			if ($image) {
				unset($args['type']);
				$customizer->add_control(new WP_Customize_Image_Control($customizer, $id, $args));
			} else {
				$customizer->add_control($id, $args);
			}
		}
	};

	$add_fields(jvs_header_defaults(), 'jvs_header_settings', 'jvs_header');

	foreach ($defaults as $key => $values) {
		$add_fields($values, 'jvs_home_settings[' . $key . ']', 'jvs_' . $key);
	}

	foreach (array('jvs_hotline' => 'Hotline', 'jvs_email' => 'Email', 'jvs_address' => 'Địa chỉ', 'jvs_contact_hours' => 'Giờ làm việc') as $id => $label) {
		$email = 'jvs_email' === $id;
		$customizer->add_setting($id, array('type' => 'option', 'default' => '', 'sanitize_callback' => $email ? 'sanitize_email' : 'sanitize_text_field'));
		$customizer->add_control($id, array('section' => 'jvs_contact', 'label' => $label, 'type' => $email ? 'email' : 'text'));
	}

	if (function_exists('jvs_content_defaults')) {
		$card_sections = array(
			'solutions' => 'Trang Giải pháp (/giai-phap/)',
			'services'  => 'Trang Dịch vụ (/dich-vu/)',
			'projects'  => 'Trang Dự án (/du-an/)',
			'featured'  => 'Công trình tiêu biểu (/du-an/)',
			'related'   => 'Công trình liên quan (/giai-phap/)',
		);
		$card_labels = array(
			'title'     => 'Tên',
			'desc'      => 'Mô tả ngắn',
			'overview'  => 'Tổng quan triển khai',
			'scope'     => 'Phạm vi thực hiện',
			'equipment' => 'Thiết bị chính',
			'image'     => 'Ảnh',
			'url'       => 'Link',
		);
		$all_card_defaults = jvs_content_defaults();
		foreach ($card_sections as $sec_key => $sec_title) {
			if (empty($all_card_defaults[$sec_key])) {
				continue;
			}
			$sec_id = 'jvs_cards_' . $sec_key;
			$customizer->add_section($sec_id, array('title' => $sec_title, 'panel' => 'jvs_site'));
			foreach ($all_card_defaults[$sec_key] as $idx => $card) {
				$prefix = 'Mục ' . ($idx + 1) . ' – ';
				foreach ($card_labels as $field => $field_label) {
					if (!array_key_exists($field, $card)) {
						continue;
					}
					$setting_id = 'jvs_content_cards[' . $sec_key . '][' . $idx . '][' . $field . ']';
					$is_image   = ($field === 'image');
					$is_url     = ($field === 'url');
					$is_area    = in_array($field, array('desc', 'overview', 'scope', 'equipment'), true);
					$type       = $is_url ? 'url' : ($is_area ? 'textarea' : 'text');
					$sanitize   = ($is_image || $is_url) ? 'esc_url_raw' : ($is_area ? 'sanitize_textarea_field' : 'sanitize_text_field');
					$customizer->add_setting($setting_id, array(
						'type'              => 'option',
						'default'           => $card[$field],
						'sanitize_callback' => $sanitize,
					));
					$ctrl_args = array(
						'section' => $sec_id,
						'label'   => $prefix . $field_label,
						'type'    => $type,
					);
					if ($is_image) {
						$customizer->add_control(new WP_Customize_Image_Control($customizer, $setting_id, $ctrl_args));
					} else {
						$customizer->add_control($setting_id, $ctrl_args);
					}
				}
			}
		}
	}
});
