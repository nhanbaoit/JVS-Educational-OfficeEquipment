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
 * Enqueue child theme stylesheet.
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
}
add_action('wp_enqueue_scripts', 'jvs_blocksy_child_enqueue_styles', 20);
