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

	return '<p class="jvs-contact__confirmation">JVS đã ghi nhận yêu cầu của anh chị.</p>';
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
