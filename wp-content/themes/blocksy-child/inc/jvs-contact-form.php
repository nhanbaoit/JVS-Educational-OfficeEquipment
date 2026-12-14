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
