<?php
/**
 * Footer brand column.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$footer = isset( $args['footer'] ) ? $args['footer'] : ev_footer_config();
$brand  = $footer['brand'];
$social = $footer['social'];
?>
<div class="lg:col-span-4 space-y-space-md reveal">
	<a class="font-headline-sm text-headline-sm text-on-primary block hover:text-secondary-fixed transition-colors" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php echo esc_html( $brand['name'] ); ?>
	</a>
	<p class="font-body-sm text-body-sm text-on-primary/70 max-w-sm">
		<?php echo esc_html( $brand['blurb'] ); ?>
	</p>
	<div class="flex items-center gap-space-sm pt-space-xs">
		<?php foreach ( $social as $item ) : ?>
			<a
				class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-secondary-fixed/30 text-secondary-fixed hover:bg-secondary-container hover:text-on-secondary-fixed hover:-translate-y-0.5 transition-all duration-300"
				href="<?php echo esc_url( $item['url'] ); ?>"
				aria-label="<?php echo esc_attr( $item['label'] ); ?>"
				<?php echo 0 === strpos( (string) $item['url'], 'http' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
			>
				<?php if ( 'instagram' === $item['icon'] ) : ?>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
						<rect x="3" y="3" width="18" height="18" rx="5"></rect>
						<circle cx="12" cy="12" r="4"></circle>
						<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle>
					</svg>
				<?php else : ?>
					<span class="material-symbols-outlined text-[20px]"><?php echo esc_html( $item['icon'] ); ?></span>
				<?php endif; ?>
			</a>
		<?php endforeach; ?>
	</div>
</div>
