<?php
/**
 * Homepage hero section.
 *
 * @package Eleanor_Vance_Custom
 *
 * @var array $args
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero  = isset( $args['hero'] ) ? $args['hero'] : evc_home_hero();
$books = isset( $hero['featured_books'] ) ? $hero['featured_books'] : array();

$book_by_id = array();
foreach ( $books as $book ) {
	$book_by_id[ $book['id'] ] = $book;
}
?>
<section class="hero-band w-full" data-hero id="home">
	<div class="hero-media" aria-hidden="true">
		<?php if ( ! empty( $hero['poster'] ) ) : ?>
			<div class="hero-media-fallback" style="background-image: url('<?php echo esc_url( $hero['poster'] ); ?>');"></div>
		<?php endif; ?>
		<?php if ( ! empty( $hero['video'] ) ) : ?>
			<video
				class="hero-video"
				data-hero-video
				muted
				loop
				playsinline
				preload="none"
				<?php if ( ! empty( $hero['poster'] ) ) : ?>
					poster="<?php echo esc_url( $hero['poster'] ); ?>"
				<?php endif; ?>
			>
				<source data-src="<?php echo esc_url( $hero['video'] ); ?>" type="video/mp4" />
			</video>
		<?php endif; ?>
		<div class="hero-scrim"></div>
	</div>
	<div class="hero-inner max-w-7xl mx-auto px-margin py-12 sm:py-16 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
		<div class="lg:col-span-6 flex flex-col items-start text-left reveal">
			<p class="section-kicker"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
			<h1 class="display-hero text-primary mt-4">
				<span class="block"><?php echo esc_html( $hero['title'] ); ?></span>
				<span class="block display-accent"><?php echo esc_html( $hero['title_accent'] ); ?></span>
			</h1>
			<p class="font-body-lg text-body-lg text-on-surface-variant max-w-md mt-5"><?php echo esc_html( $hero['text'] ); ?></p>
			<div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 mt-7 w-full sm:w-auto">
				<a class="btn btn-forest" href="<?php echo esc_url( $hero['primary_cta']['url'] ); ?>">
					<span><?php echo esc_html( $hero['primary_cta']['label'] ); ?></span>
				</a>
				<a class="btn btn-outline" href="<?php echo esc_url( $hero['secondary_cta']['url'] ); ?>">
					<span><?php echo esc_html( $hero['secondary_cta']['label'] ); ?></span>
				</a>
			</div>
		</div>

		<div class="lg:col-span-6 reveal" data-reveal-delay="80">
			<div class="hero-fan" aria-hidden="false">
				<?php foreach ( array( 'left', 'center', 'right' ) as $slot ) : ?>
					<?php if ( empty( $book_by_id[ $slot ] ) ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<?php $book = $book_by_id[ $slot ]; ?>
					<figure class="hero-fan-book is-<?php echo esc_attr( $slot ); ?>">
						<img alt="<?php echo esc_attr( $book['alt'] ); ?>" src="<?php echo esc_url( $book['image'] ); ?>" width="360" height="540" <?php echo 'center' === $slot ? 'loading="eager"' : 'loading="lazy"'; ?> decoding="async"/>
						<figcaption><?php echo esc_html( $book['title'] ); ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
