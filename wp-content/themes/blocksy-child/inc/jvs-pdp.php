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
 * Parse "Label: Value" technical specs from product short description + WC attributes.
 * Handles both "Label: Value" on one line and "Label\n: Value" across two lines.
 *
 * @param WC_Product $product Product instance.
 * @return array<int, array{label: string, value: string}>
 */
function jvs_pdp_parse_specs($product)
{
	$specs = array();

	// 1. WooCommerce product attributes (if any).
	foreach ($product->get_attributes() as $attr) {
		$label = wc_attribute_label($attr->get_name(), $product);
		if ($attr->is_taxonomy()) {
			$values = wc_get_product_terms($product->get_id(), $attr->get_name(), array('fields' => 'names'));
			$val    = implode(', ', $values);
		} else {
			$val = implode(', ', $attr->get_options());
		}
		if ($label !== '' && $val !== '') {
			$specs[] = array(
				'label' => $label,
				'value' => $val,
			);
		}
	}

	// 2. Structured "Label: Value" lines in post_excerpt (short description).
	$raw_excerpt = html_entity_decode(wp_strip_all_tags($product->get_short_description()), ENT_QUOTES, 'UTF-8');
	$raw_excerpt = str_replace(array("\r\n", "\r"), "\n", $raw_excerpt);
	$lines       = explode("\n", $raw_excerpt);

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
		if ($pos === false || $pos === 0) {
			continue;
		}
		$label = trim(substr($entry, 0, $pos));
		$value = trim(substr($entry, $pos + 1));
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
	$quick         = array();

	foreach ($specs as $row) {
		$lower = mb_strtolower($row['label']);
		$skip  = false;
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
	$name  = $product->get_name();

	$main_id = (int) $product->get_image_id();
	if ($main_id > 0) {
		$full  = wp_get_attachment_image_url($main_id, 'large');
		$thumb = wp_get_attachment_image_url($main_id, 'woocommerce_gallery_thumbnail');
		if ($full) {
			$items[] = array(
				'thumb' => $thumb ? $thumb : $full,
				'full'  => $full,
				'alt'   => $name,
			);
		}
	}

	foreach ($product->get_gallery_image_ids() as $gid) {
		$full  = wp_get_attachment_image_url($gid, 'large');
		$thumb = wp_get_attachment_image_url($gid, 'woocommerce_gallery_thumbnail');
		if ($full) {
			$items[] = array(
				'thumb' => $thumb ? $thumb : $full,
				'full'  => $full,
				'alt'   => $name,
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
				'full'  => $fallback,
				'alt'   => $name,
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
	$excluded    = function_exists('jvs_catalog_excluded_cat_slugs') ? jvs_catalog_excluded_cat_slugs() : array();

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
		'post_type'      => 'attachment',
		'post_parent'    => $product->get_id(),
		'post_mime_type' => 'application/pdf',
		'posts_per_page' => 10,
		'post_status'    => 'inherit',
	));

	foreach ($attachments as $att) {
		$url = wp_get_attachment_url($att->ID);
		if ($url) {
			$docs[] = array(
				'title' => $att->post_title !== '' ? $att->post_title : basename($url),
				'url'   => $url,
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
