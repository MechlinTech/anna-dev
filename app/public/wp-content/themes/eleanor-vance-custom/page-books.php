<?php
/**
 * Dedicated Books page template (slug: books).
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$books = evc_home_books();
?>
<main id="primary" class="w-full bg-surface" data-page="books">
	<section class="w-full pt-28 pb-8 sm:pt-32 lg:pb-10">
		<div class="max-w-7xl mx-auto px-margin reveal">
			<p class="section-kicker"><?php esc_html_e( 'The Books', 'eleanor-vance-custom' ); ?></p>
			<h1 class="display-section text-primary mt-3 max-w-3xl"><?php echo esc_html( $books['title'] ); ?></h1>
			<p class="font-body-lg text-body-lg text-on-surface-variant mt-4 max-w-2xl">
				<?php esc_html_e( 'The Elderwood Chronicles, in reading order. Choose a volume to step into the realm.', 'eleanor-vance-custom' ); ?>
			</p>
		</div>
	</section>

	<section class="w-full pb-16 sm:pb-24">
		<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
			<?php foreach ( $books['items'] as $book ) : ?>
				<article class="story-card flex flex-col overflow-hidden reveal" id="<?php echo esc_attr( $book['id'] ); ?>">
					<div class="media-frame aspect-[3/4] bg-surface-container">
						<img alt="<?php echo esc_attr( $book['alt'] ); ?>" src="<?php echo esc_url( $book['image'] ); ?>" width="640" height="853" loading="lazy" decoding="async"/>
					</div>
					<div class="flex flex-col flex-grow p-5 sm:p-6">
						<p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary"><?php echo esc_html( $book['volume'] ); ?></p>
						<h2 class="font-headline-sm text-headline-sm text-primary mt-2"><?php echo esc_html( $book['title'] ); ?></h2>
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
	</section>
</main>

<?php
get_template_part(
	'template-parts/home/dialogs',
	null,
	array(
		'books'      => $books,
		'characters' => array( 'items' => array() ),
	)
);

get_footer();
