<?php
/**
 * Navigation data and site identity defaults.
 *
 * Used as a clean fallback when no WordPress Menu is assigned to the Primary location.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default primary navigation items.
 *
 * @return array<int,array{label:string,section:string,url:string}>
 */
function evc_nav_items() {
	$items = array(
		array(
			'label'   => __( 'Home', 'eleanor-vance-custom' ),
			'section' => 'home',
			'url'     => home_url( '/' ),
		),
		array(
			'label'   => __( 'The Books', 'eleanor-vance-custom' ),
			'section' => 'books',
			'url'     => function_exists( 'evc_books_url' ) ? evc_books_url() : home_url( '/books/' ),
		),
		array(
			'label'   => __( 'The World', 'eleanor-vance-custom' ),
			'section' => 'the-realm',
			'url'     => home_url( '/#the-realm' ),
		),
		array(
			'label'   => __( 'Characters', 'eleanor-vance-custom' ),
			'section' => 'characters',
			'url'     => home_url( '/#characters' ),
		),
		array(
			'label'   => __( 'About', 'eleanor-vance-custom' ),
			'section' => 'about-author',
			'url'     => home_url( '/#about-author' ),
		),
		array(
			'label'   => __( 'Journal', 'eleanor-vance-custom' ),
			'section' => 'journal',
			'url'     => function_exists( 'evc_journal_url' ) ? evc_journal_url() : home_url( '/journal/' ),
		),
	);

	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			$items[] = array(
				'label'   => __( 'Shop', 'eleanor-vance-custom' ),
				'section' => 'shop',
				'url'     => $shop_url,
			);
		}
	}

	return $items;
}

/**
 * Site identity defaults used across header, footer, about, and contact templates.
 *
 * @return array<string,string>
 */
function evc_site_identity() {
	$site_name = get_bloginfo( 'name' );

	return array(
		'author_name'      => $site_name ? $site_name : 'Eleanor Vance',
		'tagline'          => get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : 'Tales of enchanted forests, ancient lore, and quiet wonder.',
		'footer_blurb'     => 'Author of atmospheric fantasy for readers who wander misty trails and keep a lantern lit for the next chapter.',
		'footer_note'      => 'Crafted with wonder for readers of enchanted forests.',
		'email'            => sanitize_email( (string) get_option( 'admin_email' ) ) ? sanitize_email( (string) get_option( 'admin_email' ) ) : 'hello@eleanorvance.example',
		'instagram'        => 'https://www.instagram.com/',
		'instagram_handle' => 'eleanorvance',
		'response_time'    => 'Within 2–3 business days',
	);
}
