<?php
/**
 * Mobile navigation panel.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items   = evc_nav_items();
$contact = function_exists( 'evc_contact_url' ) ? evc_contact_url() : home_url( '/contact/' );
?>
<div id="mobile-nav" class="mobile-nav lg:hidden absolute left-0 right-0 top-full bg-surface shadow-lg border-b border-outline-variant/40 px-margin" data-mobile-nav>
	<nav class="flex flex-col gap-1 py-4" aria-label="<?php esc_attr_e( 'Mobile', 'eleanor-vance-custom' ); ?>" data-mobile-links>
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'evc-mobile-menu-list',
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
		<a class="btn btn-gold w-full mt-3" href="<?php echo esc_url( $contact ); ?>">
			<?php esc_html_e( 'Contact', 'eleanor-vance-custom' ); ?>
		</a>
	</nav>
</div>
