<?php
/**
 * Blocksy Child Theme functions and definitions.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Enqueue child theme stylesheets (pure CSS, scoped homepage CSS on is_front_page()).
 */
function jvs_blocksy_child_enqueue_styles()
{
	$theme_version = wp_get_theme()->get('Version');

	wp_enqueue_style(
		'blocksy-child-style',
		get_stylesheet_uri(),
		array('ct-main-styles'),
		$theme_version
	);

	if (is_front_page()) {
		wp_enqueue_style(
			'jvs-home-style',
			get_stylesheet_directory_uri() . '/assets/css/jvs-home.css',
			array('blocksy-child-style'),
			filemtime(get_stylesheet_directory() . '/assets/css/jvs-home.css')
		);
	}
}
add_action('wp_enqueue_scripts', 'jvs_blocksy_child_enqueue_styles', 20);

/**
 * About page (/gioi-thieu/): load its scoped stylesheet (.jvs-about) only on that page.
 */
function jvs_blocksy_child_enqueue_about_styles()
{
	if (!is_page('gioi-thieu')) {
		return;
	}

	wp_enqueue_style(
		'jvs-about-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-about.css',
		array('blocksy-child-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/jvs-about.css')
	);
}
add_action('wp_enqueue_scripts', 'jvs_blocksy_child_enqueue_about_styles', 25);

/**
 * Disable Blocksy default page hero/title on the front page so our Bento H1 is the sole H1.
 */
add_filter('blocksy:hero:enabled', function ($enabled) {
	if (is_front_page() || is_page('gioi-thieu')) {
		return false;
	}
	return $enabled;
});

/**
 * Extend product search to also match SKU (_sku) so searching model codes like AYX402 / A6510 works.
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
	$sku_clause = $wpdb->prepare(
		" OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} jvs_pm WHERE jvs_pm.post_id = {$wpdb->posts}.ID AND jvs_pm.meta_key = '_sku' AND jvs_pm.meta_value LIKE %s)",
		$like
	);

	if (preg_match('/^\s*AND\s*\(/', $search)) {
		$search = preg_replace('/\)\s*$/', $sku_clause . ')', $search, 1);
	}

	return $search;
}, 20, 2);

/**
 * Allow inline SVG icons in post content so Gutenberg edits preserve JVS commitment icons.
 */
add_filter('wp_kses_allowed_html', function ($tags, $context) {
	if ($context === 'post') {
		$tags['svg'] = array(
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
		);
		$tags['path'] = array('d' => true);
		$tags['rect'] = array('x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true);
		$tags['line'] = array('x1' => true, 'y1' => true, 'x2' => true, 'y2' => true);
		$tags['circle'] = array('cx' => true, 'cy' => true, 'r' => true);
	}
	return $tags;
}, 10, 2);

require_once get_stylesheet_directory() . '/inc/jvs-home-settings.php';
require_once get_stylesheet_directory() . '/inc/jvs-shortcodes.php';
if (file_exists(get_stylesheet_directory() . '/inc/jvs-patterns.php')) {
	require_once get_stylesheet_directory() . '/inc/jvs-patterns.php';
}
