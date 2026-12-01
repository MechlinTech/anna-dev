<?php
/**
 * Mobile navigation panel.
 *
 * @package Eleanor_Vance
 */

$items = ev_nav_items();
?>
<div id="mobile-nav" class="mobile-nav md:hidden absolute left-0 right-0 top-16 bg-surface/95 backdrop-blur-xl shadow-2xl border-b border-outline-variant/40 px-margin" data-mobile-nav>
	<nav class="flex flex-col gap-1 py-5" aria-label="Mobile" data-mobile-links>
		<?php foreach ( $items as $item ) : ?>
			<a
				class="nav-link font-headline-sm text-headline-sm text-primary px-3 py-3 rounded-xl border border-transparent hover:border-outline-variant/50 hover:bg-surface-container-low"
				data-nav-section="<?php echo esc_attr( $item['section'] ); ?>"
				href="<?php echo esc_url( $item['url'] ); ?>"
			>
				<?php echo esc_html( $item['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</nav>
</div>
