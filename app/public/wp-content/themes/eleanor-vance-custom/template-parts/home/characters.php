<?php
/**
 * Characters section.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$characters = isset( $args['characters'] ) ? $args['characters'] : evc_home_characters();
?>
<section class="w-full bg-surface-container-low py-16 sm:py-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $characters['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin">
		<div class="max-w-2xl mb-10 lg:mb-14 reveal">
			<p class="section-kicker"><?php echo esc_html( $characters['eyebrow'] ); ?></p>
			<h2 class="display-section text-primary mt-3"><?php echo esc_html( $characters['title'] ); ?></h2>
		</div>

		<?php if ( ! empty( $characters['gathering']['image'] ) ) : ?>
			<figure class="cast-gathering reveal">
				<img alt="<?php echo esc_attr( $characters['gathering']['alt'] ); ?>" src="<?php echo esc_url( $characters['gathering']['image'] ); ?>" width="1024" height="658" loading="lazy" decoding="async"/>
				<?php if ( ! empty( $characters['gathering']['caption'] ) ) : ?>
					<figcaption><?php echo esc_html( $characters['gathering']['caption'] ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
			<?php foreach ( $characters['items'] as $character ) : ?>
				<button class="story-card overflow-hidden reveal" type="button" data-open-detail="<?php echo esc_attr( $character['id'] . '-dialog' ); ?>">
					<div class="media-frame is-plate aspect-[3/4] bg-surface-container">
						<img alt="<?php echo esc_attr( $character['alt'] ); ?>" src="<?php echo esc_url( $character['image'] ); ?>" width="640" height="853" loading="lazy" decoding="async"/>
					</div>
					<div class="p-4 sm:p-5">
						<h3 class="font-headline-sm text-headline-sm text-primary"><?php echo esc_html( $character['name'] ); ?></h3>
						<p class="character-role"><?php echo esc_html( $character['role'] ); ?></p>
					</div>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
