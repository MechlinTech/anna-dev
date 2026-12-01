<?php
/**
 * Fallback Index Template (Posts / Archive)
 *
 * @package Eleanor_Vance_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="max-w-[960px] mx-auto px-6 sm:px-8 py-20">
	<?php if ( have_posts() ) : ?>
		<div class="space-y-12">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'p-8 rounded-2xl bg-white dark:bg-[#1d1c16] border border-[#e6dfd1] dark:border-[#36352f] shadow-sm' ); ?>>
					<header class="mb-4">
						<span class="text-[11px] uppercase tracking-widest text-[#815600] dark:text-[#fec46b] font-bold">
							<?php echo esc_html( get_the_date() ); ?>
						</span>
						<h2 class="font-serif text-3xl font-semibold text-[#14241c] dark:text-[#fdf9f1] mt-1">
							<a href="<?php the_permalink(); ?>" class="hover:text-[#815600] transition-colors">
								<?php the_title(); ?>
							</a>
						</h2>
					</header>
					<div class="text-[15px] leading-relaxed text-[#434844] dark:text-[#d4c4b2]">
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div class="mt-10">
			<?php the_posts_pagination(); ?>
		</div>
	<?php else : ?>
		<p class="font-serif text-xl text-center text-[#434844] dark:text-[#d4c4b2]">
			<?php esc_html_e( 'No entries found in this archive.', 'eleanor-vance' ); ?>
		</p>
	<?php endif; ?>
</section>

<?php
get_footer();
