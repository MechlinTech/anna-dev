<?php
/**
 * Banner section: constrained full-width image for the Characters page top.
 *
 * @package Eleanor_Vance_Chronicles
 *
 * @var array $args {
 *     @type array $section Section data (see ev_section_types()).
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s   = isset( $args['section'] ) ? $args['section'] : array();
$url = $s ? ev_section_image( $s, 'image' ) : '';
if ( ! $url ) {
	return;
}

if ( ! empty( $s['image'] ) && 0 === strpos( (string) $s['image'], 'theme:' ) ) {
	$path = function_exists( 'ev_theme_token_path' ) ? ev_theme_token_path( $s['image'] ) : '';
	if ( $path && file_exists( $path ) ) {
		$url = add_query_arg( 'ver', (string) filemtime( $path ), $url );
	}
}

$dims   = ! empty( $s['image_id'] ) ? wp_get_attachment_metadata( (int) $s['image_id'] ) : array();
$width  = ! empty( $dims['width'] ) ? (int) $dims['width'] : 0;
$height = ! empty( $dims['height'] ) ? (int) $dims['height'] : 0;
if ( ! $width ) {
	$token = isset( $s['image'] ) ? (string) $s['image'] : '';
	if ( false !== strpos( $token, 'company-hall.jpg' ) || false !== strpos( $token, 'characters-classroom.jpg' ) ) {
		$path = function_exists( 'ev_theme_token_path' ) ? ev_theme_token_path( $token ) : '';
		if ( $path && file_exists( $path ) ) {
			$size = @getimagesize( $path );
			if ( is_array( $size ) ) {
				$width  = (int) $size[0];
				$height = (int) $size[1];
			}
		}
		if ( ! $width ) {
			$width  = 1376;
			$height = 768;
		}
	}
}
?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="ev-characters-hero">
	<div class="ev-characters-hero__frame">
		<img
			class="ev-characters-hero__img"
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( $s['image_alt'] ); ?>"
			<?php echo $width && $height ? 'width="' . (int) $width . '" height="' . (int) $height . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- cast to int. ?>
			fetchpriority="high"
			decoding="async"
		/>
	</div>
</section>
