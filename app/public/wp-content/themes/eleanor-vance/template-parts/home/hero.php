<?php
/**
 * Homepage hero.
 *
 * Layout classes stay in this template so Tailwind can detect them.
 * Copy/images come from inc/content-home.php.
 *
 * @package Eleanor_Vance
 *
 * @var array $args
 */

$hero  = isset( $args['hero'] ) ? $args['hero'] : ev_home_hero();
$books = isset( $hero['featured_books'] ) ? $hero['featured_books'] : array();

$book_by_id = array();
foreach ( $books as $book ) {
	$book_by_id[ $book['id'] ] = $book;
}

$left_book    = isset( $book_by_id['secondary-left'] ) ? $book_by_id['secondary-left'] : null;
$right_book   = isset( $book_by_id['secondary-right'] ) ? $book_by_id['secondary-right'] : null;
$primary_book = isset( $book_by_id['primary'] ) ? $book_by_id['primary'] : null;
?>
<section class="relative -mt-16 min-h-[100vh] w-full flex items-center overflow-hidden bg-primary text-on-primary" data-hero>
	<div class="absolute inset-0 w-full h-full bg-cover bg-center scale-105" style="background-image: url('<?php echo esc_url( $hero['background'] ); ?>');"></div>
	<div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/80 to-primary/45"></div>
	<div class="absolute inset-0 bg-gradient-to-t from-primary via-transparent to-primary/30"></div>
	<div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
		<div class="firefly absolute top-1/4 left-1/5 w-2 h-2 rounded-full bg-secondary-container/80 blur-[1px]"></div>
		<div class="firefly absolute top-1/3 left-1/2 w-1.5 h-1.5 rounded-full bg-secondary-fixed/70 blur-[1px]"></div>
		<div class="firefly absolute bottom-1/3 left-1/3 w-2.5 h-2.5 rounded-full bg-secondary-container/60 blur-[2px]"></div>
		<div class="firefly absolute top-1/2 right-1/4 w-2 h-2 rounded-full bg-secondary-fixed/80 blur-[1px]"></div>
		<div class="firefly absolute bottom-1/4 right-1/3 w-1.5 h-1.5 rounded-full bg-secondary-container/70 blur-[1px]"></div>
	</div>

	<div class="relative z-10 max-w-7xl mx-auto px-margin pt-28 pb-20 w-full grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">
		<div class="lg:col-span-7 flex flex-col items-start space-y-space-lg reveal">
			<div class="inline-flex items-center gap-space-sm px-3 py-1 rounded-full bg-secondary-container/20 text-secondary-fixed">
				<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
				<span class="font-label-sm text-label-sm uppercase tracking-widest"><?php echo esc_html( $hero['badge'] ); ?></span>
			</div>
			<h1 class="font-display-lg text-display-lg text-on-primary max-w-2xl"><?php echo esc_html( $hero['title'] ); ?></h1>
			<p class="font-body-lg text-body-lg text-on-primary/85 max-w-xl"><?php echo esc_html( $hero['text'] ); ?></p>
			<div class="flex flex-wrap items-center gap-space-md pt-space-sm">
				<a class="inline-flex items-center gap-space-sm px-6 py-3.5 rounded-lg bg-secondary-container text-on-secondary-fixed font-label-lg text-label-lg shadow-[0_0_24px_rgba(255,212,127,0.35)] hover:bg-secondary-fixed transition-all duration-300 hover:-translate-y-0.5" href="<?php echo esc_url( $hero['primary_cta']['url'] ); ?>">
					<span><?php echo esc_html( $hero['primary_cta']['label'] ); ?></span>
					<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
				</a>
				<a class="inline-flex items-center gap-space-sm px-6 py-3.5 rounded-lg bg-on-primary/10 text-on-primary font-label-lg text-label-lg backdrop-blur-md hover:bg-on-primary/20 transition-all duration-300" href="<?php echo esc_url( $hero['secondary_cta']['url'] ); ?>">
					<span><?php echo esc_html( $hero['secondary_cta']['label'] ); ?></span>
				</a>
			</div>
		</div>

		<div class="lg:col-span-5 relative flex items-center justify-center min-h-[420px] lg:min-h-[480px] reveal overflow-visible">
			<div class="absolute w-72 h-72 rounded-full bg-secondary-container/20 blur-3xl"></div>

			<?php if ( $left_book ) : ?>
				<div class="absolute left-2 sm:left-6 lg:-left-2 top-12 w-40 sm:w-48 aspect-[2/3] rounded-xl overflow-hidden shadow-xl -rotate-6 transition-transform duration-500 hover:rotate-0 hover:z-30 hover:-translate-y-1">
					<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $left_book['alt'] ); ?>" src="<?php echo esc_url( $left_book['image'] ); ?>" loading="eager" decoding="async"/>
					<div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-primary/90 to-transparent">
						<span class="font-label-sm text-label-sm text-secondary-fixed block"><?php echo esc_html( $left_book['title'] ); ?></span>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $right_book ) : ?>
				<div class="absolute right-2 sm:right-6 lg:-right-2 bottom-8 w-40 sm:w-48 aspect-[2/3] rounded-xl overflow-hidden shadow-xl rotate-6 transition-transform duration-500 hover:rotate-0 hover:z-30 hover:-translate-y-1">
					<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $right_book['alt'] ); ?>" src="<?php echo esc_url( $right_book['image'] ); ?>" loading="eager" decoding="async"/>
					<div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-primary/90 to-transparent">
						<span class="font-label-sm text-label-sm text-secondary-fixed block"><?php echo esc_html( $right_book['title'] ); ?></span>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $primary_book ) : ?>
				<div class="relative z-20 w-52 sm:w-60 aspect-[2/3] rounded-xl overflow-hidden shadow-[0_24px_48px_rgba(0,0,0,0.45)] transition-transform duration-500 hover:-translate-y-2">
					<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $primary_book['alt'] ); ?>" src="<?php echo esc_url( $primary_book['image'] ); ?>" loading="eager" decoding="async"/>
					<div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-primary/95 via-primary/60 to-transparent">
						<span class="font-label-sm text-label-sm uppercase text-secondary-container block"><?php echo esc_html( $primary_book['eyebrow'] ); ?></span>
						<span class="font-headline-sm text-headline-sm text-on-primary block"><?php echo esc_html( $primary_book['title'] ); ?></span>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="hidden xl:flex items-end gap-space-sm absolute bottom-6 right-8 z-20 bg-primary-container/80 backdrop-blur-md p-3 rounded-xl shadow-lg max-w-xs">
		<img class="w-16 h-16 rounded-lg object-cover shrink-0" alt="<?php echo esc_attr( $hero['companion']['alt'] ); ?>" src="<?php echo esc_url( $hero['companion']['image'] ); ?>" loading="lazy" decoding="async"/>
		<div class="min-w-0">
			<span class="font-label-sm text-label-sm uppercase text-secondary-fixed block"><?php echo esc_html( $hero['companion']['label'] ); ?></span>
			<span class="font-body-sm text-body-sm text-on-primary/90 block truncate"><?php echo esc_html( $hero['companion']['name'] ); ?></span>
		</div>
	</div>
</section>
