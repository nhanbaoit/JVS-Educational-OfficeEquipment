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

	wp_enqueue_style(
		'jvs-layout-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-layout.css',
		array('blocksy-child-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/jvs-layout.css')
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
 * Product catalog (/san-pham/, category archives, product search): load scoped CSS (.jvs-catalog).
 */
function jvs_blocksy_child_enqueue_catalog_styles()
{
	if (!function_exists('jvs_is_catalog_page') || !jvs_is_catalog_page()) {
		return;
	}

	wp_enqueue_style(
		'jvs-catalog-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-catalog.css',
		array('blocksy-child-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/jvs-catalog.css')
	);
}
add_action('wp_enqueue_scripts', 'jvs_blocksy_child_enqueue_catalog_styles', 25);

/**
 * Single product page: load scoped PDP CSS (.jvs-pdp) and catalog card CSS for related products.
 */
function jvs_blocksy_child_enqueue_pdp_styles()
{
	if (!function_exists('is_product') || !is_product()) {
		return;
	}

	wp_enqueue_style(
		'jvs-catalog-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-catalog.css',
		array('blocksy-child-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/jvs-catalog.css')
	);

	wp_enqueue_style(
		'jvs-pdp-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-pdp.css',
		array('jvs-catalog-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/jvs-pdp.css')
	);
}
add_action('wp_enqueue_scripts', 'jvs_blocksy_child_enqueue_pdp_styles', 25);

/**
 * Disable Blocksy default page hero/title on custom-headed JVS pages so our H1 is the sole H1.
 */
add_filter('blocksy:hero:enabled', function ($enabled) {
	if (is_front_page() || is_page(array('gioi-thieu', 'giai-phap', 'du-an', 'dich-vu')) || (is_home() && !is_front_page()) || (function_exists('jvs_is_catalog_page') && jvs_is_catalog_page()) || (function_exists('is_product') && is_product())) {
		return false;
	}
	return $enabled;
});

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
require_once get_stylesheet_directory() . '/inc/jvs-content-admin.php';
require_once get_stylesheet_directory() . '/inc/jvs-customizer.php';
require_once get_stylesheet_directory() . '/inc/jvs-contact-form.php';
require_once get_stylesheet_directory() . '/inc/jvs-shortcodes.php';
require_once get_stylesheet_directory() . '/inc/jvs-catalog.php';
require_once get_stylesheet_directory() . '/inc/jvs-pdp.php';
if (file_exists(get_stylesheet_directory() . '/inc/jvs-patterns.php')) {
	require_once get_stylesheet_directory() . '/inc/jvs-patterns.php';
}

add_action('wp_enqueue_scripts', function () {
	if (is_page('lien-he')) {
		$file = '/assets/css/jvs-contact.css';
		wp_enqueue_style('jvs-contact-style', get_stylesheet_directory_uri() . $file, array('jvs-layout-style'), filemtime(get_stylesheet_directory() . $file));
		$script = '/assets/js/jvs-contact.js';
		wp_enqueue_script('jvs-contact', get_stylesheet_directory_uri() . $script, array('jquery'), filemtime(get_stylesheet_directory() . $script), true);
	}
	if (is_page(array('giai-phap', 'du-an', 'dich-vu')) || (is_home() && !is_front_page())) {
		$file = '/assets/css/jvs-inner-pages.css';
		wp_enqueue_style('jvs-inner-pages-style', get_stylesheet_directory_uri() . $file, array('jvs-layout-style'), filemtime(get_stylesheet_directory() . $file));
	}
}, 25);


// Hide the Blocksy product carousel on individual news posts.
add_filter("blocksy:trending-posts:query-args", function ($args) {
	if (is_singular("post")) {
		$args["post__in"] = array(0);
	}
	return $args;
});

/** Keep the JVS widget areas separate from the parent theme's footer areas. */
function jvs_footer_widget_areas() {
	return array('jvs-footer-1', 'jvs-footer-2', 'jvs-footer-3', 'jvs-footer-4');
}

add_action('widgets_init', function () {
	foreach (jvs_footer_widget_areas() as $index => $id) {
		register_sidebar(array(
			'id' => $id,
			'name' => sprintf('Chân trang JVS – Cột %d', $index + 1),
			'description' => 'Thêm nội dung để hiện cột. Khi cả bốn cột trống, website hiển thị chân trang mặc định.',
			'before_widget' => '<div id="%1$s" class="jvs-footer__widget widget %2$s">',
			'after_widget' => '</div>',
			'before_title' => '<h2 class="jvs-footer__heading">',
			'after_title' => '</h2>',
		));
	}
});

/** Localize WooCommerce Add to Cart button labels to Vietnamese. */
add_filter('woocommerce_product_single_add_to_cart_text', function () {
	return 'Thêm vào giỏ';
});

add_filter('woocommerce_product_add_to_cart_text', function ($text, $product) {
	if ($product && $product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock()) {
		return 'Thêm vào giỏ';
	}
	return $text;
}, 10, 2);
