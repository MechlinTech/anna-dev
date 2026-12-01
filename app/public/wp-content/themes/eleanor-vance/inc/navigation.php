<?php
/**
 * Navigation data — single source of truth for header + footer links.
 *
 * Edit menu labels/URLs here; templates only render them.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Primary site navigation items.
 *
 * @return array<int,array{label:string,section:string,url:string}>
 */
function ev_nav_items() {
	return array(
		array(
			'label'   => 'Home',
			'section' => 'home',
			'url'     => home_url( '/' ),
		),
		array(
			'label'   => 'About the Author',
			'section' => 'about-author',
			'url'     => home_url( '/#about-author' ),
		),
		array(
			'label'   => 'Books',
			'section' => 'books-showcase',
			'url'     => home_url( '/#books-showcase' ),
		),
		array(
			'label'   => 'Characters',
			'section' => 'characters',
			'url'     => home_url( '/#characters' ),
		),
		array(
			'label'   => 'Contact',
			'section' => 'contact',
			'url'     => function_exists( 'ev_contact_url' ) ? ev_contact_url() : home_url( '/contact/' ),
		),
	);
}

/**
 * Site identity used across header/footer/about/contact.
 *
 * Customize branding here for reuse across deployments of this theme.
 *
 * @return array<string,string>
 */
function ev_site_identity() {
	return array(
		'author_name'       => 'Eleanor Vance',
		'tagline'           => 'Tales of enchanted forests, ancient lore, and quiet wonder.',
		'footer_blurb'      => 'Author of atmospheric fantasy for readers who wander misty trails and keep lanterns lit for the next chapter.',
		'footer_note'       => 'Crafted with wonder for readers of enchanted forests.',
		'email'             => 'hello@eleanorvance.example',
		'instagram'         => 'https://www.instagram.com/',
		'instagram_handle'  => 'eleanorvance',
		'response_time'     => 'Within 2–3 business days',
	);
}
