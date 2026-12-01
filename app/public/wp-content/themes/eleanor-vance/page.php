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
		<section class="relative overflow-hidden bg-primary text-on-primary pt-32 pb-16">
			<div class="max-w-3xl mx-auto px-margin">
				<h1 class="display-section text-on-primary"><?php the_title(); ?></h1>
			</div>
		</section>
		<section class="max-w-3xl mx-auto px-margin py-16 lg:py-20">
			<div class="font-body-lg text-body-lg text-on-surface-variant space-y-space-md reveal is-visible">
				<?php the_content(); ?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
