<?php
/**
 * Archive template (categories, tags, dates, authors).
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
			<p class="section-kicker"><?php esc_html_e( 'Archive', 'eleanor-vance-custom' ); ?></p>
			<?php the_archive_title( '<h1 class="display-section text-primary mt-3">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mt-4">', '</div>' ); ?>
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
				<div class="story-card is-static p-8 max-w-2xl">
					<p class="font-body-lg text-body-lg text-on-surface-variant">
						<?php esc_html_e( 'No stories have been archived here yet.', 'eleanor-vance-custom' ); ?>
					</p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
