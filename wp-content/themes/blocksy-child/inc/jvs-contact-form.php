<?php
/**
 * Contact form integration with WPForms.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

function jvs_contact_form_id($page_id = 0)
{
	$form_id = absint(get_option('jvs_contact_form_id', 0));
	if ($form_id) {
		return $form_id;
	}

	if (!$page_id) {
		$page = get_page_by_path('lien-he');
		$page_id = $page ? $page->ID : 0;
	}

	$content = $page_id ? (string) get_post_field('post_content', $page_id) : '';
	return preg_match('/\[wpforms\s+[^\]]*\bid=["\x27]?(\d+)/', $content, $match) ? absint($match[1]) : 0;
}

function jvs_contact_field_rule($field, $form_data)
{
	if (empty($form_data['id']) || absint($form_data['id']) !== jvs_contact_form_id()) {
		return null;
	}

	if ($field['type'] === 'email') {
		return array(
			'pattern' => '^[^\s@.]+(?:\.[^\s@.]+)*@[^@\s.]+(?:\.[^@\s.]+)+$',
			'message' => 'Vui lòng nhập địa chỉ email hợp lệ, ví dụ ten@congty.vn.',
		);
	}

	$label = strtolower(remove_accents(trim($field['label'] ?? '')));
	$classes = preg_split('/\s+/', trim($field['css'] ?? ''));
	if ($field['type'] === 'text' && ($label === 'so dien thoai' || in_array('jvs-contact-phone', $classes, true))) {
		return array(
			'pattern' => '^(?:0|\+?84)[ .-]*(?:[35789](?:[ .-]*[0-9]){8}|2(?:[ .-]*[0-9]){9})$',
			'message' => 'Vui lòng nhập số điện thoại Việt Nam hợp lệ, bắt đầu bằng 0 hoặc +84.',
		);
	}

	return null;
}

function jvs_contact_field_properties($properties, $field, $form_data)
{
	$rule = jvs_contact_field_rule($field, $form_data);
	if (!$rule) {
		return $properties;
	}

	foreach ($properties['inputs'] as &$input) {
		$input['data']['rule-jvscontactformat'] = 'true';
		$input['data']['jvs-contact-pattern'] = $rule['pattern'];
		$input['data']['msg-jvscontactformat'] = $rule['message'];
		if ($field['type'] === 'text') {
			$input['attr']['inputmode'] = 'tel';
			$input['attr']['autocomplete'] = 'tel';
		} else {
			$input['data']['msg-email'] = $rule['message'];
		}
	}
	unset($input);

	return $properties;
}
add_filter('wpforms_field_properties_text', 'jvs_contact_field_properties', 20, 3);
add_filter('wpforms_field_properties_email', 'jvs_contact_field_properties', 20, 3);

function jvs_contact_validate_field($field_id, $submitted, $form_data)
{
	$rule = jvs_contact_field_rule($form_data['fields'][$field_id], $form_data);
	if (!$rule) {
		return;
	}

	foreach ((array) $submitted as $value) {
		if (is_string($value)) {
			$value = trim($value);
			if ($value === '' || preg_match('~' . $rule['pattern'] . '~uD', $value)) {
				continue;
			}
		}
		wpforms()->obj('process')->errors[$form_data['id']][$field_id] = $rule['message'];
		return;
	}
}
add_action('wpforms_process_validate_text', 'jvs_contact_validate_field', 20, 3);
add_action('wpforms_process_validate_email', 'jvs_contact_validate_field', 20, 3);

function jvs_contact_confirmation_message($message, $form_data)
{
	if (absint($form_data['id']) !== jvs_contact_form_id()) {
		return $message;
	}

	$hotline      = trim((string) get_option('jvs_hotline', '0967 033 533'));
	$phone_href   = preg_replace('/[^0-9+]/', '', $hotline);
	$catalog_url  = home_url('/san-pham/');

	return '<div class="jvs-contact__confirmation" role="status">'
		. '<div class="jvs-contact__confirmation-icon" aria-hidden="true">'
		. '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>'
		. '</div>'
		. '<p class="jvs-contact__confirmation-title">JVS đã ghi nhận yêu cầu của anh chị.</p>'
		. '<p class="jvs-contact__confirmation-desc">Đội ngũ tư vấn của JVS sẽ liên hệ lại trong thời gian sớm nhất (Thứ 2 – Thứ 7: 08:00 – 17:30).</p>'
		. '<div class="jvs-contact__confirmation-actions">'
		. ($phone_href !== '' ? '<a class="jvs-contact__confirmation-btn jvs-contact__confirmation-btn--primary" href="tel:' . esc_attr($phone_href) . '">Gọi nhanh: ' . esc_html($hotline) . '</a>' : '')
		. '<a class="jvs-contact__confirmation-btn jvs-contact__confirmation-btn--ghost" href="' . esc_url($catalog_url) . '">Xem danh mục sản phẩm</a>'
		. '</div>'
		. '</div>';
}
add_filter('wpforms_frontend_confirmation_message', 'jvs_contact_confirmation_message', 10, 2);

/**
 * Render the JVS contact form card ([jvs_contact_form]).
 *
 * @return string
 */
function jvs_contact_form_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'heading' => '',
		'lead'    => '',
		'form_id' => 0,
	), $atts, 'jvs_contact_form');

	$page_id      = get_queried_object_id();
	$form_id      = absint($atts['form_id']) > 0 ? absint($atts['form_id']) : jvs_contact_form_id($page_id);
	$form         = $form_id ? get_post($form_id) : null;
	$show_form    = shortcode_exists('wpforms') && $form && $form->post_type === 'wpforms' && $form->post_status === 'publish';
	$form_heading = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : trim((string) get_option('jvs_contact_form_heading', ''));
	$form_lead    = trim((string) $atts['lead']) !== '' ? trim((string) $atts['lead']) : trim((string) get_option('jvs_contact_form_lead', ''));

	if ($form_heading === '') {
		$form_heading = 'Gửi yêu cầu tư vấn';
	}
	if ($form_lead === '') {
		$form_lead = 'Để lại thông tin bên dưới, đội ngũ JVS sẽ liên hệ tư vấn và báo giá nhanh chóng.';
	}

	ob_start();
	?>
	<section class="jvs-contact__panel" id="jvs-contact-form" aria-labelledby="jvs-contact-form-heading">
		<h2 id="jvs-contact-form-heading"><?php echo esc_html($form_heading); ?></h2>
		<p class="jvs-contact__lead"><?php echo esc_html($form_lead); ?></p>
		<?php if ($show_form) : ?>
			<p class="jvs-contact__form-note">Các trường có dấu <span>*</span> là bắt buộc.</p>
			<?php echo do_shortcode(sprintf('[wpforms id="%d" title="false" description="false"]', $form_id)); ?>
			<dialog class="jvs-contact__success" id="jvs-contact-success" aria-labelledby="jvs-contact-success-title" aria-describedby="jvs-contact-success-message">
				<span class="jvs-contact__success-icon" aria-hidden="true">✓</span>
				<h2 id="jvs-contact-success-title">Đã ghi nhận yêu cầu</h2>
				<p id="jvs-contact-success-message">Cảm ơn anh chị đã liên hệ. JVS sẽ phản hồi theo thông tin anh chị đã cung cấp.</p>
				<form method="dialog">
					<button type="submit" autofocus>Đóng</button>
				</form>
			</dialog>
		<?php else : ?>
			<p>Biểu mẫu hiện chưa sẵn sàng.</p>
			<?php if (current_user_can('manage_options')) : ?>
				<p><a href="<?php echo esc_url(admin_url('admin.php?page=jvs-home-settings&tab=contact')); ?>">Chọn biểu mẫu trong cấu hình JVS</a></p>
			<?php endif; ?>
		<?php endif; ?>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_contact_form', 'jvs_contact_form_shortcode');
add_shortcode('jvs_quote_form', 'jvs_contact_form_shortcode');

/**
 * Shared contact settings helper for all contact shortcodes and templates.
 *
 * @return array<string, mixed>
 */
function jvs_get_contact_data()
{
	$hotline = trim((string) get_option('jvs_hotline', ''));
	if ($hotline === '') {
		$hotline = '028 3868 0000';
	}
	$phone   = preg_replace('/[^0-9+]/', '', $hotline);
	$email   = sanitize_email(get_option('jvs_email', ''));
	if ($email === '') {
		$email = 'contact@jvs.vn';
	}
	$address = trim((string) get_option('jvs_address', ''));
	if ($address === '') {
		$address = '24 Giải Phóng, Phường Tân Sơn Nhất, TP.HCM';
	}
	$hours   = trim((string) get_option('jvs_contact_hours', ''));
	if ($hours === '') {
		$hours = 'Thứ 2 - Thứ 6: 08:00 - 17:30';
	}
	$map_url = trim((string) get_option('jvs_contact_map_url', ''));
	if ($map_url === '') {
		$map_url = 'https://www.google.com/maps?q=' . rawurlencode($address) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
	}

	return array(
		'hotline' => $hotline,
		'phone'   => $phone,
		'email'   => $email,
		'address' => $address,
		'hours'   => $hours,
		'map_url' => $map_url,
	);
}

/**
 * Render the JVS Google Maps + floating contact card ([jvs_contact_map]).
 *
 * @return string
 */
function jvs_contact_map_shortcode($atts = array())
{
	$atts = shortcode_atts(array(
		'address' => '',
		'hours'   => '',
		'email'   => '',
		'hotline' => '',
		'map_url' => '',
	), $atts, 'jvs_contact_map');

	$d = jvs_get_contact_data();
	if (trim((string) $atts['address']) !== '') {
		$d['address'] = trim((string) $atts['address']);
		if (trim((string) $atts['map_url']) === '') {
			$d['map_url'] = 'https://www.google.com/maps?q=' . rawurlencode($d['address']) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
		}
	}
	if (trim((string) $atts['hours']) !== '') {
		$d['hours'] = trim((string) $atts['hours']);
	}
	if (trim((string) $atts['email']) !== '') {
		$d['email'] = sanitize_email((string) $atts['email']) ?: $d['email'];
	}
	if (trim((string) $atts['hotline']) !== '') {
		$d['hotline'] = trim((string) $atts['hotline']);
		$d['phone']   = preg_replace('/[^0-9+]/', '', $d['hotline']);
	}
	if (trim((string) $atts['map_url']) !== '') {
		$d['map_url'] = trim((string) $atts['map_url']);
	}

	ob_start();
	?>
	<section class="jvs-contact__map-box" aria-label="Bản đồ và thông tin liên hệ">
		<iframe
			class="jvs-contact__map-frame"
			title="Bản đồ địa chỉ JVS"
			src="<?php echo esc_url($d['map_url']); ?>"
			referrerpolicy="no-referrer-when-downgrade"
			allowfullscreen
		></iframe>

		<div class="jvs-contact__map-card">
			<div class="jvs-contact__map-col">
				<div class="jvs-contact__map-item">
					<h2 class="jvs-contact__map-label">ĐỊA CHỈ</h2>
					<p class="jvs-contact__map-value"><?php echo esc_html($d['address']); ?></p>
				</div>
				<div class="jvs-contact__map-item">
					<h2 class="jvs-contact__map-label">GIỜ LÀM VIỆC</h2>
					<p class="jvs-contact__map-value"><?php echo esc_html($d['hours']); ?></p>
				</div>
			</div>

			<div class="jvs-contact__map-col">
				<div class="jvs-contact__map-item">
					<h2 class="jvs-contact__map-label">EMAIL</h2>
					<p class="jvs-contact__map-value">
						<a href="mailto:<?php echo esc_attr($d['email']); ?>"><?php echo esc_html($d['email']); ?></a>
					</p>
				</div>
				<div class="jvs-contact__map-item">
					<h2 class="jvs-contact__map-label">HOTLINE</h2>
					<p class="jvs-contact__map-value jvs-contact__map-hotline">
						<a href="tel:<?php echo esc_attr($d['phone']); ?>"><?php echo esc_html($d['hotline']); ?></a>
					</p>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode('jvs_contact_map', 'jvs_contact_map_shortcode');

/**
 * Register Gutenberg block pattern so editors can drag & customize the 2-column Contact layout in wp-admin.
 */
function jvs_register_contact_block_pattern()
{
	if (!function_exists('register_block_pattern')) {
		return;
	}

	register_block_pattern('jvs/contact-form-map', array(
		'title'       => 'JVS - Liên hệ (Form 60% trái + Bản đồ 40% phải)',
		'description' => 'Bố cục 2 cột có thể kéo thả: Gửi yêu cầu tư vấn bên trái và Bản đồ + thông tin liên hệ bên phải.',
		'categories'  => array('columns', 'featured'),
		'content'     => '<!-- wp:columns {"className":"jvs-contact__columns"} -->' . "\n"
			. '<div class="wp-block-columns jvs-contact__columns"><!-- wp:column {"width":"60%"} -->' . "\n"
			. '<div class="wp-block-column" style="flex-basis:60%"><!-- wp:shortcode -->' . "\n"
			. '[jvs_contact_form]' . "\n"
			. '<!-- /wp:shortcode --></div>' . "\n"
			. '<!-- /wp:column -->' . "\n\n"
			. '<!-- wp:column {"width":"40%"} -->' . "\n"
			. '<div class="wp-block-column" style="flex-basis:40%"><!-- wp:shortcode -->' . "\n"
			. '[jvs_contact_map]' . "\n"
			. '<!-- /wp:shortcode --></div>' . "\n"
			. '<!-- /wp:column --></div>' . "\n"
			. '<!-- /wp:columns -->',
	));
}
add_action('init', 'jvs_register_contact_block_pattern');

/**
 * Register "Yêu cầu tư vấn" CPT to store WPForms submissions in WP Admin.
 */
function jvs_register_lead_post_type()
{
	register_post_type('jvs_lead', array(
		'labels' => array(
			'name'               => 'Yêu cầu tư vấn',
			'singular_name'      => 'Yêu cầu tư vấn',
			'menu_name'          => 'Yêu cầu tư vấn',
			'all_items'          => 'Tất cả yêu cầu',
			'edit_item'          => 'Chi tiết yêu cầu',
			'view_item'          => 'Xem yêu cầu',
			'search_items'       => 'Tìm yêu cầu',
			'not_found'          => 'Chưa có yêu cầu nào.',
			'not_found_in_trash' => 'Không có yêu cầu nào trong thùng rác.',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_admin_bar'   => false,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'menu_position'       => 26,
		'menu_icon'           => 'dashicons-email-alt',
		'supports'            => array('title'),
		'capability_type'     => 'post',
		'capabilities'        => array(
			'create_posts' => 'do_not_allow',
		),
		'map_meta_cap'        => true,
	));
}
add_action('init', 'jvs_register_lead_post_type');

/**
 * Save every WPForms submission into jvs_lead so admins can inspect leads without WPForms Pro or SMTP.
 *
 * @param array $fields    Sanitized field values.
 * @param array $entry     Raw entry payload.
 * @param array $form_data Form configuration.
 * @param int   $entry_id  Entry ID (0 in WPForms Lite).
 * @return int Inserted post ID or 0.
 */
function jvs_save_wpforms_lead($fields, $entry, $form_data, $entry_id = 0)
{
	if (!is_array($fields) || empty($fields)) {
		return 0;
	}

	$name        = '';
	$phone       = '';
	$email       = '';
	$message     = '';
	$saved_items = array();

	foreach ($fields as $field) {
		$label = sanitize_text_field((string) ($field['name'] ?? ''));
		$value = is_array($field['value'] ?? '') ? implode(', ', array_map('sanitize_text_field', $field['value'])) : sanitize_textarea_field((string) ($field['value'] ?? ''));
		$type  = (string) ($field['type'] ?? '');
		$norm  = strtolower(remove_accents($label));

		if ($label !== '' || $value !== '') {
			$saved_items[] = array(
				'label' => $label !== '' ? $label : 'Thông tin',
				'value' => $value,
			);
		}

		if ($type === 'email' && $email === '') {
			$email = $value;
		} elseif (($type === 'phone' || strpos($norm, 'dien thoai') !== false || strpos($norm, 'sdt') !== false || strpos($norm, 'phone') !== false) && $phone === '') {
			$phone = $value;
		} elseif (($type === 'name' || strpos($norm, 'ho ten') !== false || strpos($norm, 'ho va ten') !== false || $norm === 'ten') && $name === '') {
			$name = $value;
		} elseif (($type === 'textarea' || strpos($norm, 'noi dung') !== false || strpos($norm, 'ghi chu') !== false || strpos($norm, 'yeu cau') !== false) && $message === '') {
			$message = $value;
		}
	}

	$title_parts = array_filter(array($name, $phone !== '' ? $phone : $email));
	$post_title  = !empty($title_parts) ? implode(' — ', $title_parts) : 'Yêu cầu tư vấn #' . wp_date('Ymd-His');

	$post_id = wp_insert_post(array(
		'post_type'   => 'jvs_lead',
		'post_status' => 'publish',
		'post_title'  => $post_title,
	), true);

	if (is_wp_error($post_id) || !$post_id) {
		return 0;
	}

	$form_id    = absint($form_data['id'] ?? 0);
	$form_title = sanitize_text_field((string) ($form_data['settings']['form_title'] ?? ('Form #' . $form_id)));
	$source_url = wp_get_referer() ? esc_url_raw(wp_get_referer()) : '';

	update_post_meta($post_id, '_jvs_lead_name', $name);
	update_post_meta($post_id, '_jvs_lead_phone', $phone);
	update_post_meta($post_id, '_jvs_lead_email', $email);
	update_post_meta($post_id, '_jvs_lead_message', $message);
	update_post_meta($post_id, '_jvs_lead_form_id', $form_id);
	update_post_meta($post_id, '_jvs_lead_form_title', $form_title);
	update_post_meta($post_id, '_jvs_lead_source_url', $source_url);
	update_post_meta($post_id, '_jvs_lead_fields', $saved_items);

	return $post_id;
}
add_action('wpforms_process_complete', 'jvs_save_wpforms_lead', 10, 4);

function jvs_lead_admin_columns($columns)
{
	return array(
		'cb'          => $columns['cb'] ?? '<input type="checkbox" />',
		'title'       => 'Khách hàng',
		'jvs_phone'   => 'Số điện thoại',
		'jvs_email'   => 'Email',
		'jvs_message' => 'Nội dung',
		'jvs_form'    => 'Nguồn form',
		'date'        => 'Ngày gửi',
	);
}
add_filter('manage_jvs_lead_posts_columns', 'jvs_lead_admin_columns');

function jvs_lead_admin_column_content($column, $post_id)
{
	if ($column === 'jvs_phone') {
		$phone = (string) get_post_meta($post_id, '_jvs_lead_phone', true);
		echo $phone !== '' ? '<a href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>' : '—';
	} elseif ($column === 'jvs_email') {
		$email = (string) get_post_meta($post_id, '_jvs_lead_email', true);
		echo $email !== '' ? '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>' : '—';
	} elseif ($column === 'jvs_message') {
		$msg = (string) get_post_meta($post_id, '_jvs_lead_message', true);
		echo $msg !== '' ? esc_html(wp_trim_words($msg, 18, '…')) : '—';
	} elseif ($column === 'jvs_form') {
		$form_title = (string) get_post_meta($post_id, '_jvs_lead_form_title', true);
		echo $form_title !== '' ? esc_html($form_title) : '—';
	}
}
add_action('manage_jvs_lead_posts_custom_column', 'jvs_lead_admin_column_content', 10, 2);

function jvs_lead_add_detail_metabox()
{
	add_meta_box(
		'jvs_lead_details',
		'Thông tin khách hàng đã gửi',
		'jvs_lead_render_detail_metabox',
		'jvs_lead',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes_jvs_lead', 'jvs_lead_add_detail_metabox');

function jvs_lead_render_detail_metabox($post)
{
	$items      = get_post_meta($post->ID, '_jvs_lead_fields', true);
	$form_title = (string) get_post_meta($post->ID, '_jvs_lead_form_title', true);
	$source_url = (string) get_post_meta($post->ID, '_jvs_lead_source_url', true);
	?>
	<table class="widefat striped" style="margin-top: 8px;">
		<tbody>
			<?php if (is_array($items) && !empty($items)): ?>
				<?php foreach ($items as $item): ?>
					<tr>
						<th style="width: 220px; font-weight: 600;"><?php echo esc_html((string) ($item['label'] ?? '')); ?></th>
						<td><?php echo nl2br(esc_html((string) ($item['value'] ?? ''))); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php else: ?>
				<tr><td colspan="2">Không có dữ liệu chi tiết.</td></tr>
			<?php endif; ?>
			<tr>
				<th>Nguồn form</th>
				<td><?php echo esc_html($form_title !== '' ? $form_title : 'WPForms'); ?></td>
			</tr>
			<?php if ($source_url !== ''): ?>
				<tr>
					<th>Trang gửi</th>
					<td><a href="<?php echo esc_url($source_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($source_url); ?></a></td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Force HTML content type for WPForms notification emails so branded JVS template always renders.
 */
function jvs_wpforms_html_content_type($content_type)
{
	return 'text/html';
}
add_filter('wpforms_email_content_type', 'jvs_wpforms_html_content_type', 20);
add_filter('wpforms_emails_notifications_get_content_type', 'jvs_wpforms_html_content_type', 20);
add_filter('wpforms_emails_mailer_get_content_type', 'jvs_wpforms_html_content_type', 20);

/**
 * Render a branded JVS HTML email template for WPForms notifications.
 *
 * @param array  $data   Email payload (to, subject, message, headers, attachments).
 * @param object $emails WPForms_WP_Emails instance.
 * @return array
 */
function jvs_format_wpforms_html_email($data, $emails)
{
	if (!is_object($emails) || empty($emails->fields) || !is_array($emails->fields)) {
		return $data;
	}

	$rows_html    = '';
	$reply_email  = '';
	$sender_name  = '';
	$sender_org   = '';

	foreach ($emails->fields as $field) {
		$label = sanitize_text_field((string) ($field['name'] ?? ''));
		$raw   = $field['value'] ?? '';
		$value = is_array($raw) ? implode(', ', array_map('sanitize_text_field', $raw)) : trim((string) $raw);
		$type  = (string) ($field['type'] ?? '');
		$norm  = strtolower(remove_accents($label));

		if ($label === '' && $value === '') {
			continue;
		}

		if ($type === 'email' && $reply_email === '' && is_email($value)) {
			$reply_email = $value;
		} elseif (($type === 'name' || strpos($norm, 'ho ten') !== false || strpos($norm, 'ho va ten') !== false) && $sender_name === '') {
			$sender_name = $value;
		} elseif ((strpos($norm, 'don vi') !== false || strpos($norm, 'cong ty') !== false || strpos($norm, 'truong') !== false) && $sender_org === '') {
			$sender_org = $value;
		}

		if ($type === 'email' && is_email($value)) {
			$val_html = '<a href="mailto:' . esc_attr($value) . '" style="color:#c8102e;text-decoration:none;font-weight:600;">' . esc_html($value) . '</a>';
		} elseif ($type === 'phone' || strpos($norm, 'dien thoai') !== false || strpos($norm, 'sdt') !== false) {
			$tel      = preg_replace('/[^0-9+]/', '', $value);
			$val_html = $tel !== '' ? '<a href="tel:' . esc_attr($tel) . '" style="color:#0f172a;text-decoration:none;font-weight:600;">' . esc_html($value) . '</a>' : esc_html($value);
		} else {
			$val_html = $value !== '' ? nl2br(esc_html($value)) : '<span style="color:#94a3b8;">—</span>';
		}

		$rows_html .= '<tr>'
			. '<td style="padding:8px 0;border-bottom:1px solid #e2e8f0;width:38%;font-size:13px;font-weight:600;color:#64748b;vertical-align:top;">' . esc_html($label) . '</td>'
			. '<td style="padding:8px 0;border-bottom:1px solid #e2e8f0;font-size:14px;color:#1e293b;vertical-align:top;line-height:1.5;text-align:right;">' . $val_html . '</td>'
			. '</tr>';
	}

	if ($rows_html === '') {
		return $data;
	}

	if (!empty($data['subject']) && stripos((string) $data['subject'], 'New Entry:') === 0) {
		$who             = $sender_name !== '' ? $sender_name : 'Khách hàng mới';
		$org_suffix      = $sender_org !== '' ? ' (' . $sender_org . ')' : '';
		$data['subject'] = '[JVS Báo Giá] Yêu cầu tư vấn từ ' . $who . $org_suffix;
	}

	if (!empty($data['headers']) && is_string($data['headers'])) {
		$data['headers'] = preg_replace('/Content-Type:\s*text\/plain/i', 'Content-Type: text/html', $data['headers']);
	}

	$form_title = sanitize_text_field((string) ($emails->form_data['settings']['form_title'] ?? 'Yêu cầu tư vấn & báo giá'));
	$admin_link = admin_url('edit.php?post_type=jvs_lead');
	$sent_at    = wp_date('H:i — d/m/Y', null, new DateTimeZone('Asia/Ho_Chi_Minh'));
	$hotline    = trim((string) get_option('jvs_hotline', '0967 033 533'));
	$address    = trim((string) get_option('jvs_address', '24 Giải Phóng, Phường Tân Sơn Nhất, TP.HCM'));
	$site_url   = home_url('/');
	$site_host  = wp_parse_url($site_url, PHP_URL_HOST);
	$greet_name = $sender_name !== '' ? esc_html($sender_name) : 'một khách hàng';

	$reply_btn = $reply_email !== ''
		? '<a href="mailto:' . esc_attr($reply_email) . '" style="display:inline-block;padding:11px 22px;background:#c8102e;color:#ffffff;text-decoration:none;border-radius:6px;font-size:13px;font-weight:700;">Phản hồi khách hàng</a>'
		: '';
	$admin_link_html = '<a href="' . esc_url($admin_link) . '" style="color:#c8102e;text-decoration:none;font-weight:600;">Xem trong WP Admin</a>';

	$logo_path = get_stylesheet_directory() . '/assets/images/jvs-email-logo.png';
	$logo_html = file_exists($logo_path)
		? '<img src="cid:jvs-email-logo" alt="JVS - Thiết bị Giáo dục &amp; Văn phòng" width="132" style="display:block;margin:0 auto;max-width:132px;height:auto;border:0;">'
		: '<div style="font-size:24px;font-weight:800;letter-spacing:-0.02em;color:#c8102e;line-height:1;">JVS</div>'
		  . '<div style="font-size:10px;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;margin-top:4px;">Thiết bị Giáo dục &amp; Văn phòng</div>';

	$data['message'] = '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"></head>'
		. '<body style="margin:0;padding:32px 12px;background-color:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Arial,sans-serif;color:#334155;">'
		. '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:8px;overflow:hidden;">'
		. '<tr><td style="padding:36px 36px 12px;text-align:center;">'
		. $logo_html
		. '</td></tr>'
		. '<tr><td style="padding:12px 36px 8px;text-align:center;">'
		. '<h1 style="margin:0;font-size:23px;font-weight:700;color:#1e293b;line-height:1.3;">' . esc_html($form_title) . '</h1>'
		. '</td></tr>'
		. '<tr><td style="padding:12px 36px 20px;text-align:center;font-size:14.5px;color:#475569;line-height:1.7;">'
		. '<p style="margin:0 0 14px;">Chào đội ngũ tư vấn JVS,</p>'
		. '<p style="margin:0;">Khách hàng <strong style="color:#1e293b;">' . $greet_name . '</strong> vừa để lại yêu cầu tư vấn trên website lúc <strong>' . esc_html($sent_at) . '</strong>. Nhờ anh/chị xem nhanh thông tin bên dưới để liên hệ hỗ trợ nhé.</p>'
		. '</td></tr>'
		. '<tr><td style="padding:0 36px 22px;">'
		. '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#f8fafc;border-radius:8px;padding:8px 18px;border-collapse:separate;">'
		. $rows_html
		. '</table>'
		. '</td></tr>'
		. '<tr><td style="padding:0 36px 18px;text-align:center;">'
		. ($reply_btn !== '' ? '<div style="margin-bottom:14px;">' . $reply_btn . '</div>' : '')
		. '<div style="font-size:13px;color:#64748b;">— Đội ngũ CSKH JVS &bull; ' . $admin_link_html . '</div>'
		. '</td></tr>'
		. '<tr><td style="padding:18px 36px 32px;">'
		. '<div style="border-top:1px solid #e2e8f0;padding-top:18px;text-align:center;font-size:12px;color:#64748b;line-height:1.6;">'
		. 'Cần hỗ trợ nhanh? Gọi <a href="tel:' . esc_attr(preg_replace('/[^0-9+]/', '', $hotline)) . '" style="color:#c8102e;text-decoration:none;font-weight:600;">' . esc_html($hotline) . '</a>'
		. ' hoặc truy cập <a href="' . esc_url($site_url) . '" style="color:#c8102e;text-decoration:none;font-weight:600;">' . esc_html($site_host) . '</a>.'
		. '<div style="margin-top:12px;font-size:11px;color:#94a3b8;line-height:1.5;">'
		. 'Công Ty Cổ Phần Phân Phối Điện Tử JVS<br>'
		. esc_html($address)
		. '</div>'
		. '</div>'
		. '</td></tr>'
		. '</table></body></html>';

	$GLOBALS['jvs_wpforms_html_email'] = $data['message'];

	return $data;
}
add_filter('wpforms_emails_send_email_data', 'jvs_format_wpforms_html_email', 20, 2);

/**
 * Return the untouched branded HTML email to WPForms Mailer after template processing.
 */
function jvs_wpforms_mailer_get_message($message)
{
	if (!empty($GLOBALS['jvs_wpforms_html_email'])) {
		return $GLOBALS['jvs_wpforms_html_email'];
	}

	return $message;
}
add_filter('wpforms_emails_mailer_get_message', 'jvs_wpforms_mailer_get_message', 999);

/**
 * Embed the transparent JVS logo inline via CID so Gmail renders it even from localhost.
 */
function jvs_embed_wpforms_email_logo($phpmailer)
{
	if (empty($GLOBALS['jvs_wpforms_html_email'])) {
		return;
	}

	$logo_path = get_stylesheet_directory() . '/assets/images/jvs-email-logo.png';
	if (file_exists($logo_path)) {
		$phpmailer->addEmbeddedImage($logo_path, 'jvs-email-logo', 'jvs-logo.png', 'base64', 'image/png');
	}

	$GLOBALS['jvs_wpforms_html_email'] = '';
}
add_action('phpmailer_init', 'jvs_embed_wpforms_email_logo', 20);
