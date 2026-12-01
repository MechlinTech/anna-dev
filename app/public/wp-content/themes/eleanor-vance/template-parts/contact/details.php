<?php
/**
 * Contact page side details.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$contact = isset( $args['contact'] ) ? $args['contact'] : ev_contact_content();
?>
<aside class="space-y-space-lg reveal">
	<div>
		<h2 class="font-headline-sm text-headline-sm text-primary mb-space-sm">How to reach Eleanor</h2>
		<p class="font-body-md text-body-md text-on-surface-variant">
			Prefer a direct note? Use the form, or reach out through the channels below.
		</p>
	</div>

	<ul class="space-y-space-md">
		<?php foreach ( $contact['details'] as $detail ) : ?>
			<li class="flex items-start gap-space-md rounded-xl bg-surface-container-low p-space-lg">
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
