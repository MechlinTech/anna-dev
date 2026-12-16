<?php
/**
 * Home 2 ribbon navigation and shared SVG symbols.
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ev_home2 = ev_home2_content();
?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
	<symbol id="fc" viewBox="0 0 60 60" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
		<path d="M3 58V22C3 11 11 3 22 3h36"/><path d="M11 58V30c0-10 9-19 19-19h28" opacity=".6"/>
		<path d="M21 21c-9 0-9 11 0 11s9-9 2-13"/><path d="M33 8c5 6 2 12-4 12M8 33c6 5 12 2 12-4"/><circle cx="21" cy="21" r="1.6" fill="currentColor"/>
	</symbol>
	<symbol id="vn" viewBox="0 0 360 30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
		<path d="M10 15h130c10 0 14-10 24-10s8 14-2 14-6-9 2-9M350 15H220c-10 0-14-10-24-10s-8 14 2 14 6-9-2-9"/><path d="M180 6l6 9-6 9-6-9z" fill="currentColor"/>
	</symbol>
</svg>

<nav aria-label="<?php esc_attr_e( 'Main', 'eleanor-vance' ); ?>" id="nav">
	<button class="mb" id="mb" type="button" aria-expanded="false" aria-controls="nav">☰ Menu</button>
	<?php foreach ( $ev_home2['nav'] as $item ) : ?>
		<a href="<?php echo esc_attr( $item['href'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
	<?php endforeach; ?>
</nav>
