<?php
/**
 * JVS Homepage Gutenberg Dynamic Blocks.
 *
 * Registers 8 modular dynamic blocks in the "JVS - Trang chủ" category so
 * admins can reorder, toggle, or customize homepage sections directly inside
 * WP Admin -> Pages -> Trang chủ with live ServerSideRender previews.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Add dedicated "JVS - Trang chủ" category to Gutenberg Block Inserter.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
add_filter('block_categories_all', function ($categories) {
	return array_merge(
		array(
			array(
				'slug'  => 'jvs-home',
				'title' => 'JVS - Trang chủ',
				'icon'  => 'admin-home',
			),
		),
		$categories
	);
});

/**
 * Render callback for jvs/home-hero.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_home_block_hero($atts = array())
{
	ob_start();
	get_template_part('template-parts/home/hero-bento', null, is_array($atts) ? $atts : array());
	return (string) ob_get_clean();
}

/**
 * Render callback for jvs/home-solutions.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_home_block_solutions($atts = array())
{
	ob_start();
	get_template_part('template-parts/home/solutions', null, is_array($atts) ? $atts : array());
	return (string) ob_get_clean();
}

/**
 * Render callback for jvs/home-cta-banner.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_home_block_cta_banner($atts = array())
{
	ob_start();
	get_template_part('template-parts/home/cta-banner', null, is_array($atts) ? $atts : array());
	return (string) ob_get_clean();
}

/**
 * Register all 8 JVS Homepage components as Gutenberg Dynamic Blocks.
 */
function jvs_register_home_dynamic_blocks()
{
	if (!function_exists('register_block_type')) {
		return;
	}

	$js_path  = get_stylesheet_directory() . '/assets/js/jvs-home-blocks.js';
	$css_path = get_stylesheet_directory() . '/assets/css/jvs-home.css';

	wp_register_script(
		'jvs-home-blocks-editor',
		get_stylesheet_directory_uri() . '/assets/js/jvs-home-blocks.js',
		array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render'),
		file_exists($js_path) ? (string) filemtime($js_path) : '1.0',
		true
	);

	$cat_options = array(
		array('label' => '— Tất cả chuyên mục —', 'value' => ''),
	);
	$wp_cats = get_categories(array(
		'taxonomy'   => 'category',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	));
	if (!is_wp_error($wp_cats)) {
		foreach ($wp_cats as $cat) {
			$cat_options[] = array(
				'label' => $cat->name . ' (' . $cat->count . ')',
				'value' => $cat->slug,
			);
		}
	}

	wp_localize_script('jvs-home-blocks-editor', 'jvsHomeEditorData', array(
		'categories' => $cat_options,
	));

	wp_register_style(
		'jvs-home-blocks-editor-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-home.css',
		array(),
		file_exists($css_path) ? (string) filemtime($css_path) : '1.0'
	);

	$blocks = array(
		'jvs/home-hero' => array(
			'render_callback' => 'jvs_home_block_hero',
			'attributes'      => array(
				'title'    => array('type' => 'string', 'default' => ''),
				'desc'     => array('type' => 'string', 'default' => ''),
				'btn_text' => array('type' => 'string', 'default' => ''),
				'btn_url'  => array('type' => 'string', 'default' => ''),
				'image'    => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/home-categories' => array(
			'render_callback' => 'jvs_shortcode_home_categories',
			'attributes'      => array(
				'title' => array('type' => 'string', 'default' => ''),
				'count' => array('type' => 'number', 'default' => 10),
			),
		),
		'jvs/home-products' => array(
			'render_callback' => 'jvs_shortcode_home_products',
			'attributes'      => array(
				'title' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/home-solutions' => array(
			'render_callback' => 'jvs_home_block_solutions',
			'attributes'      => array(
				'heading'   => array('type' => 'string', 'default' => ''),
				'more_text' => array('type' => 'string', 'default' => 'Xem tất cả giải pháp'),
				'more_url'  => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/home-projects' => array(
			'render_callback' => 'jvs_shortcode_home_projects',
			'attributes'      => array(
				'title' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/home-news' => array(
			'render_callback' => 'jvs_shortcode_home_news',
			'attributes'      => array(
				'title'    => array('type' => 'string', 'default' => ''),
				'count'    => array('type' => 'number', 'default' => 3),
				'category' => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/home-brands' => array(
			'render_callback' => 'jvs_shortcode_home_brands',
			'attributes'      => array(
				'title' => array('type' => 'string', 'default' => ''),
				'align' => array('type' => 'string', 'default' => 'center'),
			),
		),
		'jvs/home-cta-banner' => array(
			'render_callback' => 'jvs_home_block_cta_banner',
			'attributes'      => array(
				'title'        => array('type' => 'string', 'default' => ''),
				'desc'         => array('type' => 'string', 'default' => ''),
				'btn_text'     => array('type' => 'string', 'default' => ''),
				'btn_url'      => array('type' => 'string', 'default' => ''),
				'show_hotline' => array('type' => 'boolean', 'default' => true),
			),
		),
	);

	foreach ($blocks as $block_name => $config) {
		register_block_type($block_name, array(
			'api_version'     => 2,
			'editor_script'   => 'jvs-home-blocks-editor',
			'editor_style'    => 'jvs-home-blocks-editor-style',
			'render_callback' => $config['render_callback'],
			'attributes'      => $config['attributes'],
		));
	}
}
add_action('init', 'jvs_register_home_dynamic_blocks');

/**
 * Enqueue homepage block editor script and stylesheet inside Gutenberg.
 */
add_action('enqueue_block_editor_assets', function () {
	wp_enqueue_script('jvs-home-blocks-editor');
	wp_enqueue_style('jvs-home-blocks-editor-style');
});
