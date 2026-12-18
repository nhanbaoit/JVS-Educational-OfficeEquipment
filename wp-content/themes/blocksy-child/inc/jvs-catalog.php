<?php
/**
 * JVS B2B Product Catalog: filtering, search, sorting, pricing/stock helpers,
 * and single-product quote CTA integration.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Known brand slugs stored inside product_cat in the JVS WooCommerce database.
 *
 * @return string[]
 */
function jvs_catalog_brand_slugs()
{
	return array(
		'boxlight',
		'cisco',
		'dahua',
		'duratech',
		'eiki',
		'epson',
		'grundig',
		'idis',
		'ikedo',
		'ikewaga',
		'imou',
		'iq',
		'lg',
		'magitech',
		'maxell',
		'mositech',
		'phglock',
		'philips',
		'plustek',
		'ricoh',
		'ronald-jack',
		'samsung',
		'sony',
		'summy',
		'tekcom',
		'u-pointer',
	);
}

/**
 * Non-equipment meta-category slugs to exclude from the sidebar category list.
 *
 * @return string[]
 */
function jvs_catalog_excluded_cat_slugs()
{
	return array(
		'uncategorized',
		'san-pham-noi-bat',
		'san-pham-khuyen-mai',
		'hien-thi-trang-chu',
		'thuong-hieu',
		'man-hinh',
		'may-huy-tai-lieu-magitech',
		'may-photocopy',
		'nha-thong-minh',
		'san-pham-dan-dung-khac',
		'san-pham-khac',
		'thiet-bi-summy',
		'thiet-bi-van-phong',
	);
}

/**
 * Check if current request is a WooCommerce catalog page (Shop, Taxonomy, or Product Search).
 *
 * @return bool
 */
function jvs_is_catalog_page()
{
	if (!function_exists('is_woocommerce')) {
		return false;
	}

	if (is_shop() || is_product_taxonomy()) {
		return true;
	}

	if (is_search()) {
		$pt = get_query_var('post_type');
		if ($pt === 'product' || (is_array($pt) && in_array('product', $pt, true))) {
			return true;
		}
	}

	return false;
}

/**
 * Parse sanitized array of slugs/tokens from $_GET.
 *
 * @param string $key Query param name.
 * @return string[]
 */
function jvs_catalog_get_param_array($key)
{
	if (!isset($_GET[$key])) {
		return array();
	}

	$raw = wp_unslash($_GET[$key]);
	if (!is_array($raw)) {
		$raw = array($raw);
	}

	$clean = array();
	foreach ($raw as $val) {
		$slug = sanitize_title((string) $val);
		if ($slug !== '') {
			$clean[] = $slug;
		}
	}

	return array_values(array_unique($clean));
}

/**
 * Build the base URL for the current catalog context (Shop or Category/Tag archive),
 * stripped of /page/N/ so filter/sort changes always reset to page 1.
 *
 * @return string
 */
function jvs_catalog_base_url()
{
	if (is_product_taxonomy()) {
		$term = get_queried_object();
		if ($term && !is_wp_error($term)) {
			$link = get_term_link($term);
			if (!is_wp_error($link)) {
				return $link;
			}
		}
	}

	$shop_id = function_exists('wc_get_page_id') ? wc_get_page_id('shop') : 0;
	if ($shop_id > 0) {
		return get_permalink($shop_id);
	}

	return home_url('/san-pham/');
}

/**
 * Build the "Xóa bộ lọc" URL preserving current archive context and search keyword.
 *
 * @return string
 */
function jvs_catalog_clear_filters_url()
{
	$base = jvs_catalog_base_url();
	$args = array();

	$search = trim((string) get_search_query(false));
	if ($search !== '') {
		$args['s']         = $search;
		$args['post_type'] = 'product';
	}

	if (!empty($_GET['orderby'])) {
		$args['orderby'] = sanitize_text_field(wp_unslash($_GET['orderby']));
	}

	return !empty($args) ? add_query_arg($args, $base) : $base;
}

/**
 * Apply catalog filters (jvs_cat, jvs_brand, jvs_stock) and pagination count (12)
 * to the main WooCommerce product query.
 */
add_action('pre_get_posts', function ($query) {
	if (is_admin() || !$query->is_main_query()) {
		return;
	}

	$is_product_archive = $query->is_post_type_archive('product') || $query->is_tax(get_object_taxonomies('product'));
	$pt                 = $query->get('post_type');
	$is_product_search  = $query->is_search() && ($pt === 'product' || (is_array($pt) && in_array('product', $pt, true)));

	if (!$is_product_archive && !$is_product_search) {
		return;
	}

	$query->set('posts_per_page', 12);

	$tax_query = $query->get('tax_query');
	if (!is_array($tax_query)) {
		$tax_query = array();
	}

	$selected_cats   = jvs_catalog_get_param_array('jvs_cat');
	$selected_brands = jvs_catalog_get_param_array('jvs_brand');

	if (!empty($selected_cats)) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $selected_cats,
			'operator' => 'IN',
		);
	}

	if (!empty($selected_brands)) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $selected_brands,
			'operator' => 'IN',
		);
	}

	if (!empty($selected_cats) || !empty($selected_brands)) {
		$tax_query['relation'] = 'AND';
		$query->set('tax_query', $tax_query);
	}

	$selected_stocks = jvs_catalog_get_param_array('jvs_stock');
	$allowed_stocks  = array('instock', 'outofstock', 'onbackorder');
	$selected_stocks = array_values(array_intersect($selected_stocks, $allowed_stocks));

	if (!empty($selected_stocks)) {
		$meta_query = $query->get('meta_query');
		if (!is_array($meta_query)) {
			$meta_query = array();
		}
		$meta_query[] = array(
			'key'     => '_stock_status',
			'value'   => $selected_stocks,
			'compare' => 'IN',
		);
		$query->set('meta_query', $meta_query);
	}
}, 20);

/**
 * Extend product search to also match SKU (_sku) and product_cat / product_tag names
 * (e.g., searching "AYX402", "A6510", or brand "Ricoh" / "Boxlight").
 * Only applies to product search queries and preserves catalog visibility rules.
 */
add_filter('posts_search', function ($search, $wp_query) {
	global $wpdb;

	if (is_admin() || !$wp_query->is_main_query() || !$wp_query->is_search()) {
		return $search;
	}

	$term = trim((string) $wp_query->get('s'));
	if ($term === '') {
		return $search;
	}

	$post_type = $wp_query->get('post_type');
	if ($post_type !== 'product' && !(is_array($post_type) && in_array('product', $post_type, true))) {
		return $search;
	}

	$like = '%' . $wpdb->esc_like($term) . '%';

	$extra_clause = $wpdb->prepare(
		" OR EXISTS (
			SELECT 1 FROM {$wpdb->postmeta} jvs_pm
			WHERE jvs_pm.post_id = {$wpdb->posts}.ID
			AND jvs_pm.meta_key = '_sku'
			AND jvs_pm.meta_value LIKE %s
		) OR EXISTS (
			SELECT 1 FROM {$wpdb->term_relationships} jvs_tr
			INNER JOIN {$wpdb->term_taxonomy} jvs_tt ON jvs_tr.term_taxonomy_id = jvs_tt.term_taxonomy_id
			INNER JOIN {$wpdb->terms} jvs_t ON jvs_tt.term_id = jvs_t.term_id
			WHERE jvs_tr.object_id = {$wpdb->posts}.ID
			AND jvs_tt.taxonomy IN ('product_cat', 'product_tag')
			AND jvs_t.name LIKE %s
		)",
		$like,
		$like
	);

	if (preg_match('/^\s*AND\s*\(/', $search)) {
		$search = preg_replace('/\)\s*$/', $extra_clause . ')', $search, 1);
	}

	return $search;
}, 20, 2);

/**
 * Resolve sidebar filter terms (categories & brands) and compute consistent counts
 * matching the current search keyword, archive term, and other active filter groups.
 *
 * @return array{categories: array, brands: array, stocks: array}
 */
function jvs_catalog_get_facets()
{
	$brand_slugs = jvs_catalog_brand_slugs();
	$primary_cat_groups = array(
		array('man-hinh-tuong-tac-2', 'man-hinh-tuong-tac'),
		array('man-hinh-cuong-luc'),
		array('hoi-nghi-truyen-hinh'),
		array('may-huy-tai-lieu'),
		array('camera-giam-sat'),
		array('man-hinh-led', 'man-hinh-led-trong-nha'),
		array('may-chieu'),
		array('may-scan'),
		array('may-in'),
		array('tivi'),
		array('linh-phu-kien'),
		array('man-hinh-chuyen-dung'),
		array('bang-day-hoc-thong-minh', 'bang-truot'),
		array('man-hinh-quang-cao'),
		array('phan-mem-ban-quyen'),
	);

	$primary_slugs = array();
	foreach ($primary_cat_groups as $group) {
		foreach ($group as $s) {
			$primary_slugs[] = $s;
		}
	}

	$cat_terms = get_terms(array(
		'taxonomy'   => 'product_cat',
		'slug'       => $primary_slugs,
		'hide_empty' => true,
	));
	$cat_by_slug = array();
	if (!is_wp_error($cat_terms) && !empty($cat_terms)) {
		foreach ($cat_terms as $term) {
			$cat_by_slug[$term->slug] = $term;
		}
	}

	$categories = array();
	foreach ($primary_cat_groups as $group) {
		foreach ($group as $s) {
			if (isset($cat_by_slug[$s])) {
				$categories[] = $cat_by_slug[$s];
				break;
			}
		}
	}

	$brand_terms = get_terms(array(
		'taxonomy'   => 'product_cat',
		'slug'       => $brand_slugs,
		'parent'     => 0,
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	));
	$brands = (!is_wp_error($brand_terms) && !empty($brand_terms)) ? $brand_terms : array();

	// Compute consistent counts for each group given the other active filters.
	$cat_counts   = jvs_catalog_count_terms_for_group('cat');
	$brand_counts = jvs_catalog_count_terms_for_group('brand');
	$stock_counts = jvs_catalog_count_stocks();

	foreach ($categories as $t) {
		$t->jvs_count = isset($cat_counts[$t->term_id]) ? (int) $cat_counts[$t->term_id] : 0;
	}
	foreach ($brands as $t) {
		$t->jvs_count = isset($brand_counts[$t->term_id]) ? (int) $brand_counts[$t->term_id] : 0;
	}

	return array(
		'categories' => $categories,
		'brands'     => $brands,
		'stocks'     => $stock_counts,
	);
}

/**
 * Helper: get matching product IDs for a subset of active filters (omitting $omit_group).
 *
 * @param string $omit_group 'cat' | 'brand' | 'stock'.
 * @return int[]
 */
function jvs_catalog_get_matching_ids_without($omit_group)
{
	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	);

	$search = trim((string) get_search_query(false));
	if ($search !== '') {
		$args['s'] = $search;
	}

	$tax_query = array('relation' => 'AND');

	// Exclude hidden catalog items per WooCommerce visibility.
	$exclude_terms = array('exclude-from-catalog');
	if ($search !== '') {
		$exclude_terms[] = 'exclude-from-search';
	}
	$tax_query[] = array(
		'taxonomy' => 'product_visibility',
		'field'    => 'slug',
		'terms'    => $exclude_terms,
		'operator' => 'NOT IN',
	);

	if (is_product_taxonomy()) {
		$queried = get_queried_object();
		if ($queried && !is_wp_error($queried)) {
			$tax_query[] = array(
				'taxonomy' => $queried->taxonomy,
				'field'    => 'term_id',
				'terms'    => array((int) $queried->term_id),
			);
		}
	}

	if ($omit_group !== 'cat') {
		$cats = jvs_catalog_get_param_array('jvs_cat');
		if (!empty($cats)) {
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $cats,
				'operator' => 'IN',
			);
		}
	}

	if ($omit_group !== 'brand') {
		$brands = jvs_catalog_get_param_array('jvs_brand');
		if (!empty($brands)) {
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $brands,
				'operator' => 'IN',
			);
		}
	}

	$args['tax_query'] = $tax_query;

	if ($omit_group !== 'stock') {
		$stocks = array_intersect(jvs_catalog_get_param_array('jvs_stock'), array('instock', 'outofstock', 'onbackorder'));
		if (!empty($stocks)) {
			$args['meta_query'] = array(
				array(
					'key'     => '_stock_status',
					'value'   => array_values($stocks),
					'compare' => 'IN',
				),
			);
		}
	}

	$q = new WP_Query($args);
	return array_map('intval', $q->posts);
}

/**
 * Count product_cat terms among products matching the other active filters.
 *
 * @param string $group 'cat' | 'brand'.
 * @return array<int,int> Map of term_id => count.
 */
function jvs_catalog_count_terms_for_group($group)
{
	global $wpdb;

	$ids = jvs_catalog_get_matching_ids_without($group);
	if (empty($ids)) {
		return array();
	}

	$id_list = implode(',', $ids);
	if ($group === 'cat') {
		$parents = array();
		$tax_rows = $wpdb->get_results("SELECT term_id, parent FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'product_cat'");
		foreach ($tax_rows as $tr) {
			$parents[(int) $tr->term_id] = (int) $tr->parent;
		}
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rel_rows = $wpdb->get_results("SELECT tr.object_id, tt.term_id FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id WHERE tt.taxonomy = 'product_cat' AND tr.object_id IN ({$id_list})");
		$seen = array();
		foreach ($rel_rows as $row) {
			$obj_id = (int) $row->object_id;
			$tid    = (int) $row->term_id;
			$depth  = 0;
			while ($tid > 0 && $depth < 10) {
				$seen[$tid][$obj_id] = true;
				$tid = isset($parents[$tid]) ? $parents[$tid] : 0;
				$depth++;
			}
		}
		$counts = array();
		foreach ($seen as $tid => $objs) {
			$counts[$tid] = count($objs);
		}
		return $counts;
	}

	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results("SELECT tt.term_id, COUNT(DISTINCT tr.object_id) AS cnt FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id WHERE tt.taxonomy = 'product_cat' AND tr.object_id IN ({$id_list}) GROUP BY tt.term_id");

	$counts = array();
	foreach ($rows as $row) {
		$counts[(int) $row->term_id] = (int) $row->cnt;
	}
	return $counts;
}

/**
 * Count stock statuses among products matching the other active filters.
 *
 * @return array<string,int>
 */
function jvs_catalog_count_stocks()
{
	global $wpdb;

	$ids = jvs_catalog_get_matching_ids_without('stock');
	if (empty($ids)) {
		return array('instock' => 0, 'outofstock' => 0, 'onbackorder' => 0);
	}

	$id_list = implode(',', $ids);
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$rows = $wpdb->get_results("SELECT meta_value AS st, COUNT(DISTINCT post_id) AS cnt FROM {$wpdb->postmeta} WHERE meta_key = '_stock_status' AND post_id IN ({$id_list}) GROUP BY meta_value");

	$counts = array('instock' => 0, 'outofstock' => 0, 'onbackorder' => 0);
	foreach ($rows as $row) {
		if (isset($counts[$row->st])) {
			$counts[$row->st] = (int) $row->cnt;
		}
	}
	return $counts;
}

/**
 * Get the brand label for a product card (from brand term in product_cat, or primary category).
 *
 * @param int $product_id Product ID.
 * @return string
 */
function jvs_catalog_get_brand_label($product_id)
{
	$terms = wp_get_post_terms($product_id, 'product_cat');
	if (is_wp_error($terms) || empty($terms)) {
		return '';
	}

	$brand_slugs = jvs_catalog_brand_slugs();
	foreach ($terms as $t) {
		if (in_array($t->slug, $brand_slugs, true)) {
			return $t->name;
		}
	}

	$excluded = jvs_catalog_excluded_cat_slugs();
	foreach ($terms as $t) {
		if (!in_array($t->slug, $excluded, true)) {
			return $t->name;
		}
	}

	return '';
}

/**
 * Get the product image URL from WooCommerce record, falling back to verified local
 * model uploads only when _thumbnail_id is unset, then WooCommerce placeholder.
 *
 * @param WC_Product $product Product instance.
 * @return string
 */
function jvs_catalog_get_product_image_url($product)
{
	$image_id = (int) $product->get_image_id();
	if ($image_id > 0) {
		$url = wp_get_attachment_image_url($image_id, 'woocommerce_thumbnail');
		if ($url) {
			return $url;
		}
	}

	// Known verified model files in wp-content/uploads/2026/12/ when DB thumbnail is missing.
	$name_lower = mb_strtolower($product->get_name());
	$model_map  = array(
		'ricoh a6510'          => 'Ricoh-A6510.jpg',
		'ricoh a7510'          => 'Ricoh-A7510.jpg',
		'ricoh a8610'          => 'Ricoh-A8610.jpg',
		'ricoh im 8000'        => 'IM-8000.png',
		'ricoh im 6000'        => 'IM-6000.png',
		'ricoh im 3010'        => 'Ricoh-IM-3010.png',
		'ricoh fi-8150'        => 'Ricoh-Fi-8150.png',
		'ricoh fi-8170'        => 'Ricoh-Fi-8170.png',
		'ricoh ix100'          => 'Ricoh-iX100.png',
		'ricoh sp 1120n'       => 'May-quet-Ricoh-SP-1120N.png',
		'ricoh sp 1425'        => 'May-quet-Ricoh-SP-1425.jpg',
		'oki b433dn'           => 'OKI-B433DN.png',
		'grundig gu-ci-ac8616v'=> 'Grundig-GU-CI-AC8616V.png',
	);

	foreach ($model_map as $needle => $file) {
		if (strpos($name_lower, $needle) !== false) {
			$rel_path = '/uploads/2026/12/' . $file;
			if (file_exists(WP_CONTENT_DIR . $rel_path)) {
				return content_url($rel_path);
			}
		}
	}

	$meta_img = trim((string) get_post_meta($product->get_id(), '_jvs_featured_image_url', true));
	if ($meta_img !== '' && filter_var($meta_img, FILTER_VALIDATE_URL)) {
		return $meta_img;
	}

	return function_exists('wc_placeholder_img_src') ? wc_placeholder_img_src('woocommerce_thumbnail') : '';
}

/**
 * Format product price HTML using WooCommerce's rules.
 * Distinguishes price === '0' (0 ₫) from price === '' (unset -> "Liên hệ").
 *
 * @param WC_Product $product Product instance.
 * @return string
 */
function jvs_catalog_get_price_html($product)
{
	if ($product->is_type('variable')) {
		$min_price = $product->get_variation_price('min', true);
		if ($min_price === '' || $min_price === null) {
			return '<span class="jvs-price-contact">Liên hệ</span>';
		}
		return $product->get_price_html();
	}

	$raw_price = $product->get_price();
	if ($raw_price === '' || $raw_price === null) {
		return '<span class="jvs-price-contact">Liên hệ</span>';
	}

	$html = $product->get_price_html();
	if ($html === '') {
		return wc_price((float) $raw_price);
	}

	return $html;
}

/**
 * Get stock badge label and CSS modifier independent of price.
 *
 * @param WC_Product $product Product instance.
 * @return array{label: string, class: string}
 */
function jvs_catalog_get_stock_badge($product)
{
	$status = $product->get_stock_status();

	if ($status === 'outofstock') {
		return array('label' => 'Hết hàng', 'class' => 'jvs-badge-neutral');
	}

	if ($status === 'onbackorder') {
		return array('label' => 'Đặt trước', 'class' => 'jvs-badge-warning');
	}

	return array('label' => 'Còn hàng', 'class' => 'jvs-badge-success');
}

/**
 * Pre-fill WPForms message field on /lien-he/ when navigated from a product quote CTA (?san-pham=...).
 */
add_filter('wpforms_field_properties_textarea', function ($properties, $field, $form_data) {
	if (empty($_GET['san-pham'])) {
		return $properties;
	}

	$prod_name = sanitize_text_field(wp_unslash($_GET['san-pham']));
	$model     = !empty($_GET['model']) ? sanitize_text_field(wp_unslash($_GET['model'])) : '';
	$prefill   = 'Yêu cầu báo giá sản phẩm: ' . $prod_name;
	if ($model !== '' && $model !== $prod_name) {
		$prefill .= ' (Model/SKU: ' . $model . ')';
	}

	if (empty($properties['inputs']['primary']['attr']['value'])) {
		$properties['inputs']['primary']['attr']['value'] = $prefill;
	}

	return $properties;
}, 10, 3);
