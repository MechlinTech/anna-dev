<?php
/**
 * Search results template.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="w-full pt-16 bg-surface">
	<section class="w-full pt-14 pb-8 sm:pt-20">
		<div class="max-w-7xl mx-auto px-margin">
			<p class="section-kicker"><?php esc_html_e( 'Search', 'eleanor-vance-custom' ); ?></p>
			<h1 class="display-section text-primary mt-3">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Results for “%s”', 'eleanor-vance-custom' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
		</div>
	</section>

	<section class="w-full pb-16 sm:pb-24">
		<div class="max-w-7xl mx-auto px-margin">
			<?php if ( have_posts() ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content/card' );
					endwhile;
					?>
				</div>
				<div class="evc-pagination">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => __( 'Previous', 'eleanor-vance-custom' ),
							'next_text' => __( 'Next', 'eleanor-vance-custom' ),
						)
					);
					?>
				</div>
			<?php else : ?>
				<div class="story-card is-static p-8 max-w-2xl space-y-6">
					<p class="font-body-lg text-body-lg text-on-surface-variant">
						<?php esc_html_e( 'No paths matched your search. Try another word or return to the realm.', 'eleanor-vance-custom' ); ?>
					</p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
