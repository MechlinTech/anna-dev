<?php
/**
 * Shared helper functions.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve a local theme image URL using WordPress theme URI functions.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function evc_img( $file ) {
	$relative = 'assets/images/' . ltrim( (string) $file, '/' );
	$path     = get_theme_file_path( $relative );

	if ( file_exists( $path ) && filesize( $path ) > 0 ) {
		return get_theme_file_uri( $relative );
	}

	return '';
}

/**
 * Resolve a local theme video URL when the file is present.
 *
 * @param string $file File name inside assets/video.
 * @return string
 */
function evc_video( $file ) {
	$relative = 'assets/video/' . ltrim( (string) $file, '/' );
	$path     = get_theme_file_path( $relative );

	if ( file_exists( $path ) && filesize( $path ) > 0 ) {
		return get_theme_file_uri( $relative );
	}

	return '';
}

/**
 * Load a template part with an explicit args array.
 *
 * @param string              $slug Template slug under template-parts.
 * @param string|null         $name Optional template name.
 * @param array<string,mixed> $args Variables passed to the template.
 */
function evc_get_template( $slug, $name = null, $args = array() ) {
	get_template_part( 'template-parts/' . ltrim( $slug, '/' ), $name, $args );
}
