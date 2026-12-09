<?php
/**
 * Plugin Name: Disable WordPress Update Notices
 * Description: Prevents core, plugin, and theme update checks and hides admin update nag banners.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Hide core update nag banner ("WordPress X.Y is available!").
add_action( 'admin_menu', function () {
	remove_action( 'admin_notices', 'update_nag', 3 );
	remove_action( 'network_admin_notices', 'update_nag', 3 );
	remove_action( 'admin_notices', 'maintenance_nag', 10 );
} );

// Short-circuit update transient checks for core, plugins, and themes.
$disable_update_transient = function () {
	global $wp_version;
	return (object) array(
		'last_checked'    => time(),
		'version_checked' => $wp_version,
		'updates'         => array(),
	);
};

add_filter( 'pre_site_transient_update_core', $disable_update_transient );
add_filter( 'pre_site_transient_update_plugins', $disable_update_transient );
add_filter( 'pre_site_transient_update_themes', $disable_update_transient );
