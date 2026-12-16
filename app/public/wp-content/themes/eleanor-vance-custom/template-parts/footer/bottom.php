<?php
/**
 * Footer bottom bar.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer = isset( $args['footer'] ) ? $args['footer'] : evc_footer_config();
$bottom = $footer['bottom'];
$social = isset( $footer['social'] ) ? $footer['social'] : array();
?>
<div class="footer-bottom">
	<div class="max-w-7xl mx-auto px-margin py-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
		<p class="font-body-sm text-body-sm text-on-surface-variant">
			<?php echo esc_html( $bottom['copyright'] ); ?>
		</p>
		<div class="flex items-center gap-2">
			<?php foreach ( $social as $item ) : ?>
				<a
					class="social-link"
					href="<?php echo esc_url( $item['url'] ); ?>"
					aria-label="<?php echo esc_attr( $item['label'] ); ?>"
					<?php echo 0 === strpos( (string) $item['url'], 'http' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<?php if ( 'instagram' === $item['icon'] ) : ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
							<rect x="3" y="3" width="18" height="18" rx="5"></rect>
							<circle cx="12" cy="12" r="4"></circle>
							<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle>
						</svg>
					<?php else : ?>
						<span class="material-symbols-outlined text-[18px]"><?php echo esc_html( $item['icon'] ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
