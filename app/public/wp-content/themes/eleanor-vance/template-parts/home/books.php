<?php
/**
 * Book series section.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$books = isset( $args['books'] ) ? $args['books'] : ev_home_books();
?>
<section class="w-full bg-surface-container-low py-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $books['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal">
			<div class="space-y-3 max-w-xl">
				<span class="section-kicker"><?php echo esc_html( $books['eyebrow'] ); ?></span>
				<h2 class="display-section text-primary"><?php echo esc_html( $books['title'] ); ?></h2>
			</div>
			<p class="font-body-md text-body-md text-on-surface-variant max-w-sm"><?php echo esc_html( $books['text'] ); ?></p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
			<?php foreach ( $books['items'] as $book ) : ?>
				<article class="story-card group flex flex-col overflow-hidden reveal">
					<div class="media-frame aspect-[3/4] bg-surface-container">
						<img alt="<?php echo esc_attr( $book['alt'] ); ?>" src="<?php echo esc_url( $book['image'] ); ?>" loading="lazy" decoding="async"/>
						<span class="role-chip absolute top-4 left-4"><?php echo esc_html( $book['volume'] ); ?></span>
					</div>
					<div class="flex flex-col flex-grow p-6 lg:p-7">
						<h3 class="font-headline-sm text-headline-sm text-primary mb-3"><?php echo esc_html( $book['title'] ); ?></h3>
						<p class="font-body-sm text-body-sm text-on-surface-variant mb-6 flex-grow"><?php echo esc_html( $book['excerpt'] ); ?></p>
						<button class="btn btn-forest w-full" type="button" data-open-detail="<?php echo esc_attr( $book['id'] . '-dialog' ); ?>">
							<span>Explore Book</span>
							<span class="material-symbols-outlined text-[18px]">menu_book</span>
						</button>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
