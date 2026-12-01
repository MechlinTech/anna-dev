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
<section class="w-full bg-surface py-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $characters['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin">
		<div class="text-center max-w-2xl mx-auto mb-14 space-y-4 reveal">
			<span class="section-kicker mx-auto"><?php echo esc_html( $characters['eyebrow'] ); ?></span>
			<h2 class="display-section text-primary"><?php echo esc_html( $characters['title'] ); ?></h2>
			<p class="font-body-md text-body-md text-on-surface-variant"><?php echo esc_html( $characters['text'] ); ?></p>
		</div>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
			<?php foreach ( $characters['items'] as $character ) : ?>
				<button class="story-card overflow-hidden reveal" type="button" data-open-detail="<?php echo esc_attr( $character['id'] . '-dialog' ); ?>">
					<div class="media-frame aspect-[3/4] bg-surface-container-low">
						<img alt="<?php echo esc_attr( $character['alt'] ); ?>" src="<?php echo esc_url( $character['image'] ); ?>" loading="lazy" decoding="async"/>
						<span class="role-chip absolute bottom-4 left-4 right-4 justify-center"><?php echo esc_html( $character['role'] ); ?></span>
					</div>
					<div class="p-5 space-y-2">
						<h3 class="font-headline-sm text-headline-sm text-primary"><?php echo esc_html( $character['name'] ); ?></h3>
						<p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo esc_html( $character['excerpt'] ); ?></p>
					</div>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
