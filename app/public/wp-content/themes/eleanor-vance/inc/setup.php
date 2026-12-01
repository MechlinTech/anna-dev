<?php
/**
 * Theme supports and WordPress hooks.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports.
 */
function ev_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'eleanor-vance' ),
			'footer'  => __( 'Footer Navigation', 'eleanor-vance' ),
		)
	);
}
add_action( 'after_setup_theme', 'ev_setup' );

/**
 * Front page document title.
 *
 * @param string $title Document title.
 * @return string
 */
function ev_document_title( $title ) {
	if ( is_front_page() ) {
		$site = ev_site_identity();
		return $site['author_name'];
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'ev_document_title' );

/**
 * Always use this theme's front-page template on the homepage.
 *
 * @param string $template Located template path.
 * @return string
 */
function ev_force_front_page( $template ) {
	if ( ! is_front_page() ) {
		return $template;
	}

	$front = EV_THEME_DIR . '/front-page.php';
	return file_exists( $front ) ? $front : $template;
}
add_filter( 'template_include', 'ev_force_front_page', 999 );
