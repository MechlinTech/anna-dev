<?php
/**
 * Eleanor Vance theme bootstrap.
 *
 * Keep this file thin. Load feature files from /inc.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EV_THEME_VERSION', '1.3.0' );
define( 'EV_THEME_DIR', get_template_directory() );
define( 'EV_THEME_URI', get_template_directory_uri() );

$ev_includes = array(
	'/inc/helpers.php',
	'/inc/setup.php',
	'/inc/assets.php',
	'/inc/journal.php',
	'/inc/navigation.php',
	'/inc/content-home.php',
	'/inc/contact.php',
	'/inc/footer-config.php',
);

foreach ( $ev_includes as $ev_file ) {
	require_once EV_THEME_DIR . $ev_file;
}
