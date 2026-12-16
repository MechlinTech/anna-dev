<?php
/**
 * Dedicated Journal page template (slug: journal).
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$letters = function_exists( 'evc_journal_letters' ) ? evc_journal_letters() : array();
?>
<main id="primary" class="w-full bg-surface" data-page="journal">
	<section class="w-full pt-28 pb-8 sm:pt-32 lg:pb-10">
		<div class="max-w-3xl mx-auto px-margin reveal">
			<p class="section-kicker"><?php esc_html_e( 'Journal', 'eleanor-vance-custom' ); ?></p>
			<h1 class="display-section text-primary mt-3"><?php esc_html_e( 'Letters from the trail', 'eleanor-vance-custom' ); ?></h1>
			<p class="font-body-lg text-body-lg text-on-surface-variant mt-4">
				<?php esc_html_e( 'Short notes from the realm — seasons, maps, and the quiet between chapters.', 'eleanor-vance-custom' ); ?>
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
