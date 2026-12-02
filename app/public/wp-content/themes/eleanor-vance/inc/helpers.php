<?php
/**
 * Shared helper functions.
 *
 * @package Eleanor_Vance
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve a theme image URL, falling back to a remote URL if missing.
 *
 * @param string $file   File name inside assets/images.
 * @param string $remote Fallback remote image URL.
 * @return string
 */
function ev_img( $file, $remote = '' ) {
	$path = EV_THEME_DIR . '/assets/images/' . ltrim( $file, '/' );

	if ( file_exists( $path ) && filesize( $path ) > 1000 ) {
		return EV_THEME_URI . '/assets/images/' . ltrim( $file, '/' );
	}

	return $remote;
}

/**
 * Resolve a theme video URL when the file is present.
 *
 * @param string $file File name inside assets/video.
 * @return string
 */
function ev_video( $file ) {
	$path = EV_THEME_DIR . '/assets/video/' . ltrim( $file, '/' );

	if ( file_exists( $path ) && filesize( $path ) > 1000 ) {
		return EV_THEME_URI . '/assets/video/' . ltrim( $file, '/' );
	}

	return '';
}

/**
 * Load a template part with an explicit args array.
 *
 * @param string               $slug Template slug under template-parts.
 * @param string               $name Optional name.
 * @param array<string,mixed>  $args Variables for the template.
 */
function ev_get_template( $slug, $name = null, $args = array() ) {
	get_template_part( 'template-parts/' . $slug, $name, $args );
}
