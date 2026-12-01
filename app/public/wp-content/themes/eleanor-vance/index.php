<?php
/**
 * Fallback template.
 *
 * @package Eleanor_Vance
 */

get_header();
?>
<main class="w-full pt-16 bg-surface">
	<section class="max-w-3xl mx-auto px-margin py-24">
		<h1 class="font-headline-lg text-headline-lg text-primary mb-space-lg"><?php echo esc_html( get_the_title() ? get_the_title() : 'Stories' ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="mb-space-xl">
					<h2 class="font-headline-sm text-headline-sm text-primary mb-space-sm"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="font-body-md text-body-md text-on-surface-variant"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p class="font-body-lg text-body-lg text-on-surface-variant">The next chapter is still being written.</p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
