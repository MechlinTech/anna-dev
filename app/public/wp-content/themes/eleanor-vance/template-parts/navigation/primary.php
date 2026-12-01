<?php
/**
 * Desktop primary navigation.
 *
 * @package Eleanor_Vance
 */

$items = ev_nav_items();
?>
<nav class="primary-nav hidden md:flex items-center gap-1" aria-label="Primary" data-primary-nav>
	<?php foreach ( $items as $item ) : ?>
		<a
			class="nav-link font-label-lg text-label-lg px-3 py-1.5"
			data-nav-section="<?php echo esc_attr( $item['section'] ); ?>"
			href="<?php echo esc_url( $item['url'] ); ?>"
		>
			<?php echo esc_html( $item['label'] ); ?>
		</a>
	<?php endforeach; ?>
</nav>
