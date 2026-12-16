<?php
/**
 * Enqueue stylesheets, fonts, and scripts using WordPress APIs.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add preconnect resource hints for Google Fonts.
 *
 * @param array<int,string|array<string,string>> $urls          Resource URLs.
 * @param string                                 $relation_type Relation type.
 * @return array<int,string|array<string,string>>
 */
function evc_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'evc_resource_hints', 10, 2 );

/**
 * Enqueue all theme styles and scripts.
 */
function evc_enqueue_assets() {
	wp_enqueue_style(
		'evc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'evc-material-symbols',
		'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap',
		array(),
		null
	);

	$theme_css = get_theme_file_path( 'assets/css/theme.css' );
	$theme_ver = file_exists( $theme_css ) ? (string) filemtime( $theme_css ) : EVC_THEME_VERSION;

	wp_enqueue_style(
		'evc-theme-styles',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array( 'evc-google-fonts', 'evc-material-symbols' ),
		$theme_ver
	);

	wp_enqueue_style(
		'evc-style',
		get_stylesheet_uri(),
		array( 'evc-theme-styles' ),
		EVC_THEME_VERSION
	);

	if ( class_exists( 'WooCommerce' ) ) {
		$woo_css = get_theme_file_path( 'assets/css/woocommerce.css' );
		$woo_ver = file_exists( $woo_css ) ? (string) filemtime( $woo_css ) : EVC_THEME_VERSION;

		wp_enqueue_style(
			'evc-woocommerce',
			get_theme_file_uri( 'assets/css/woocommerce.css' ),
			array( 'evc-style' ),
			$woo_ver
		);
	}

	$site_js  = get_theme_file_path( 'assets/js/site.js' );
	$site_ver = file_exists( $site_js ) ? (string) filemtime( $site_js ) : EVC_THEME_VERSION;

	wp_enqueue_script(
		'evc-site-script',
		get_theme_file_uri( 'assets/js/site.js' ),
		array(),
		$site_ver,
		true
	);

	wp_localize_script(
		'evc-site-script',
		'evcTheme',
		array(
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'evc_forms' ),
			'isHome'    => is_front_page(),
			'isContact' => is_page( 'contact' ),
			'isJournal' => is_page( 'journal' ),
			'isBooks'   => is_page( 'books' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'evc_enqueue_assets' );

/**
 * Enqueue the Eldenmere front page styles, fonts and script (front page only).
 */
function evc_enqueue_eldenmere_home() {
	if ( ! is_front_page() ) {
		return;
	}

	wp_enqueue_style(
		'evc-eldenmere-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=IM+Fell+English:ital@0;1&family=Cinzel:wght@500&display=swap',
		array(),
		null
	);

	$home_css = get_theme_file_path( 'assets/css/home-eldenmere.css' );
	$home_ver = file_exists( $home_css ) ? (string) filemtime( $home_css ) : EVC_THEME_VERSION;

	wp_enqueue_style(
		'evc-home-eldenmere',
		get_theme_file_uri( 'assets/css/home-eldenmere.css' ),
		array( 'evc-style', 'evc-eldenmere-fonts' ),
		$home_ver
	);

	$home_js  = get_theme_file_path( 'assets/js/home-eldenmere.js' );
	$home_jsv = file_exists( $home_js ) ? (string) filemtime( $home_js ) : EVC_THEME_VERSION;

	wp_enqueue_script(
		'evc-home-eldenmere',
		get_theme_file_uri( 'assets/js/home-eldenmere.js' ),
		array( 'evc-site-script' ),
		$home_jsv,
		true
	);

	$content = evc_eldenmere_content();

	wp_localize_script(
		'evc-home-eldenmere',
		'evcEldenmere',
		array(
			'books' => $content['chronicles']['books'],
		)
	);
}
add_action( 'wp_enqueue_scripts', 'evc_enqueue_eldenmere_home', 20 );
