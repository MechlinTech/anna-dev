<?php
/**
 * Characters section.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$characters = isset( $args['characters'] ) ? $args['characters'] : ev_home_characters();
?>
<section class="w-full bg-surface-container pt-16 pb-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $characters['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin">
		<div class="text-center max-w-2xl mx-auto mb-space-xl space-y-space-sm reveal">
			<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary"><?php echo esc_html( $characters['eyebrow'] ); ?></span>
			<h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html( $characters['title'] ); ?></h2>
			<p class="font-body-md text-body-md text-on-surface-variant"><?php echo esc_html( $characters['text'] ); ?></p>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
			<?php foreach ( $characters['items'] as $character ) : ?>
				<button class="bg-surface rounded-xl p-space-md shadow-sm hover:shadow-md transition-all hover:-translate-y-1 flex flex-col items-center text-center reveal" type="button" data-open-detail="<?php echo esc_attr( $character['id'] . '-dialog' ); ?>">
					<div class="w-full aspect-square rounded-lg overflow-hidden mb-space-md bg-surface-container-low">
						<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $character['alt'] ); ?>" src="<?php echo esc_url( $character['image'] ); ?>" loading="lazy" decoding="async"/>
					</div>
					<h3 class="font-headline-sm text-headline-sm text-primary mb-space-xs"><?php echo esc_html( $character['name'] ); ?></h3>
					<span class="font-label-sm text-label-sm uppercase text-secondary mb-space-sm"><?php echo esc_html( $character['role'] ); ?></span>
					<p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo esc_html( $character['excerpt'] ); ?></p>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
