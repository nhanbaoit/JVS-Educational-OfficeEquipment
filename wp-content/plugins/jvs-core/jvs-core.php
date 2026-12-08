<?php
/**
 * Plugin Name: JVS Core Backend
 * Description: Backend nghiệp vụ B2B cho website JVS (Giải pháp, Dự án, Dịch vụ, Thương hiệu, WooCommerce Catalog Mode, Yêu cầu báo giá và Cấu hình công ty).
 * Version: 1.0.0
 * Author: JVS Team
 * Text Domain: jvs-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JVS_CORE_VERSION', '1.0.0' );
define( 'JVS_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'JVS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once JVS_CORE_PATH . 'includes/settings.php';
require_once JVS_CORE_PATH . 'includes/post-types.php';
require_once JVS_CORE_PATH . 'includes/woocommerce-catalog.php';
require_once JVS_CORE_PATH . 'includes/quote-handler.php';
require_once JVS_CORE_PATH . 'includes/sections.php';
require_once JVS_CORE_PATH . 'includes/elementor-widgets.php';
require_once JVS_CORE_PATH . 'includes/seeder.php';
require_once JVS_CORE_PATH . 'includes/importer-jvsvn.php';

/**
 * Enqueue JVS frontend stylesheet.
 */
function jvs_core_enqueue_assets() {
	wp_enqueue_style( 'jvs-google-fonts', 'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'jvs-material-symbols', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block', array(), null );
	$css_file = JVS_CORE_PATH . 'assets/css/jvs-style.css';
	$version  = file_exists( $css_file ) ? filemtime( $css_file ) : JVS_CORE_VERSION;
	wp_enqueue_style( 'jvs-core-style', JVS_CORE_URL . 'assets/css/jvs-style.css', array(), $version );
}
add_action( 'wp_enqueue_scripts', 'jvs_core_enqueue_assets', 99 );

/**
 * Polyfill crypto.randomUUID on non-HTTPS local domains (e.g. http://wordpress.local).
 */
function jvs_crypto_uuid_polyfill() {
	?>
	<script>
	if (typeof crypto !== 'undefined' && typeof crypto.randomUUID !== 'function') {
		crypto.randomUUID = function() {
			return '10000000-1000-4000-8000-100000000000'.replace(/[018]/g, function(c) {
				return (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16);
			});
		};
	}
	</script>
	<?php
}
add_action( 'wp_head', 'jvs_crypto_uuid_polyfill', 1 );
add_action( 'admin_head', 'jvs_crypto_uuid_polyfill', 1 );

/**
 * Flush rewrite rules and seed initial JVS data on plugin activation.
 */
function jvs_core_activate() {
	jvs_register_post_types_and_taxonomies();
	flush_rewrite_rules();
	jvs_seed_initial_data();
}
register_activation_hook( __FILE__, 'jvs_core_activate' );

/**
 * Flush rewrite rules on plugin deactivation.
 */
function jvs_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'jvs_core_deactivate' );
