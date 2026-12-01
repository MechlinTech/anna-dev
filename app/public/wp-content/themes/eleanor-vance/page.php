<?php
/**
 * Interior pages.
 *
 * @package Eleanor_Vance
 */

get_header();
?>
<main class="w-full pt-16 bg-surface">
	<section class="max-w-3xl mx-auto px-margin py-16 lg:py-24">
		<?php while ( have_posts() ) : the_post(); ?>
			<h1 class="font-headline-lg text-headline-lg text-primary mb-space-lg reveal is-visible"><?php the_title(); ?></h1>
			<div class="font-body-lg text-body-lg text-on-surface-variant space-y-space-md reveal is-visible"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</section>
</main>
<?php
get_footer();
