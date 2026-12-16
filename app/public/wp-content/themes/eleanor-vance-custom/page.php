<?php
/**
 * Standard WordPress page template.
 *
 * Compatible with Gutenberg blocks and WooCommerce pages (Cart, Checkout, My Account).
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
		$is_woo_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
		$container   = $is_woo_page ? 'max-w-7xl' : 'max-w-3xl';
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<section class="w-full pt-28 pb-6 sm:pt-32">
				<div class="<?php echo esc_attr( $container ); ?> mx-auto px-margin">
					<h1 class="display-section text-primary"><?php the_title(); ?></h1>
				</div>
			</section>

			<section class="<?php echo esc_attr( $container ); ?> mx-auto px-margin pb-16 lg:pb-24">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mb-8 rounded-2xl overflow-hidden">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto' ) ); ?>
					</div>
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
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
