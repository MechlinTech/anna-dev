<?php
/**
 * Data-driven global footer configuration.
 *
 * Swap branding, links, and copy here — templates only render this data.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Global footer content used on every page.
 *
 * @return array<string,mixed>
 */
function ev_footer_config() {
	$identity = ev_site_identity();
	$contact  = function_exists( 'ev_contact_url' ) ? ev_contact_url() : home_url( '/contact/' );
	$journal  = function_exists( 'ev_journal_url' ) ? ev_journal_url() : home_url( '/journal/' );

	return array(
		'brand'   => array(
			'name'    => $identity['author_name'],
			'tagline' => $identity['tagline'],
			'blurb'   => $identity['footer_blurb'] ?? $identity['tagline'],
		),
		'columns' => array(
			array(
				'title' => 'Explore',
				'links' => array(
					array(
						'label' => 'Home',
						'url'   => home_url( '/' ),
					),
					array(
						'label' => 'The Books',
						'url'   => home_url( '/#books-showcase' ),
					),
					array(
						'label' => 'The World',
						'url'   => home_url( '/#the-realm' ),
					),
					array(
						'label' => 'Characters',
						'url'   => home_url( '/#characters' ),
					),
				),
			),
			array(
				'title' => 'Realm',
				'links' => array(
					array(
						'label' => 'About',
						'url'   => home_url( '/#about-author' ),
					),
					array(
						'label' => 'Journal',
						'url'   => $journal,
					),
					array(
						'label' => 'Prologue',
						'url'   => home_url( '/#welcome-story' ),
					),
				),
			),
			array(
				'title' => 'Correspondence',
				'links' => array(
					array(
						'label' => 'Write a letter',
						'url'   => $contact,
					),
					array(
						'label' => 'Press',
						'url'   => $contact,
					),
					array(
						'label' => 'Rights',
						'url'   => $contact,
					),
				),
			),
		),
		'social'  => array(
			array(
				'label' => 'Email',
				'icon'  => 'mail',
				'url'   => 'mailto:' . $identity['email'],
			),
			array(
				'label' => 'Instagram',
				'icon'  => 'instagram',
				'url'   => $identity['instagram'],
			),
		),
		'bottom'  => array(
			'copyright' => sprintf(
				'© %1$s %2$s. All rights reserved.',
				gmdate( 'Y' ),
				$identity['author_name']
			),
			'note'      => $identity['footer_note'] ?? '',
		),
	);
}
