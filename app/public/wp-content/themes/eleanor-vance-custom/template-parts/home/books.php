<?php
/**
 * Book series section.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$books = isset( $args['books'] ) ? $args['books'] : evc_home_books();
?>
<section class="w-full bg-surface py-16 sm:py-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $books['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin">
		<h2 class="display-section text-primary text-center max-w-3xl mx-auto reveal"><?php echo esc_html( $books['title'] ); ?></h2>

		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mt-10 lg:mt-14">
			<?php foreach ( $books['items'] as $book ) : ?>
				<article class="story-card flex flex-col overflow-hidden reveal">
					<div class="media-frame aspect-[3/4] bg-surface-container">
						<img alt="<?php echo esc_attr( $book['alt'] ); ?>" src="<?php echo esc_url( $book['image'] ); ?>" width="640" height="853" loading="lazy" decoding="async"/>
					</div>
					<div class="flex flex-col flex-grow p-5 sm:p-6">
						<p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary"><?php echo esc_html( $book['volume'] ); ?></p>
						<h3 class="font-headline-sm text-headline-sm text-primary mt-2"><?php echo esc_html( $book['title'] ); ?></h3>
						<?php if ( ! empty( $book['subtitle'] ) ) : ?>
							<p class="book-subtitle"><?php echo esc_html( $book['subtitle'] ); ?></p>
						<?php endif; ?>
						<p class="font-body-sm text-body-sm text-on-surface-variant mt-3 mb-6 flex-grow"><?php echo esc_html( $book['excerpt'] ); ?></p>
						<button class="btn btn-outline w-full" type="button" data-open-detail="<?php echo esc_attr( $book['id'] . '-dialog' ); ?>">
							<span><?php esc_html_e( 'Read the chapter', 'eleanor-vance-custom' ); ?></span>
						</button>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
