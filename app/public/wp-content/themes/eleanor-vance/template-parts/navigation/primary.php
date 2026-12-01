<?php
/**
 * Desktop primary navigation.
 *
 * @package Eleanor_Vance
 */

$items = ev_nav_items();
?>
<nav class="primary-nav hidden lg:flex items-center gap-0.5" aria-label="<?php echo esc_attr__( 'Primary', 'eleanor-vance' ); ?>" data-primary-nav>
	<?php foreach ( $items as $item ) : ?>
		<a
			class="nav-link"
			data-nav-section="<?php echo esc_attr( $item['section'] ); ?>"
			href="<?php echo esc_url( $item['url'] ); ?>"
		>
			<?php echo esc_html( $item['label'] ); ?>
		</a>
	<?php endforeach; ?>
</nav>
