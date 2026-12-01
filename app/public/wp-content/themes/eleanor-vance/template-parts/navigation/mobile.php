<?php
/**
 * Mobile navigation panel.
 *
 * @package Eleanor_Vance
 */

$items   = ev_nav_items();
$contact = function_exists( 'ev_contact_url' ) ? ev_contact_url() : home_url( '/contact/' );
?>
<div id="mobile-nav" class="mobile-nav lg:hidden absolute left-0 right-0 top-full bg-surface shadow-lg border-b border-outline-variant/40 px-margin" data-mobile-nav>
	<nav class="flex flex-col gap-1 py-4" aria-label="<?php echo esc_attr__( 'Mobile', 'eleanor-vance' ); ?>" data-mobile-links>
		<?php foreach ( $items as $item ) : ?>
			<a
				class="nav-link"
				data-nav-section="<?php echo esc_attr( $item['section'] ); ?>"
				href="<?php echo esc_url( $item['url'] ); ?>"
			>
				<?php echo esc_html( $item['label'] ); ?>
			</a>
		<?php endforeach; ?>
		<a class="btn btn-gold w-full mt-3" href="<?php echo esc_url( $contact ); ?>">
			<?php echo esc_html__( 'Contact', 'eleanor-vance' ); ?>
		</a>
	</nav>
</div>
