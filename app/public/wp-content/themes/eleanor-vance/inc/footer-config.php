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
	$nav      = ev_nav_items();

	$explore = array();
	foreach ( $nav as $item ) {
		$explore[] = array(
			'label' => $item['label'],
			'url'   => $item['url'],
		);
	}

	return array(
		'brand'      => array(
			'name'    => $identity['author_name'],
			'tagline' => $identity['tagline'],
			'blurb'   => $identity['footer_blurb'] ?? $identity['tagline'],
		),
		'columns'    => array(
			array(
				'title' => 'Explore',
				'links' => $explore,
			),
		),
		'social'     => array(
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
			array(
				'label' => 'Contact',
				'icon'  => 'forum',
				'url'   => ev_contact_url(),
			),
		),
		'newsletter' => array(
			'title'       => 'Letters from the Realm',
			'text'        => 'Chapter excerpts, release notes, and quiet lore — delivered when the forest whispers.',
			'placeholder' => 'you@example.com',
			'button'      => 'Subscribe',
			'success'     => 'Welcome to the realm — you are on the list.',
		),
		'bottom'     => array(
			'copyright' => sprintf(
				'© %1$s %2$s. All rights reserved.',
				gmdate( 'Y' ),
				$identity['author_name']
			),
			'note'      => $identity['footer_note'] ?? 'Crafted with wonder for readers of enchanted forests.',
		),
	);
}
