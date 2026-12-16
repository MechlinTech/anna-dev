<?php
/**
 * Books page permalink helper and automatic page creation.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Permalink for the Books page.
 *
 * @return string
 */
function evc_books_url() {
	$page_id = (int) get_option( 'evc_books_page_id', 0 );
	if ( $page_id ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}

	$page = get_page_by_path( 'books' );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/books/' );
}

/**
 * Make sure a published Books page exists so the menu item always has a destination.
 *
 * Runs on theme activation and on init (cheap once the page ID is stored), so the
 * page also appears when the theme is uploaded to a site where it is already active.
 */
function evc_ensure_books_page() {
	$page_id = (int) get_option( 'evc_books_page_id', 0 );
	if ( $page_id ) {
		$page = get_post( $page_id );
		if ( $page instanceof WP_Post && 'page' === $page->post_type && 'publish' === $page->post_status ) {
			return;
		}
	}

	$existing = get_page_by_path( 'books' );
	if ( $existing instanceof WP_Post && 'publish' === $existing->post_status ) {
		update_option( 'evc_books_page_id', (int) $existing->ID );
		return;
	}

	$created = wp_insert_post(
		array(
			'post_title'   => __( 'Books', 'eleanor-vance-custom' ),
			'post_name'    => 'books',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
			'post_author'  => 1,
		),
		true
	);

	if ( ! is_wp_error( $created ) && $created ) {
		update_option( 'evc_books_page_id', (int) $created );
		flush_rewrite_rules( false );
	}
}
add_action( 'after_switch_theme', 'evc_ensure_books_page' );
add_action( 'init', 'evc_ensure_books_page', 20 );
