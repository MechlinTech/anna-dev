<?php
/**
 * Eleanor Vance Custom theme bootstrap.
 *
 * Loads modular theme functionality from /inc.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EVC_THEME_VERSION', '1.0.0' );
define( 'EVC_THEME_DIR', get_template_directory() );
define( 'EVC_THEME_URI', get_template_directory_uri() );

$evc_includes = array(
	'/inc/helpers.php',
	'/inc/setup.php',
	'/inc/assets.php',
	'/inc/navigation.php',
	'/inc/content-home.php',
	'/inc/content-eldenmere.php',
	'/inc/books.php',
	'/inc/journal.php',
	'/inc/contact.php',
	'/inc/footer-config.php',
	'/inc/woocommerce.php',
);

foreach ( $evc_includes as $evc_file ) {
	$evc_path = EVC_THEME_DIR . $evc_file;
	if ( file_exists( $evc_path ) ) {
		require_once $evc_path;
	}
}
