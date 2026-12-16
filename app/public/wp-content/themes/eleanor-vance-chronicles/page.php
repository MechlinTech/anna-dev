<?php
/**
 * Standard Page Template (used by WooCommerce Cart, Checkout, Account, and custom pages).
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="ev-page-content max-w-[1180px] mx-auto px-6 sm:px-8 py-14 sm:py-20">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'ev-page-article' ); ?>>
			<header class="ev-page-header mb-10">
				<h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#f5f1ea] tracking-tight">
					<?php the_title(); ?>
				</h1>
			</header>
			<div class="ev-page-body text-[16px] leading-relaxed text-[#e7e2d9]">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</section>

<?php
get_footer();
