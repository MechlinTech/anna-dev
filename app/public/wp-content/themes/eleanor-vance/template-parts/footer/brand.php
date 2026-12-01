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
	<a class="font-headline-sm text-headline-sm text-primary block hover:text-secondary transition-colors" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php echo esc_html( $brand['name'] ); ?>
	</a>
	<p class="font-body-sm text-body-sm text-on-surface-variant max-w-sm">
		<?php echo esc_html( $brand['blurb'] ); ?>
	</p>
	<div class="flex items-center gap-space-sm pt-space-xs">
		<?php foreach ( $social as $item ) : ?>
			<a
				class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-surface text-primary hover:bg-primary-fixed hover:-translate-y-0.5 transition-all duration-300"
				href="<?php echo esc_url( $item['url'] ); ?>"
				aria-label="<?php echo esc_attr( $item['label'] ); ?>"
				<?php echo 0 === strpos( (string) $item['url'], 'http' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
			>
				<span class="material-symbols-outlined text-[20px]"><?php echo esc_html( $item['icon'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
