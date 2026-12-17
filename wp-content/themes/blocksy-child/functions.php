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
		filemtime(get_stylesheet_directory() . '/style.css')
	);

	wp_enqueue_style(
		'jvs-layout-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-layout.css',
		array('blocksy-child-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/jvs-layout.css')
	);

	wp_enqueue_style(
		'jvs-scroll-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-scroll.css',
		array('jvs-layout-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/jvs-scroll.css')
	);

	wp_enqueue_script(
		'jvs-scroll-script',
		get_stylesheet_directory_uri() . '/assets/js/jvs-scroll.js',
		array(),
		filemtime(get_stylesheet_directory() . '/assets/js/jvs-scroll.js'),
		true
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
	if (!is_page(array('gioi-thieu', 'gioi-thieu-jvs'))) {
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
	if (is_front_page() || is_page(array('gioi-thieu', 'giai-phap', 'du-an', 'tin-tuc')) || (is_home() && !is_front_page()) || is_singular('jvs_project') || (function_exists('jvs_is_catalog_page') && jvs_is_catalog_page()) || (function_exists('is_product') && is_product())) {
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
require_once get_stylesheet_directory() . '/inc/jvs-footer-customizer.php';
require_once get_stylesheet_directory() . '/inc/jvs-contact-form.php';
require_once get_stylesheet_directory() . '/inc/jvs-shortcodes.php';
require_once get_stylesheet_directory() . '/inc/jvs-home-blocks.php';
require_once get_stylesheet_directory() . '/inc/jvs-page-blocks.php';
require_once get_stylesheet_directory() . '/inc/jvs-about-contact-blocks.php';
require_once get_stylesheet_directory() . '/inc/jvs-catalog.php';
require_once get_stylesheet_directory() . '/inc/jvs-pdp.php';
require_once get_stylesheet_directory() . '/inc/jvs-projects.php';
require_once get_stylesheet_directory() . '/inc/jvs-news.php';
if (file_exists(get_stylesheet_directory() . '/inc/jvs-patterns.php')) {
	require_once get_stylesheet_directory() . '/inc/jvs-patterns.php';
}

add_action('wp_enqueue_scripts', function () {
	if (is_page(array('lien-he', 'yeu-cau-bao-gia'))) {
		$file = '/assets/css/jvs-contact.css';
		wp_enqueue_style('jvs-contact-style', get_stylesheet_directory_uri() . $file, array('jvs-layout-style'), filemtime(get_stylesheet_directory() . $file));
		$script = '/assets/js/jvs-contact.js';
		wp_enqueue_script('jvs-contact', get_stylesheet_directory_uri() . $script, array('jquery'), filemtime(get_stylesheet_directory() . $script), true);
	}
	if (is_page(array('giai-phap', 'du-an')) || is_singular('jvs_project')) {
		$file = '/assets/css/jvs-inner-pages.css';
		wp_enqueue_style('jvs-inner-pages-style', get_stylesheet_directory_uri() . $file, array('jvs-layout-style'), filemtime(get_stylesheet_directory() . $file));
	}
	if ((is_home() && !is_front_page()) || is_page('tin-tuc') || is_category() || is_tag()) {
		$file = '/assets/css/jvs-news.css';
		wp_enqueue_style('jvs-news-style', get_stylesheet_directory_uri() . $file, array('jvs-layout-style'), filemtime(get_stylesheet_directory() . $file));
	}
}, 25);
