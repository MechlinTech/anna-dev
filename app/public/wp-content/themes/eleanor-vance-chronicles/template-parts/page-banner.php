<?php
/**
 * Banner section: one full-width image shown whole and uncropped.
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

$dims   = ! empty( $s['image_id'] ) ? wp_get_attachment_metadata( (int) $s['image_id'] ) : array();
$width  = ! empty( $dims['width'] ) ? (int) $dims['width'] : 0;
$height = ! empty( $dims['height'] ) ? (int) $dims['height'] : 0;
if ( ! $width && 'theme:images/company-hall.jpg' === $s['image'] ) {
	$width  = 1024;
	$height = 658;
}
?>
<section<?php echo ev_section_id_attr( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?> class="ev-characters-hero w-full bg-[#14130e]">
	<img
		class="ev-characters-hero__img block w-full h-auto mx-auto"
		src="<?php echo esc_url( $url ); ?>"
		alt="<?php echo esc_attr( $s['image_alt'] ); ?>"
		<?php echo $width && $height ? 'width="' . (int) $width . '" height="' . (int) $height . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- cast to int. ?>
		fetchpriority="high"
	/>
</section>