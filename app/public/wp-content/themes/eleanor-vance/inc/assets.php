<?php
/**
 * Styles and scripts.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue theme assets.
 */
function ev_assets() {
	$theme_css = EV_THEME_DIR . '/assets/css/theme.css';
	$theme_ver = file_exists( $theme_css ) ? (string) filemtime( $theme_css ) : EV_THEME_VERSION;
	$site_js   = EV_THEME_DIR . '/assets/js/site.js';
	$site_ver  = file_exists( $site_js ) ? (string) filemtime( $site_js ) : EV_THEME_VERSION;

	wp_enqueue_style(
		'eleanor-vance-theme',
		EV_THEME_URI . '/assets/css/theme.css',
		array(),
		$theme_ver
	);

	wp_enqueue_style(
		'eleanor-vance',
		get_stylesheet_uri(),
		array( 'eleanor-vance-theme' ),
		EV_THEME_VERSION
	);

	wp_enqueue_script(
		'eleanor-vance-site',
		EV_THEME_URI . '/assets/js/site.js',
		array(),
		$site_ver,
		true
	);

	wp_localize_script(
		'eleanor-vance-site',
		'evTheme',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'ev_forms' ),
			'isHome'    => is_front_page(),
			'isContact' => is_page( 'contact' ),
			'isJournal' => is_page( 'journal' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ev_assets' );

/**
 * Keep page-builder styles from overriding the homepage.
 */
function ev_dequeue_builder_styles() {
	if ( ! is_front_page() ) {
		return;
	}

	global $wp_styles;
	if ( ! ( $wp_styles instanceof WP_Styles ) ) {
		return;
	}

	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( false !== strpos( $handle, 'elementor' ) || false !== strpos( $handle, 'hello-elementor' ) ) {
			wp_dequeue_style( $handle );
		}
	}
}
add_action( 'wp_print_styles', 'ev_dequeue_builder_styles', 100 );
