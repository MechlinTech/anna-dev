<?php
/**
 * Desktop primary navigation.
 *
 * Uses WordPress menu location 'primary' if assigned, falling back to default theme links.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = evc_nav_items();
?>
<nav class="primary-nav hidden lg:flex items-center gap-0.5" aria-label="<?php esc_attr_e( 'Primary', 'eleanor-vance-custom' ); ?>" data-primary-nav>
	<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'evc-menu-list',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		?>
	<?php else : ?>
		<?php foreach ( $items as $item ) : ?>
			<a
				class="nav-link"
				data-nav-section="<?php echo esc_attr( $item['section'] ); ?>"
				href="<?php echo esc_url( $item['url'] ); ?>"
			>
				<?php echo esc_html( $item['label'] ); ?>
			</a>
		<?php endforeach; ?>
	<?php endif; ?>
</nav>
