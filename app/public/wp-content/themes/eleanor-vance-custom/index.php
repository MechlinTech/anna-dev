<?php
/**
 * Main blog index and fallback template.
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
			<p class="section-kicker"><?php esc_html_e( 'Chronicles', 'eleanor-vance-custom' ); ?></p>
			<h1 class="display-section text-primary mt-3">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Latest Stories', 'eleanor-vance-custom' );
				}
				?>
			</h1>
		</div>
	</section>

	<section class="w-full pb-16 sm:pb-24">
		<div class="max-w-7xl mx-auto px-margin grid grid-cols-1 <?php echo is_active_sidebar( 'evc-sidebar-primary' ) ? 'lg:grid-cols-12 gap-10' : ''; ?>">
			<div class="<?php echo is_active_sidebar( 'evc-sidebar-primary' ) ? 'lg:col-span-8' : 'max-w-4xl'; ?>">
				<?php if ( have_posts() ) : ?>
					<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
					<div class="story-card is-static p-8">
						<p class="font-body-lg text-body-lg text-on-surface-variant">
							<?php esc_html_e( 'The next chapter is still being written.', 'eleanor-vance-custom' ); ?>
						</p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( is_active_sidebar( 'evc-sidebar-primary' ) ) : ?>
				<div class="lg:col-span-4">
					<?php get_sidebar(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
