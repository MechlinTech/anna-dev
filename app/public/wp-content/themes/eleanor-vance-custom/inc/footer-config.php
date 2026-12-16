<?php
/**
 * Data-driven global footer configuration.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Global footer content used across pages.
 *
 * @return array<string,mixed>
 */
function evc_footer_config() {
	$identity = evc_site_identity();
	$contact  = function_exists( 'evc_contact_url' ) ? evc_contact_url() : home_url( '/contact/' );
	$journal  = function_exists( 'evc_journal_url' ) ? evc_journal_url() : home_url( '/journal/' );

	$realm_links = array(
		array(
			'label' => __( 'About', 'eleanor-vance-custom' ),
			'url'   => home_url( '/#about-author' ),
		),
		array(
			'label' => __( 'Journal', 'eleanor-vance-custom' ),
			'url'   => $journal,
		),
		array(
			'label' => __( 'Prologue', 'eleanor-vance-custom' ),
			'url'   => home_url( '/#welcome-story' ),
		),
	);

	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			$realm_links[] = array(
				'label' => __( 'Shop', 'eleanor-vance-custom' ),
				'url'   => $shop_url,
			);
		}
	}

	return array(
		'brand'   => array(
			'name'    => $identity['author_name'],
			'tagline' => $identity['tagline'],
			'blurb'   => $identity['footer_blurb'] ?? $identity['tagline'],
		),
		'columns' => array(
			array(
				'title' => __( 'Explore', 'eleanor-vance-custom' ),
				'links' => array(
					array(
						'label' => __( 'Home', 'eleanor-vance-custom' ),
						'url'   => home_url( '/' ),
					),
					array(
						'label' => __( 'The Books', 'eleanor-vance-custom' ),
						'url'   => function_exists( 'evc_books_url' ) ? evc_books_url() : home_url( '/books/' ),
					),
					array(
						'label' => __( 'The World', 'eleanor-vance-custom' ),
						'url'   => home_url( '/#the-realm' ),
					),
					array(
						'label' => __( 'Characters', 'eleanor-vance-custom' ),
						'url'   => home_url( '/#characters' ),
					),
				),
			),
			array(
				'title' => __( 'Realm', 'eleanor-vance-custom' ),
				'links' => $realm_links,
			),
			array(
				'title' => __( 'Correspondence', 'eleanor-vance-custom' ),
				'links' => array(
					array(
						'label' => __( 'Write a letter', 'eleanor-vance-custom' ),
						'url'   => $contact,
					),
					array(
						'label' => __( 'Press', 'eleanor-vance-custom' ),
						'url'   => $contact,
					),
					array(
						'label' => __( 'Rights', 'eleanor-vance-custom' ),
						'url'   => $contact,
					),
				),
			),
		),
		'social'  => array(
			array(
				'label' => __( 'Email', 'eleanor-vance-custom' ),
				'icon'  => 'mail',
				'url'   => 'mailto:' . $identity['email'],
			),
			array(
				'label' => __( 'Instagram', 'eleanor-vance-custom' ),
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
