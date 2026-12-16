<?php
/**
 * Footer brand column.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer   = isset( $args['footer'] ) ? $args['footer'] : evc_footer_config();
$brand    = $footer['brand'];
$initials = strtoupper( substr( (string) $brand['name'], 0, 2 ) );
?>
<div class="lg:col-span-4 reveal">
	<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<span class="brand-mark" aria-hidden="true"><?php echo esc_html( $initials ? $initials : 'EV' ); ?></span>
		<span class="brand-name"><?php echo esc_html( $brand['name'] ); ?></span>
	</a>
	<p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs mt-4">
		<?php echo esc_html( $brand['blurb'] ); ?>
	</p>
</div>
