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
<section class="w-full bg-surface pt-16 pb-20 lg:py-28 scroll-mt-20" id="<?php echo esc_attr( $books['id'] ); ?>">
	<div class="max-w-7xl mx-auto px-margin">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl reveal">
			<div class="space-y-space-sm">
				<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary"><?php echo esc_html( $books['eyebrow'] ); ?></span>
				<h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html( $books['title'] ); ?></h2>
			</div>
			<p class="font-body-md text-body-md text-on-surface-variant max-w-md"><?php echo esc_html( $books['text'] ); ?></p>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
			<?php foreach ( $books['items'] as $book ) : ?>
				<article class="group bg-surface-container-low rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col reveal">
					<div class="relative aspect-[2/3] w-full rounded-lg overflow-hidden mb-space-lg bg-surface-container">
						<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" alt="<?php echo esc_attr( $book['alt'] ); ?>" src="<?php echo esc_url( $book['image'] ); ?>" loading="lazy" decoding="async"/>
					</div>
					<span class="font-label-sm text-label-sm uppercase text-secondary mb-space-xs"><?php echo esc_html( $book['volume'] ); ?></span>
					<h3 class="font-headline-sm text-headline-sm text-primary mb-space-sm"><?php echo esc_html( $book['title'] ); ?></h3>
					<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg flex-grow"><?php echo esc_html( $book['excerpt'] ); ?></p>
					<button class="inline-flex items-center justify-center gap-space-sm w-full py-3 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors" type="button" data-open-detail="<?php echo esc_attr( $book['id'] . '-dialog' ); ?>">
						<span>Explore Book</span>
						<span class="material-symbols-outlined text-[18px]">menu_book</span>
					</button>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
