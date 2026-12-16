<?php
/**
 * Primary sidebar template.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'evc-sidebar-primary' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'eleanor-vance-custom' ); ?>">
	<?php dynamic_sidebar( 'evc-sidebar-primary' ); ?>
</aside>
