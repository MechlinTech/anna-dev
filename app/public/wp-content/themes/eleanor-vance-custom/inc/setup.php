<?php
/**
 * Theme setup, supports, navigation menus, and widget areas.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set content width for embeds and images.
 */
function evc_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'evc_content_width', 1200 );
}
add_action( 'after_setup_theme', 'evc_content_width', 0 );

/**
 * Register core WordPress theme supports and navigation menus.
 */
function evc_setup() {
	load_theme_textdomain( 'eleanor-vance-custom', EVC_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'eleanor-vance-custom' ),
			'footer'  => __( 'Footer Navigation', 'eleanor-vance-custom' ),
		)
	);
}
add_action( 'after_setup_theme', 'evc_setup' );

/**
 * Register widget areas for blog sidebar and optional shop sidebar.
 */
function evc_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Primary Sidebar', 'eleanor-vance-custom' ),
			'id'            => 'evc-sidebar-primary',
			'description'   => __( 'Displayed on blog archives, single posts, and sidebar-enabled templates.', 'eleanor-vance-custom' ),
			'before_widget' => '<section id="%1$s" class="story-card is-static p-6 mb-6 widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="font-headline-sm text-headline-sm text-primary mb-3">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Shop Sidebar', 'eleanor-vance-custom' ),
			'id'            => 'evc-sidebar-shop',
			'description'   => __( 'Optional widget area for WooCommerce filters and categories.', 'eleanor-vance-custom' ),
			'before_widget' => '<section id="%1$s" class="story-card is-static p-6 mb-6 widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="font-headline-sm text-headline-sm text-primary mb-3">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'evc_widgets_init' );
