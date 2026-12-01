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
	<div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/85 to-primary/25"></div>
	<div class="absolute inset-0 bg-gradient-to-t from-primary via-transparent to-primary/40"></div>
	<div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
		<div class="firefly absolute top-1/4 left-1/5 w-2 h-2 rounded-full bg-secondary-container/80 blur-[1px]"></div>
		<div class="firefly absolute top-1/3 left-1/2 w-1.5 h-1.5 rounded-full bg-secondary-fixed/70 blur-[1px]"></div>
		<div class="firefly absolute bottom-1/3 left-1/3 w-2.5 h-2.5 rounded-full bg-secondary-container/60 blur-[2px]"></div>
		<div class="firefly absolute top-1/2 right-1/4 w-2 h-2 rounded-full bg-secondary-fixed/80 blur-[1px]"></div>
		<div class="firefly absolute bottom-1/4 right-1/3 w-1.5 h-1.5 rounded-full bg-secondary-container/70 blur-[1px]"></div>
	</div>

	<div class="relative z-10 max-w-7xl mx-auto px-margin pt-32 pb-28 w-full grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
		<div class="lg:col-span-6 flex flex-col items-start space-y-6 reveal">
			<div class="section-kicker is-light">
				<span><?php echo esc_html( $hero['badge'] ); ?></span>
			</div>
			<h1 class="display-hero text-on-primary max-w-xl"><?php echo esc_html( $hero['title'] ); ?></h1>
			<p class="font-body-lg text-body-lg text-on-primary/80 max-w-lg"><?php echo esc_html( $hero['text'] ); ?></p>
			<div class="flex flex-wrap items-center gap-3 pt-2">
				<a class="btn btn-gold" href="<?php echo esc_url( $hero['primary_cta']['url'] ); ?>">
					<span><?php echo esc_html( $hero['primary_cta']['label'] ); ?></span>
					<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
				</a>
				<a class="btn btn-ghost" href="<?php echo esc_url( $hero['secondary_cta']['url'] ); ?>">
					<span><?php echo esc_html( $hero['secondary_cta']['label'] ); ?></span>
				</a>
			</div>
			<div class="hidden md:flex items-center gap-3 mt-4 bg-primary/55 backdrop-blur-md p-3 pr-5 rounded-2xl ring-1 ring-white/10 max-w-xs">
				<img class="w-14 h-14 rounded-xl object-cover shrink-0" alt="<?php echo esc_attr( $hero['companion']['alt'] ); ?>" src="<?php echo esc_url( $hero['companion']['image'] ); ?>" loading="lazy" decoding="async"/>
				<div class="min-w-0">
					<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed block"><?php echo esc_html( $hero['companion']['label'] ); ?></span>
					<span class="font-body-sm text-body-sm text-on-primary block truncate"><?php echo esc_html( $hero['companion']['name'] ); ?></span>
				</div>
			</div>
		</div>

		<div class="lg:col-span-6 relative flex items-center justify-center min-h-[440px] lg:min-h-[520px] reveal overflow-visible">
			<div class="absolute w-80 h-80 rounded-full bg-secondary-container/25 blur-3xl"></div>

			<?php if ( $left_book ) : ?>
				<div class="absolute left-0 sm:left-4 lg:left-0 top-10 w-36 sm:w-44 aspect-[2/3] rounded-2xl overflow-hidden shadow-2xl -rotate-12 ring-1 ring-secondary-fixed/40 transition-transform duration-500 hover:rotate-0 hover:z-30 hover:-translate-y-2">
					<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $left_book['alt'] ); ?>" src="<?php echo esc_url( $left_book['image'] ); ?>" loading="eager" decoding="async"/>
					<div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-primary/95 to-transparent">
						<span class="font-label-sm text-label-sm text-secondary-fixed block"><?php echo esc_html( $left_book['title'] ); ?></span>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $right_book ) : ?>
				<div class="absolute right-0 sm:right-4 lg:right-0 bottom-6 w-36 sm:w-44 aspect-[2/3] rounded-2xl overflow-hidden shadow-2xl rotate-12 ring-1 ring-secondary-fixed/40 transition-transform duration-500 hover:rotate-0 hover:z-30 hover:-translate-y-2">
					<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $right_book['alt'] ); ?>" src="<?php echo esc_url( $right_book['image'] ); ?>" loading="eager" decoding="async"/>
					<div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-primary/95 to-transparent">
						<span class="font-label-sm text-label-sm text-secondary-fixed block"><?php echo esc_html( $right_book['title'] ); ?></span>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $primary_book ) : ?>
				<div class="hero-book-primary relative z-20 w-52 sm:w-64 aspect-[2/3] rounded-2xl overflow-hidden shadow-[0_30px_70px_rgba(0,0,0,0.5)] ring-1 ring-secondary-fixed/50 transition-transform duration-500 hover:-translate-y-2">
					<img class="w-full h-full object-cover" alt="<?php echo esc_attr( $primary_book['alt'] ); ?>" src="<?php echo esc_url( $primary_book['image'] ); ?>" loading="eager" decoding="async"/>
					<div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-primary via-primary/70 to-transparent">
						<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-container block"><?php echo esc_html( $primary_book['eyebrow'] ); ?></span>
						<span class="font-headline-sm text-headline-sm text-on-primary block"><?php echo esc_html( $primary_book['title'] ); ?></span>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<a class="scroll-cue hidden sm:flex" href="#welcome-story">
		<span>Enter</span>
		<span class="cue-line" aria-hidden="true"></span>
	</a>
</section>
