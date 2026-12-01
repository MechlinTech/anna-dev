<?php
/**
 * Interior pages.
 *
 * @package Eleanor_Vance
 */

get_header();
?>
<main class="w-full bg-surface">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="w-full pt-28 pb-6 sm:pt-32">
			<div class="max-w-3xl mx-auto px-margin">
				<h1 class="display-section text-primary"><?php the_title(); ?></h1>
			</div>
		</section>
		<section class="max-w-3xl mx-auto px-margin pb-16 lg:pb-20">
			<div class="font-body-lg text-body-lg text-on-surface-variant space-y-4 reveal is-visible">
				<?php the_content(); ?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
