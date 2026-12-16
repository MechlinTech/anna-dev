<?php
/**
 * Single post template.
 *
 * @package Eleanor_Vance_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="w-full bg-surface">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<section class="w-full pt-28 pb-8 sm:pt-32">
				<div class="max-w-3xl mx-auto px-margin">
					<p class="section-kicker">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</p>
					<h1 class="display-section text-primary mt-3"><?php the_title(); ?></h1>
					<p class="font-body-sm text-body-sm text-on-surface-variant mt-4">
						<?php
						printf(
							/* translators: %s: author name */
							esc_html__( 'By %s', 'eleanor-vance-custom' ),
							esc_html( get_the_author() )
						);
						?>
					</p>
				</div>
			</section>

			<section class="max-w-3xl mx-auto px-margin pb-16 lg:pb-24">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="mb-8 rounded-2xl overflow-hidden">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="evc-entry-content font-body-lg text-body-lg text-on-surface-variant">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="mt-8 font-label-sm text-label-sm uppercase tracking-widest text-secondary">' . esc_html__( 'Pages:', 'eleanor-vance-custom' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<nav class="mt-12 pt-8 border-t border-outline-variant/40 flex flex-col sm:flex-row justify-between gap-4" aria-label="<?php esc_attr_e( 'Post navigation', 'eleanor-vance-custom' ); ?>">
					<div class="font-body-sm text-body-sm">
						<?php previous_post_link( '%link', '&larr; %title' ); ?>
					</div>
					<div class="font-body-sm text-body-sm sm:text-right">
						<?php next_post_link( '%link', '%title &rarr;' ); ?>
					</div>
				</nav>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
