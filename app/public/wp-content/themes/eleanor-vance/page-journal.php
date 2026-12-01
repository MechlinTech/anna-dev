<?php
/**
 * Journal page (slug: journal).
 *
 * @package Eleanor_Vance
 */

get_header();

$letters = function_exists( 'ev_journal_letters' ) ? ev_journal_letters() : array();
?>
<main class="w-full bg-surface" data-page="journal">
	<section class="w-full pt-28 pb-8 sm:pt-32 lg:pb-10">
		<div class="max-w-3xl mx-auto px-margin reveal">
			<p class="section-kicker"><?php echo esc_html__( 'Journal', 'eleanor-vance' ); ?></p>
			<h1 class="display-section text-primary mt-3"><?php echo esc_html__( 'Letters from the trail', 'eleanor-vance' ); ?></h1>
			<p class="font-body-lg text-body-lg text-on-surface-variant mt-4">
				<?php echo esc_html__( 'Short notes from the realm — seasons, maps, and the quiet between chapters.', 'eleanor-vance' ); ?>
			</p>
		</div>
	</section>

	<section class="w-full pb-16 sm:pb-24">
		<div class="max-w-3xl mx-auto px-margin flex flex-col gap-5">
			<?php foreach ( $letters as $letter ) : ?>
				<article class="story-card is-static p-5 sm:p-8 reveal">
					<p class="font-label-sm text-label-sm uppercase tracking-widest text-secondary"><?php echo esc_html( $letter['date'] ); ?></p>
					<h2 class="font-headline-sm text-headline-sm text-primary mt-2"><?php echo esc_html( $letter['title'] ); ?></h2>
					<p class="font-body-md text-body-md text-on-surface-variant mt-3"><?php echo esc_html( $letter['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
</main>
<?php
get_footer();
