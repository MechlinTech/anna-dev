<?php
/**
 * Shop page — “Begin the Adventure” LOS layout with hardcover + Buy the Book.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$stories = function_exists( 'ev_default_los_story_sections' ) ? ev_default_los_story_sections() : array();
$section = null;
foreach ( $stories as $candidate ) {
	if ( isset( $candidate['uid'] ) && 'begin-adventure' === $candidate['uid'] ) {
		$section = $candidate;
		break;
	}
}

if ( ! $section ) {
	$section = array(
		'uid'          => 'begin-adventure',
		'type'         => 'feature',
		'enabled'      => 1,
		'anchor'       => 'shop',
		'look'         => 'los',
		'title'        => __( 'Begin the Adventure', 'eleanor-vance' ),
		'text'         => __( "Barr'e, the thirteen-year-old Princess of Freedom, is fearless, independent, and rebellious against anyone who tries to control her.\n\nAdopted at birth, thirteen-year-old Raven, shy, quiet, and intellectual, is unknowingly trained to become a leader.\n\nDestiny brings them together, but greater forces keep them apart.", 'eleanor-vance' ),
		'image'        => 'theme:images/book-two-lumps-hardcover.png',
		'image_alt'    => __( 'Two Lumps of Sugar hardcover book mockup', 'eleanor-vance' ),
		'image_2'      => '',
		'image_2_alt'  => '',
		'image_side'   => 'right',
		'button_label' => __( 'Buy the Book', 'eleanor-vance' ),
		'book'         => 'whispering-oak',
		'button_url'   => '',
		'price'        => '',
	);
}

// Shop page: book only (no hanging spider companion).
$section['image_2']     = '';
$section['image_2_alt'] = '';
$section['anchor']      = 'shop';

get_template_part(
	'template-parts/showcase-row',
	null,
	array(
		'section' => $section,
		'row'     => 0,
	)
);

ev_render_book_modal();
