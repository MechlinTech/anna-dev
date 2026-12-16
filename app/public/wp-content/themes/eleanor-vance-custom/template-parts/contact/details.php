<?php
/**
 * Contact page side details.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact = isset( $args['contact'] ) ? $args['contact'] : evc_contact_content();
?>
<aside class="space-y-space-lg reveal">
	<div>
		<h2 class="font-headline-sm text-headline-sm text-primary mb-space-sm"><?php esc_html_e( 'Direct correspondence', 'eleanor-vance-custom' ); ?></h2>
		<p class="font-body-md text-body-md text-on-surface-variant">
			<?php esc_html_e( 'Prefer a direct note? Use the form, or reach out through the channels below.', 'eleanor-vance-custom' ); ?>
		</p>
	</div>

	<ul class="space-y-space-md">
		<?php foreach ( $contact['details'] as $detail ) : ?>
			<li class="story-card flex items-start gap-4 p-5">
				<span class="inline-flex items-center justify-center w-11 h-11 rounded-lg bg-primary-fixed text-on-primary-fixed shrink-0">
					<span class="material-symbols-outlined text-[22px]"><?php echo esc_html( $detail['icon'] ); ?></span>
				</span>
				<div class="min-w-0">
					<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary block mb-space-xs">
						<?php echo esc_html( $detail['label'] ); ?>
					</span>
					<?php if ( ! empty( $detail['url'] ) ) : ?>
						<a class="font-body-md text-body-md text-primary hover:text-secondary transition-colors break-all" href="<?php echo esc_url( $detail['url'] ); ?>" <?php echo 0 === strpos( (string) $detail['url'], 'http' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<?php echo esc_html( $detail['value'] ); ?>
						</a>
					<?php else : ?>
						<span class="font-body-md text-body-md text-on-surface"><?php echo esc_html( $detail['value'] ); ?></span>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</aside>
