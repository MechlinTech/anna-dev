<?php
/**
 * Navigation data — single source of truth for header links.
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
 * Contact is rendered separately as a button.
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
			'label'   => 'The Books',
			'section' => 'books-showcase',
			'url'     => home_url( '/#books-showcase' ),
		),
		array(
			'label'   => 'The World',
			'section' => 'the-realm',
			'url'     => home_url( '/#the-realm' ),
		),
		array(
			'label'   => 'Characters',
			'section' => 'characters',
			'url'     => home_url( '/#characters' ),
		),
		array(
			'label'   => 'About',
			'section' => 'about-author',
			'url'     => home_url( '/#about-author' ),
		),
		array(
			'label'   => 'Journal',
			'section' => 'journal',
			'url'     => function_exists( 'ev_journal_url' ) ? ev_journal_url() : home_url( '/journal/' ),
		),
	);
}

/**
 * Site identity used across header, footer, about, and contact.
 *
 * @return array<string,string>
 */
function ev_site_identity() {
	return array(
		'author_name'      => 'Eleanor Vance',
		'tagline'          => 'Tales of enchanted forests, ancient lore, and quiet wonder.',
		'footer_blurb'     => 'Author of atmospheric fantasy for readers who wander misty trails and keep a lantern lit for the next chapter.',
		'footer_note'      => 'Crafted with wonder for readers of enchanted forests.',
		'email'            => 'hello@eleanorvance.example',
		'instagram'        => 'https://www.instagram.com/',
		'instagram_handle' => 'eleanorvance',
		'response_time'    => 'Within 2–3 business days',
	);
}
