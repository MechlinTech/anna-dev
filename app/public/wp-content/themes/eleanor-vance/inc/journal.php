<?php
/**
 * Journal page content and permalink.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Permalink for the Journal page.
 *
 * @return string
 */
function ev_journal_url() {
	$page_id = (int) get_option( 'ev_journal_page_id', 0 );
	if ( $page_id ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}

	$page = get_page_by_path( 'journal' );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/journal/' );
}

/**
 * Create the Journal page once if it does not exist.
 */
function ev_ensure_journal_page() {
	$page_id = (int) get_option( 'ev_journal_page_id', 0 );
	if ( $page_id ) {
		$page = get_post( $page_id );
		if ( $page instanceof WP_Post && 'trash' !== $page->post_status ) {
			return;
		}
	}

	$existing = get_page_by_path( 'journal' );
	if ( $existing instanceof WP_Post ) {
		update_option( 'ev_journal_page_id', (int) $existing->ID );
		return;
	}

	$created = wp_insert_post(
		array(
			'post_title'   => 'Journal',
			'post_name'    => 'journal',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
			'post_author'  => 1,
		),
		true
	);

	if ( ! is_wp_error( $created ) && $created ) {
		update_option( 'ev_journal_page_id', (int) $created );
	}
}
add_action( 'after_switch_theme', 'ev_ensure_journal_page' );
add_action( 'init', 'ev_ensure_journal_page', 20 );

/**
 * Short letters shown on the Journal page.
 *
 * @return array<int,array<string,string>>
 */
function ev_journal_letters() {
	return array(
		array(
			'date'  => 'Late autumn',
			'title' => 'A season of ink',
			'text'  => 'The conservatory kept its frost a little longer this year. I spent the evenings copying an old star chart and leaving a wider margin, in case a path appears that the first cartographer missed.',
		),
		array(
			'date'  => 'After rain',
			'title' => 'On drawing maps at dusk',
			'text'  => 'Mira’s habit is worth borrowing: never close a map until the ink has listened. Trails that were absent at noon sometimes arrive with the damp, thin as a thread and just as sure.',
		),
		array(
			'date'  => 'Beneath the lake',
			'title' => 'What the bells kept',
			'text'  => 'A note on the pact under Silvermere. The bells do not ring for spectacle. They ring when a promise made in the wood is about to be forgotten, and someone still needs to hear it.',
		),
	);
}
