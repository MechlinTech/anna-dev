<?php
/**
 * Mobile navigation panel.
 *
 * @package Eleanor_Vance
 */

$items = ev_nav_items();
?>
<div id="mobile-nav" class="mobile-nav md:hidden absolute left-0 right-0 top-16 bg-surface shadow-lg px-margin" data-mobile-nav>
	<nav class="flex flex-col gap-space-sm py-4" aria-label="Mobile" data-mobile-links>
		<?php foreach ( $items as $item ) : ?>
			<a
				class="nav-link font-label-lg text-label-lg text-on-surface-variant px-3 py-2 rounded-lg"
				data-nav-section="<?php echo esc_attr( $item['section'] ); ?>"
				href="<?php echo esc_url( $item['url'] ); ?>"
			>
				<?php echo esc_html( $item['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</nav>
</div>
