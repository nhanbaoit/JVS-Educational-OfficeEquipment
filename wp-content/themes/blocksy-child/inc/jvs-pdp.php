<?php
/**
 * JVS B2B Single Product (Chi tiết sản phẩm) helpers.
 *
 * Parses technical specifications from WooCommerce attributes and short description,
 * builds gallery items, linked parts/docs, and renders two-state pricing/actions
 * (Purchasable vs Quote-only) independently from stock status.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Customize WooCommerce Add to Cart button label on single product page.
 */
add_filter('woocommerce_product_single_add_to_cart_text', function ($text) {
	if (function_exists('is_product') && is_product()) {
		return 'Thêm vào giỏ hàng';
	}
	return $text;
});

/**
 * Clean leading dashes, bullets and trailing colons from spec labels.
 *
 * @param string $label Raw label.
 * @return string
 */
function jvs_pdp_clean_spec_label($label)
{
	$clean = preg_replace('/^[\s\-\x{2013}\x{2014}\x{2022}\*\_\:]+/u', '', trim((string) $label));
	$clean = rtrim(trim((string) $clean), ':');
	return $clean;
}

/**
 * Extract structured "Label: Value" rows from HTML or plain text.
 *
 * @param string $html Raw HTML or text.
 * @return array<int, array{label: string, value: string}>
 */
function jvs_pdp_parse_label_value_lines($html)
{
	$specs = array();
	$normalized = preg_replace('/<(?:br\s*\/?|\/(?:p|li|tr|div|h[1-6]))>/i', "\n", (string) $html);
	$raw_text = html_entity_decode(wp_strip_all_tags($normalized), ENT_QUOTES, 'UTF-8');
	$raw_text = str_replace(array("\r\n", "\r"), "\n", $raw_text);
	$lines = explode("\n", $raw_text);

	$merged_lines = array();
	foreach ($lines as $line) {
		$trimmed = trim($line);
		if ($trimmed === '') {
			continue;
		}
		// Handle "\n: Value" continuation (seen in Boxlight AYX402).
		if (strpos($trimmed, ':') === 0 && !empty($merged_lines)) {
			$merged_lines[count($merged_lines) - 1] .= ' ' . ltrim($trimmed);
		} else {
			$merged_lines[] = $trimmed;
		}
	}

	foreach ($merged_lines as $entry) {
		$pos = strpos($entry, ':');
		if ($pos === false || $pos === 0 || substr($entry, $pos, 3) === '://') {
			continue;
		}
		$label = jvs_pdp_clean_spec_label(substr($entry, 0, $pos));
		$value = ltrim(trim(substr($entry, $pos + 1)), ': ');
		if ($label !== '' && $value !== '' && mb_strlen($label) <= 60) {
			$specs[] = array(
				'label' => $label,
				'value' => $value,
			);
		}
	}

	return $specs;
}

/**
 * Extract 2-column key/value specification rows from HTML tables in product content.
 *
 * @param string $html Product description HTML.
 * @return array<int, array{label: string, value: string}>
 */
function jvs_pdp_parse_table_specs($html)
{
	if (!class_exists('DOMDocument') || stripos((string) $html, '<table') === false) {
		return array();
	}

	$specs = array();
	$prev = libxml_use_internal_errors(true);
	$dom = new DOMDocument();
	$loaded = $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_NOWARNING | LIBXML_NOERROR);
	libxml_clear_errors();
	libxml_use_internal_errors($prev);

	if (!$loaded) {
		return array();
	}

	$skip_labels = array('thông số', 'thông số kỹ thuật', 'chi tiết', 'stt', 'hạng mục');
	$rows = $dom->getElementsByTagName('tr');
	foreach ($rows as $row) {
		$cells = array();
		foreach ($row->childNodes as $child) {
			if ($child->nodeType === XML_ELEMENT_NODE && in_array(strtolower($child->nodeName), array('td', 'th'), true)) {
				$text = html_entity_decode($child->textContent, ENT_QUOTES, 'UTF-8');
				$text = trim((string) preg_replace('/\s+/u', ' ', $text));
				$cells[] = $text;
			}
		}
		if (count($cells) < 2) {
			continue;
		}
		$label = jvs_pdp_clean_spec_label($cells[0]);
		$value = trim($cells[1]);
		if ($label === '' || $value === '' || mb_strlen($label) > 80) {
			continue;
		}
		if (in_array(mb_strtolower($label), $skip_labels, true)) {
			continue;
		}
		$specs[] = array(
			'label' => $label,
			'value' => $value,
		);
	}

	return $specs;
}

/**
 * Extract plain bullet/line specs when a product has no structured Label: Value pairs.
 *
 * @param WC_Product $product Product instance.
 * @return array<int, string>
 */
function jvs_pdp_parse_bullet_specs($product)
{
	$short_desc = (string) $product->get_short_description();
	if (trim($short_desc) === '') {
		return array();
	}
	$normalized = preg_replace('/<(?:br\s*\/?|\/(?:p|li|tr|div|h[1-6]))>/i', "\n", $short_desc);
	$raw_text = html_entity_decode(wp_strip_all_tags($normalized), ENT_QUOTES, 'UTF-8');
	$raw_text = str_replace(array("\r\n", "\r"), "\n", $raw_text);
	$items = array();
	foreach (explode("\n", $raw_text) as $line) {
		$clean = jvs_pdp_clean_spec_label($line);
		if ($clean !== '') {
			$items[] = $clean;
		}
	}
	return $items;
}

/**
 * Parse technical specs from WC attributes, short description, or content tables.
 *
 * @param WC_Product $product Product instance.
 * @return array<int, array{label: string, value: string}>
 */
function jvs_pdp_parse_specs($product)
{
	$specs = array();

	// 1. WooCommerce product attributes (if any).
	foreach ($product->get_attributes() as $attr) {
		$label = jvs_pdp_clean_spec_label(wc_attribute_label($attr->get_name(), $product));
		if ($attr->is_taxonomy()) {
			$values = wc_get_product_terms($product->get_id(), $attr->get_name(), array('fields' => 'names'));
			$val = implode(', ', $values);
		} else {
			$val = implode(', ', $attr->get_options());
		}
		if ($label !== '' && $val !== '') {
			$specs[] = array(
				'label' => $label,
				'value' => trim($val),
			);
		}
	}

	// 2. Structured "Label: Value" lines in post_excerpt (short description).
	$specs = array_merge($specs, jvs_pdp_parse_label_value_lines($product->get_short_description()));

	// 3. Fallback to HTML tables or structured "Label: Value" lines in post_content.
	if (empty($specs)) {
		$content = (string) $product->get_description();
		$table_specs = jvs_pdp_parse_table_specs($content);
		if (!empty($table_specs)) {
			$specs = $table_specs;
		} else {
			$line_specs = jvs_pdp_parse_label_value_lines($content);
			if (count($line_specs) >= 2) {
				$specs = $line_specs;
			}
		}
	}

	return $specs;
}

/**
 * Pick 3–5 highlight specs for the right summary column.
 * Skips redundant brand/model/shipping rows already shown in header/footer.
 *
 * @param array<int, array{label: string, value: string}> $specs Parsed specs.
 * @param int                                             $limit Max items.
 * @return array<int, array{label: string, value: string}>
 */
function jvs_pdp_get_quick_specs($specs, $limit = 4)
{
	$skip_keywords = array('thương hiệu', 'model máy', 'giao hàng', 'bảo hành', 'xuất xứ');
	$quick = array();

	foreach ($specs as $row) {
		$lower = mb_strtolower($row['label']);
		$skip = false;
		foreach ($skip_keywords as $kw) {
			if (strpos($lower, $kw) !== false) {
				$skip = true;
				break;
			}
		}
		if ($skip) {
			continue;
		}
		$quick[] = $row;
		if (count($quick) >= $limit) {
			break;
		}
	}

	if (empty($quick) && !empty($specs)) {
		$quick = array_slice($specs, 0, $limit);
	}

	return $quick;
}

/**
 * Build gallery image list from WooCommerce featured image + gallery IDs,
 * falling back to verified local model image or WooCommerce placeholder.
 *
 * @param WC_Product $product Product instance.
 * @return array<int, array{thumb: string, full: string, alt: string}>
 */
function jvs_pdp_get_gallery_images($product)
{
	$items = array();
	$name = $product->get_name();

	$main_id = (int) $product->get_image_id();
	if ($main_id > 0) {
		$full = wp_get_attachment_image_url($main_id, 'large');
		$thumb = wp_get_attachment_image_url($main_id, 'woocommerce_gallery_thumbnail');
		if ($full) {
			$items[] = array(
				'thumb' => $thumb ? $thumb : $full,
				'full' => $full,
				'alt' => $name,
			);
		}
	}

	foreach ($product->get_gallery_image_ids() as $gid) {
		$full = wp_get_attachment_image_url($gid, 'large');
		$thumb = wp_get_attachment_image_url($gid, 'woocommerce_gallery_thumbnail');
		if ($full) {
			$items[] = array(
				'thumb' => $thumb ? $thumb : $full,
				'full' => $full,
				'alt' => $name,
			);
		}
	}

	if (empty($items)) {
		$fallback = function_exists('jvs_catalog_get_product_image_url')
			? jvs_catalog_get_product_image_url($product)
			: (function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src('large') : '');
		if ($fallback !== '') {
			$items[] = array(
				'thumb' => $fallback,
				'full' => $fallback,
				'alt' => $name,
			);
		}
	}

	return $items;
}

/**
 * Determine whether a product has a numeric price set (including 0) or is quote-only.
 *
 * @param WC_Product $product Product instance.
 * @return bool
 */
function jvs_pdp_has_price($product)
{
	if ($product->is_type('variable')) {
		$min = $product->get_variation_price('min', true);
		return ($min !== '' && $min !== null);
	}
	$raw = $product->get_price();
	return ($raw !== '' && $raw !== null);
}

/**
 * Get the primary non-brand equipment category term for breadcrumb.
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function jvs_pdp_get_primary_category($product_id)
{
	$terms = wp_get_post_terms($product_id, 'product_cat');
	if (is_wp_error($terms) || empty($terms)) {
		return null;
	}

	$brand_slugs = function_exists('jvs_catalog_brand_slugs') ? jvs_catalog_brand_slugs() : array();
	$excluded = function_exists('jvs_catalog_excluded_cat_slugs') ? jvs_catalog_excluded_cat_slugs() : array();

	foreach ($terms as $t) {
		if (!in_array($t->slug, $brand_slugs, true) && !in_array($t->slug, $excluded, true)) {
			return $t;
		}
	}

	return $terms[0];
}

/**
 * Get linked accessory/part products from WooCommerce upsells or cross-sells.
 *
 * @param WC_Product $product Product instance.
 * @return WC_Product[]
 */
function jvs_pdp_get_linked_parts($product)
{
	$ids = array_unique(array_merge($product->get_upsell_ids(), $product->get_cross_sell_ids()));
	if (empty($ids)) {
		return array();
	}

	$parts = array();
	foreach (array_slice($ids, 0, 8) as $id) {
		$p = wc_get_product($id);
		if ($p instanceof WC_Product && $p->get_status() === 'publish') {
			$parts[] = $p;
		}
	}
	return $parts;
}

/**
 * Get real technical document attachments/links if stored in post meta or attached PDFs.
 *
 * @param WC_Product $product Product instance.
 * @return array<int, array{title: string, url: string}>
 */
function jvs_pdp_get_documents($product)
{
	$docs = array();

	$attachments = get_posts(array(
		'post_type' => 'attachment',
		'post_parent' => $product->get_id(),
		'post_mime_type' => 'application/pdf',
		'posts_per_page' => 10,
		'post_status' => 'inherit',
	));

	foreach ($attachments as $att) {
		$url = wp_get_attachment_url($att->ID);
		if ($url) {
			$docs[] = array(
				'title' => $att->post_title !== '' ? $att->post_title : basename($url),
				'url' => $url,
			);
		}
	}

	return $docs;
}

/**
 * Strip decorative Unicode emojis and WordPress Twemoji <img> tags from product description HTML.
 *
 * @param string $html Rendered description HTML.
 * @return string
 */
function jvs_pdp_strip_emojis($html)
{
	if ($html === '') {
		return '';
	}

	// Remove WordPress Twemoji <img> replacements.
	$html = preg_replace('/<img[^>]*class=["\'][^"\']*\bemoji\b[^"\']*["\'][^>]*>/iu', '', $html);

	// Remove Unicode emoji blocks & variation selectors / ZWJ.
	$html = preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0E}\x{FE0F}\x{200D}]+/u', '', $html);

	return $html;
}

/**
 * Clean product description HTML by stripping emojis and removing duplicate spec tables
 * that were already extracted into the Thông số kỹ thuật tab.
 *
 * @param string     $html    Rendered description HTML.
 * @param WC_Product $product Product instance.
 * @return string
 */
function jvs_pdp_format_description($html, $product)
{
	$html = jvs_pdp_strip_emojis((string) $html);
	if ($html === '' || !$product) {
		return $html;
	}

	$has_short_specs = !empty($product->get_attributes())
		|| !empty(jvs_pdp_parse_label_value_lines($product->get_short_description()));

	if (!$has_short_specs && !empty(jvs_pdp_parse_table_specs($product->get_description()))) {
		$cleaned = preg_replace('/<table\b[^>]*>.*?<\/table>/is', '', $html);
		$cleaned = preg_replace(
			'/<(?:p|div|h[1-6])[^>]*>\s*(?:<(?:strong|b|span)[^>]*>\s*)?THÔNG SỐ KỸ THUẬT(?:\s*chi tiết)?\s*:?\s*(?:<\/(?:strong|b|span)>\s*)?<\/(?:p|div|h[1-6])>/iu',
			'',
			(string) $cleaned
		);
		$cleaned = preg_replace(
			'/<(?:strong|b)[^>]*>\s*THÔNG SỐ KỸ THUẬT(?:\s*chi tiết)?\s*:?\s*<\/(?:strong|b)>/iu',
			'',
			(string) $cleaned
		);

		if (trim(wp_strip_all_tags($cleaned)) !== '' || stripos($cleaned, '<img') !== false) {
			return trim($cleaned);
		}

		return '<p>Thông số kỹ thuật chi tiết đã được tổng hợp tại tab <strong>Thông số kỹ thuật</strong>.</p>';
	}

	return $html;
}

/**
 * Format ALL-CAPS product titles into readable sentence case while preserving model codes.
 *
 * @param string $title Raw product title.
 * @return string
 */
function jvs_pdp_format_card_title($title)
{
	$title = trim((string) $title);
	if ($title === '') {
		return '';
	}

	$upper = mb_strtoupper($title, 'UTF-8');
	if ($title !== $upper) {
		return $title;
	}

	$words = preg_split('/\s+/u', $title);
	$out = array();
	foreach ($words as $i => $w) {
		$has_digit = (bool) preg_match('/\d/', $w);
		if ($has_digit || in_array($w, array('LED', 'LCD', 'POE', 'IP', 'HD', '4K', 'USB', 'HDMI', 'WIFI', 'STEM', 'JVS', 'IQ', 'EIKI'), true)) {
			$out[] = $w;
		} else {
			$lower = mb_strtolower($w, 'UTF-8');
			$out[] = ($i === 0) ? (mb_strtoupper(mb_substr($lower, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($lower, 1, null, 'UTF-8')) : $lower;
		}
	}

	return implode(' ', $out);
}

/**
 * Extract up to 3 concise spec bullets for a B2B product card.
 *
 * @param WC_Product $product Product instance.
 * @param int        $limit   Max bullets.
 * @return string[]
 */
function jvs_pdp_extract_card_specs($product, $limit = 3)
{
	$parsed = jvs_pdp_parse_specs($product);
	$items = array();

	foreach ($parsed as $row) {
		$label = $row['label'];
		$val = rtrim(trim($row['value']), ":- \t");
		if ($label !== '' && $val !== '') {
			$items[] = $label . ': ' . $val;
		}
		if (count($items) >= $limit) {
			return $items;
		}
	}

	$raw = html_entity_decode(wp_strip_all_tags($product->get_short_description()), ENT_QUOTES, 'UTF-8');
	$lines = preg_split('/\r\n|\r|\n/', $raw);
	foreach ($lines as $line) {
		$clean = jvs_pdp_clean_spec_label($line);
		$clean = rtrim(trim($clean), ":- \t");
		if ($clean !== '' && !in_array($clean, $items, true)) {
			$items[] = $clean;
		}
		if (count($items) >= $limit) {
			break;
		}
	}

	return $items;
}

/**
 * Build B2B card data for a related or accessory product, matching homepage card layout.
 *
 * @param WC_Product $product Product instance.
 * @return array<string, mixed>
 */
function jvs_pdp_get_card_data($product)
{
	$pid = $product->get_id();
	$raw_name = $product->get_name();
	$sku = trim((string) $product->get_sku());
	$brand = function_exists('jvs_catalog_get_brand_label') ? jvs_catalog_get_brand_label($pid) : '';
	$badge = $brand !== '' ? $brand : 'Chính hãng';
	$cat = jvs_pdp_get_primary_category($pid);
	$meta_label = ($cat instanceof WP_Term) ? $cat->name : ($sku !== '' ? 'SKU: ' . $sku : 'Thiết bị JVS');
	$has_price = jvs_pdp_has_price($product);

	$clean_name = html_entity_decode(wp_strip_all_tags($raw_name), ENT_QUOTES, 'UTF-8');
	$clean_sku = html_entity_decode(wp_strip_all_tags($sku), ENT_QUOTES, 'UTF-8');

	return array(
		'url' => $product->get_permalink(),
		'title' => jvs_pdp_format_card_title($raw_name),
		'image' => function_exists('jvs_catalog_get_product_image_url') ? jvs_catalog_get_product_image_url($product) : '',
		'badge' => $badge,
		'meta' => $meta_label,
		'specs' => jvs_pdp_extract_card_specs($product, 3),
		'has_price' => $has_price,
		'price_html' => $has_price ? jvs_catalog_get_price_html($product) : '',
		'quote_url' => add_query_arg(
			array(
				'san-pham' => rawurlencode($clean_name),
				'model' => rawurlencode($clean_sku !== '' ? $clean_sku : $clean_name),
			),
			home_url('/lien-he/')
		),
	);
}

/**
 * Register hidden/admin-visible CPT to store quote print leads from PDP modal.
 */
add_action('init', function () {
	register_post_type('jvs_quote_log', array(
		'labels' => array(
			'name' => 'Yêu cầu In báo giá',
			'singular_name' => 'Yêu cầu In báo giá',
		),
		'public' => false,
		'show_ui' => true,
		'show_in_menu' => true,
		'menu_icon' => 'dashicons-media-spreadsheet',
		'menu_position' => 58,
		'supports' => array('title', 'editor'),
		'capability_type' => 'post',
	));
});

/**
 * AJAX handler to save customer info before printing a product quote sheet.
 */
function jvs_pdp_handle_print_quote_ajax()
{
	check_ajax_referer('jvs_pdp_quote_nonce', 'nonce');

	$name = isset($_POST['customer_name']) ? sanitize_text_field(wp_unslash($_POST['customer_name'])) : '';
	$phone = isset($_POST['customer_phone']) ? sanitize_text_field(wp_unslash($_POST['customer_phone'])) : '';
	$email = isset($_POST['customer_email']) ? sanitize_email(wp_unslash($_POST['customer_email'])) : '';
	$product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
	$product_name = isset($_POST['product_name']) ? sanitize_text_field(wp_unslash($_POST['product_name'])) : '';
	$product_sku = isset($_POST['product_sku']) ? sanitize_text_field(wp_unslash($_POST['product_sku'])) : '';

	if ($name === '' || $phone === '') {
		wp_send_json_error(array('message' => 'Vui lòng nhập đầy đủ Tên khách hàng và Số điện thoại.'), 400);
	}

	$post_title = sprintf('[%s] %s — %s', $phone, $name, $product_name !== '' ? $product_name : ('SP #' . $product_id));
	$post_body = sprintf(
		"Khách hàng: %s\nSố điện thoại: %s\nEmail: %s\nSản phẩm: %s\nModel/SKU: %s\nThời gian: %s",
		$name,
		$phone,
		$email !== '' ? $email : '(Không cung cấp)',
		$product_name,
		$product_sku !== '' ? $product_sku : '—',
		wp_date('d/m/Y H:i:s')
	);

	wp_insert_post(array(
		'post_type' => 'jvs_quote_log',
		'post_status' => 'publish',
		'post_title' => $post_title,
		'post_content' => $post_body,
	));

	$admin_email = get_option('admin_email');
	if (is_email($admin_email)) {
		@wp_mail($admin_email, '[JVS] Khách hàng in báo giá: ' . $product_name, $post_body);
	}

	wp_send_json_success(array('saved' => true));
}
add_action('wp_ajax_jvs_pdp_print_quote', 'jvs_pdp_handle_print_quote_ajax');
add_action('wp_ajax_nopriv_jvs_pdp_print_quote', 'jvs_pdp_handle_print_quote_ajax');

/**
 * Maximum allowed quantity per line item in WooCommerce cart (B2B anti-overflow guard).
 */
define('JVS_MAX_CART_ITEM_QTY', 999);

/**
 * Cap HTML quantity input max attribute to JVS_MAX_CART_ITEM_QTY (respecting lower stock limits).
 *
 * @param array<string, mixed> $args Quantity input arguments.
 * @return array<string, mixed>
 */
function jvs_limit_quantity_input_args($args)
{
	$max_cap = JVS_MAX_CART_ITEM_QTY;
	if (!empty($args['max_value']) && (int) $args['max_value'] > 0) {
		$args['max_value'] = min((int) $args['max_value'], $max_cap);
	} else {
		$args['max_value'] = $max_cap;
	}
	return $args;
}
add_filter('woocommerce_quantity_input_args', 'jvs_limit_quantity_input_args', 20);

/**
 * Validate add-to-cart quantity so oversized/overflow numbers are blocked with a notice.
 *
 * @param bool $passed       Whether validation passed.
 * @param int  $product_id   Product ID.
 * @param int  $quantity     Requested quantity.
 * @param int  $variation_id Variation ID (optional).
 * @return bool
 */
function jvs_validate_add_to_cart_qty($passed, $product_id, $quantity, $variation_id = 0)
{
	if (!$passed) {
		return false;
	}

	$max_cap = JVS_MAX_CART_ITEM_QTY;
	$qty_num = is_numeric($quantity) ? (float) $quantity : 0;

	if (!is_finite($qty_num) || $qty_num <= 0 || $qty_num > $max_cap) {
		wc_add_notice(
			sprintf(
				'Số lượng tối đa cho mỗi sản phẩm là %d. Với đơn hàng dự án số lượng lớn hơn, vui lòng liên hệ JVS để được báo giá tốt nhất.',
				$max_cap
			),
			'error'
		);
		return false;
	}

	if (function_exists('WC') && WC()->cart) {
		$target_id = $variation_id ? (int) $variation_id : (int) $product_id;
		$existing_qty = 0;
		foreach (WC()->cart->get_cart() as $item) {
			$item_target = !empty($item['variation_id']) ? (int) $item['variation_id'] : (int) $item['product_id'];
			if ($item_target === $target_id) {
				$existing_qty += (int) $item['quantity'];
			}
		}
		if ($existing_qty + (int) $qty_num > $max_cap) {
			wc_add_notice(
				sprintf(
					'Tổng số lượng sản phẩm này trong giỏ hàng không thể vượt quá %d. Với đơn hàng số lượng lớn hơn, vui lòng liên hệ JVS để được báo giá.',
					$max_cap
				),
				'error'
			);
			return false;
		}
	}

	return true;
}
add_filter('woocommerce_add_to_cart_validation', 'jvs_validate_add_to_cart_qty', 20, 4);

/**
 * Validate cart quantity updates on the Cart page.
 *
 * @param bool   $passed        Whether validation passed.
 * @param string $cart_item_key Cart item key.
 * @param array  $values        Cart item data.
 * @param mixed  $quantity      Requested new quantity.
 * @return bool
 */
function jvs_validate_update_cart_qty($passed, $cart_item_key, $values, $quantity)
{
	if (!$passed) {
		return false;
	}

	$max_cap = JVS_MAX_CART_ITEM_QTY;
	$qty_num = is_numeric($quantity) ? (float) $quantity : -1;

	if (!is_finite($qty_num) || $qty_num < 0 || $qty_num > $max_cap) {
		wc_add_notice(
			sprintf(
				'Số lượng tối đa cho mỗi sản phẩm là %d. Với đơn hàng dự án số lượng lớn hơn, vui lòng liên hệ JVS để được báo giá tốt nhất.',
				$max_cap
			),
			'error'
		);
		return false;
	}

	return true;
}
add_filter('woocommerce_update_cart_validation', 'jvs_validate_update_cart_qty', 20, 4);

/**
 * Sanitize any existing oversized/corrupted quantities already stored in cart session.
 *
 * @param WC_Cart $cart WooCommerce cart instance.
 */
function jvs_sanitize_loaded_cart_quantities($cart)
{
	if (!$cart || !method_exists($cart, 'get_cart')) {
		return;
	}

	$max_cap = JVS_MAX_CART_ITEM_QTY;
	$adjusted = false;

	foreach ($cart->get_cart() as $cart_item_key => $item) {
		$qty = isset($item['quantity']) ? (float) $item['quantity'] : 0;
		if (!is_finite($qty) || $qty > $max_cap) {
			$cart->set_quantity($cart_item_key, $max_cap, false);
			$adjusted = true;
		}
	}

	if ($adjusted && function_exists('wc_add_notice') && !is_admin()) {
		wc_add_notice(
			sprintf(
				'Số lượng sản phẩm trong giỏ đã được điều chỉnh về mức tối đa %d/sản phẩm. Với đơn hàng số lượng lớn hơn, vui lòng liên hệ JVS.',
				$max_cap
			),
			'notice'
		);
	}
}
add_action('woocommerce_cart_loaded_from_session', 'jvs_sanitize_loaded_cart_quantities', 20);

/**
 * Resolve a fallback product image URL when WooCommerce attachment thumbnail is missing.
 *
 * @param WC_Product|null $product Product instance.
 * @return string
 */
function jvs_get_fallback_product_image_url($product)
{
	if (!$product || !is_a($product, 'WC_Product') || !function_exists('jvs_catalog_get_product_image_url')) {
		return '';
	}

	$image_id = (int) $product->get_image_id();
	if ($image_id > 0 && wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail')) {
		return '';
	}

	$placeholder = function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src('woocommerce_thumbnail') : '';
	$url         = jvs_catalog_get_product_image_url($product);

	if (($url === '' || $url === $placeholder) && $product->is_type('variation') && $product->get_parent_id()) {
		$parent = wc_get_product($product->get_parent_id());
		if ($parent) {
			$url = jvs_catalog_get_product_image_url($parent);
		}
	}

	if ($url === '' || ($placeholder !== '' && $url === $placeholder)) {
		return '';
	}

	return $url;
}

/**
 * Build an <img> tag for a resolved fallback product image URL.
 *
 * @param WC_Product           $product   Product instance.
 * @param string               $image_url Resolved image URL.
 * @param string               $size      Requested image size slug.
 * @param array<string, mixed> $attr      Optional image attributes.
 * @return string
 */
function jvs_build_fallback_product_img_tag($product, $image_url, $size = 'woocommerce_thumbnail', $attr = array())
{
	$alt      = !empty($attr['alt']) ? (string) $attr['alt'] : $product->get_name();
	$class    = !empty($attr['class']) ? (string) $attr['class'] : ('attachment-' . $size . ' size-' . $size);
	$loading  = !empty($attr['loading']) ? (string) $attr['loading'] : 'lazy';
	$decoding = !empty($attr['decoding']) ? (string) $attr['decoding'] : 'async';

	return sprintf(
		'<img src="%s" alt="%s" class="%s" loading="%s" decoding="%s" />',
		esc_url($image_url),
		esc_attr($alt),
		esc_attr($class),
		esc_attr($loading),
		esc_attr($decoding)
	);
}

/**
 * Fallback product image HTML when WC_Product::get_image() has no attachment ID.
 * Covers mini-cart, order details, and WooCommerce templates using $product->get_image().
 *
 * @param string               $image       Default image HTML.
 * @param WC_Product           $product     Product instance.
 * @param string|array         $size        Image size.
 * @param array<string, mixed> $attr        Image attributes.
 * @param bool                 $placeholder Whether placeholder was requested.
 * @return string
 */
function jvs_product_get_image_fallback($image, $product, $size, $attr, $placeholder = true)
{
	if (is_admin() && !wp_doing_ajax()) {
		return $image;
	}

	$url = jvs_get_fallback_product_image_url($product);
	if ($url === '') {
		return $image;
	}

	$size_slug = is_string($size) && $size !== '' ? $size : 'woocommerce_thumbnail';
	return jvs_build_fallback_product_img_tag($product, $url, $size_slug, is_array($attr) ? $attr : array());
}
add_filter('woocommerce_product_get_image', 'jvs_product_get_image_fallback', 20, 5);

/**
 * Fallback cart item thumbnail when Blocksy/WooCommerce renders a placeholder for
 * products whose image is stored in _jvs_featured_image_url or model map.
 *
 * @param string               $thumbnail     Default thumbnail HTML.
 * @param array<string, mixed> $cart_item     Cart item data.
 * @param string               $cart_item_key Cart item key.
 * @return string
 */
function jvs_cart_item_thumbnail_fallback($thumbnail, $cart_item, $cart_item_key)
{
	$product = null;
	if (isset($cart_item['data']) && is_a($cart_item['data'], 'WC_Product')) {
		$product = $cart_item['data'];
	} elseif (!empty($cart_item['product_id'])) {
		$product = wc_get_product((int) $cart_item['product_id']);
	}

	$url = jvs_get_fallback_product_image_url($product);
	if ($url === '') {
		return $thumbnail;
	}

	$img_html = jvs_build_fallback_product_img_tag($product, $url, 'woocommerce_thumbnail');

	if (preg_match('/^(<a\b[^>]*>).*(<\/a>)$/is', trim((string) $thumbnail), $matches)) {
		return $matches[1] . $img_html . $matches[2];
	}

	return $img_html;
}
add_filter('woocommerce_cart_item_thumbnail', 'jvs_cart_item_thumbnail_fallback', 20, 3);

/**
 * Render product thumbnail next to product name in frontend Order Details.
 *
 * @param string                $name Product name HTML.
 * @param WC_Order_Item_Product $item Order item.
 * @return string
 */
function jvs_order_item_name_with_thumb($name, $item)
{
	if (is_admin() || did_action('woocommerce_email_header') || !is_a($item, 'WC_Order_Item_Product')) {
		return $name;
	}

	$product = $item->get_product();
	if (!$product) {
		return $name;
	}

	$thumb = $product->get_image('woocommerce_gallery_thumbnail', array('class' => 'jvs-order-item-thumb'));
	if (!$thumb) {
		return $name;
	}

	return '<span class="jvs-order-item-wrap">' . $thumb . '<span class="jvs-order-item-title">' . $name . '</span></span>';
}
add_filter('woocommerce_order_item_name', 'jvs_order_item_name_with_thumb', 20, 2);

/**
 * Keep clean "SL: X" badge on Checkout order summary.
 *
 * @param string $html Default quantity HTML.
 * @param mixed  $item Order item or cart item array.
 * @return string
 */
function jvs_format_order_item_qty_badge($html, $item)
{
	if (is_array($item) && isset($item['quantity'])) {
		return ' <strong class="product-quantity jvs-order-qty-badge">SL: ' . esc_html((int) $item['quantity']) . '</strong>';
	}

	return $html;
}
add_filter('woocommerce_checkout_cart_item_quantity', 'jvs_format_order_item_qty_badge', 20, 2);

/**
 * Append "(X sản phẩm)" to Subtotal label in WooCommerce Order Details totals.
 *
 * @param array<string, array<string, string>> $total_rows Order total rows.
 * @param WC_Order                             $order      Order instance.
 * @return array<string, array<string, string>>
 */
function jvs_add_order_total_qty_row($total_rows, $order)
{
	if (!$order || !is_a($order, 'WC_Order') || !isset($total_rows['cart_subtotal'])) {
		return $total_rows;
	}

	$total_qty = 0;
	foreach ($order->get_items() as $item) {
		$total_qty += (int) $item->get_quantity();
	}

	if ($total_qty <= 0) {
		return $total_rows;
	}

	$base_label = rtrim((string) $total_rows['cart_subtotal']['label'], ": \t\n\r\0\x0B");
	$total_rows['cart_subtotal']['label'] = sprintf('%s (%d sản phẩm):', $base_label, $total_qty);

	return $total_rows;
}
add_filter('woocommerce_get_order_item_totals', 'jvs_add_order_total_qty_row', 20, 2);

/**
 * Render prominent B2B confirmation banner at the top of the Order Received page.
 *
 * @param int $order_id Order ID.
 */
function jvs_render_thankyou_confirmation_banner($order_id)
{
	$order = wc_get_order($order_id);
	if (!$order || $order->has_status('failed')) {
		return;
	}
	?>
	<div class="jvs-thankyou-banner" role="status">
		<div class="jvs-thankyou-banner__icon" aria-hidden="true">
			<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
				stroke-linecap="round" stroke-linejoin="round">
				<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
				<polyline points="22 4 12 14.01 9 11.01"></polyline>
			</svg>
		</div>
		<div class="jvs-thankyou-banner__body">
			<h2 class="jvs-thankyou-banner__title">
				Đặt hàng thành công — Mã đơn <span>#<?php echo esc_html($order->get_order_number()); ?></span>
			</h2>
			<p class="jvs-thankyou-banner__desc">
				Bộ phận kinh doanh JVS sẽ liên hệ xác nhận đơn &amp; hỗ trợ xuất hóa đơn VAT trong giờ hành chính.
			</p>
		</div>
	</div>
	<?php
}
add_action('woocommerce_before_thankyou', 'jvs_render_thankyou_confirmation_banner', 10);

/**
 * Render next-step B2B action buttons at the bottom of the Order Received page.
 *
 * @param int $order_id Order ID.
 */
function jvs_render_thankyou_actions($order_id)
{
	$order = wc_get_order($order_id);
	if (!$order || $order->has_status('failed')) {
		return;
	}

	$shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/san-pham/');
	if (!$shop_url) {
		$shop_url = home_url('/san-pham/');
	}

	$hotline = trim((string) get_theme_mod('jvs_header_hotline', get_option('jvs_hotline', '')));
	if ($hotline === '') {
		$hotline = '0967 033 533';
	}
	$hotline_tel = preg_replace('/[^0-9+]/', '', $hotline);
	?>
	<div class="jvs-thankyou-actions">
		<a class="jvs-thankyou-btn jvs-thankyou-btn--primary" href="<?php echo esc_url($shop_url); ?>">
			Tiếp tục xem sản phẩm
		</a>
		<button type="button" class="jvs-thankyou-btn jvs-thankyou-btn--outline" onclick="window.print();">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
				stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<polyline points="6 9 6 2 18 2 18 9"></polyline>
				<path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
				<rect x="6" y="14" width="12" height="8"></rect>
			</svg>
			In đơn hàng
		</button>
		<a class="jvs-thankyou-btn jvs-thankyou-btn--ghost" href="tel:<?php echo esc_attr($hotline_tel); ?>">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
				stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path
					d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
				</path>
			</svg>
			Liên hệ hỗ trợ (<?php echo esc_html($hotline); ?>)
		</a>
	</div>
	<?php
}
add_action('woocommerce_thankyou', 'jvs_render_thankyou_actions', 25);
